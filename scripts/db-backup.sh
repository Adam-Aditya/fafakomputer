#!/usr/bin/env bash
# =============================================================================
# [Indeks KAMI 4.10 / 5.20 / 6.6] Backup database PostgreSQL (Supabase).
#
# Pemakaian:
#   BACKUP_PASSPHRASE='...' ./scripts/db-backup.sh
#
# Koneksi dibaca (urutan prioritas):
#   1. SUPABASE_DB_URL  (mis. postgresql://postgres.xxxx:PASS@aws-0-ap-southeast-1.pooler.supabase.com:5432/postgres)
#   2. DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD (env atau file .env)
# PENTING: gunakan port 5432 (direct / session pooler), BUKAN 6543 (transaction pooler).
#
# Opsi env:
#   BACKUP_DIR         folder output (default: ./backups)
#   BACKUP_PASSPHRASE  wajib; backup dienkripsi GPG AES-256 (tidak ada backup plaintext)
#   BACKUP_KEEP_DAYS   hapus backup lokal lebih tua dari N hari (default: 14)
# =============================================================================
set -Eeuo pipefail
umask 077   # file backup hanya bisa dibaca pemilik

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
BACKUP_DIR="${BACKUP_DIR:-$ROOT_DIR/backups}"
KEEP_DAYS="${BACKUP_KEEP_DAYS:-14}"

log() { printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$*"; }
die() { log "ERROR: $*" >&2; exit 1; }

# --- Baca variabel DB_* dari .env tanpa mengeksekusi isi file ---------------
read_env() {
  local key="$1" file="$ROOT_DIR/.env"
  [[ -f "$file" ]] || return 0
  grep -E "^${key}=" "$file" | tail -n1 | cut -d= -f2- | sed -E 's/^"(.*)"$/\1/; s/^'\''(.*)'\''$/\1/'
}

for key in DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD; do
  if [[ -z "${!key:-}" ]]; then
    value="$(read_env "$key")"
    [[ -n "$value" ]] && export "$key=$value"
  fi
done

command -v pg_dump >/dev/null || die "pg_dump tidak ditemukan. Pasang PostgreSQL client (versi >= versi server Supabase)."
command -v gpg >/dev/null || die "gpg tidak ditemukan (dibutuhkan untuk enkripsi backup)."
[[ -n "${BACKUP_PASSPHRASE:-}" ]] || die "BACKUP_PASSPHRASE wajib diisi; backup tidak disimpan tanpa enkripsi."

if [[ -n "${SUPABASE_DB_URL:-}" ]]; then
  CONN=("$SUPABASE_DB_URL")
  DB_LABEL="supabase"
else
  : "${DB_HOST:?DB_HOST belum diisi}" "${DB_DATABASE:?DB_DATABASE belum diisi}" "${DB_USERNAME:?DB_USERNAME belum diisi}" "${DB_PASSWORD:?DB_PASSWORD belum diisi}"
  export PGHOST="$DB_HOST" PGPORT="${DB_PORT:-5432}" PGDATABASE="$DB_DATABASE" PGUSER="$DB_USERNAME" PGPASSWORD="$DB_PASSWORD"
  export PGSSLMODE="${DB_SSLMODE:-require}"
  CONN=()
  DB_LABEL="$DB_DATABASE"
fi

mkdir -p "$BACKUP_DIR"
STAMP="$(date -u '+%Y%m%dT%H%M%SZ')"
OUT="$BACKUP_DIR/fafakomputer-${DB_LABEL}-${STAMP}.dump.gpg"
TMP="$(mktemp "$BACKUP_DIR/.tmp-XXXXXX")"
trap 'rm -f "$TMP"' EXIT

log "Mulai backup database ($DB_LABEL) ..."
# Format custom (-Fc): terkompresi & bisa dipulihkan selektif dengan pg_restore.
# --schema=public: hanya data aplikasi (skema internal Supabase seperti auth/storage dikelola Supabase).
pg_dump "${CONN[@]}" --format=custom --compress=9 --no-owner --no-privileges --schema=public --file="$TMP"

log "Enkripsi backup (GPG AES-256) ..."
gpg --batch --yes --quiet --pinentry-mode loopback --passphrase-fd 3 \
    --symmetric --cipher-algo AES256 --output "$OUT" "$TMP" 3<<<"$BACKUP_PASSPHRASE"

( cd "$BACKUP_DIR" && sha256sum "$(basename "$OUT")" > "$(basename "$OUT").sha256" )
log "Backup tersimpan: $OUT ($(du -h "$OUT" | cut -f1))"

log "Hapus backup lokal lebih tua dari $KEEP_DAYS hari ..."
find "$BACKUP_DIR" -maxdepth 1 -type f \( -name 'fafakomputer-*.dump.gpg' -o -name 'fafakomputer-*.dump.gpg.sha256' \) -mtime +"$KEEP_DAYS" -print -delete

log "Selesai. Simpan salinan di lokasi terpisah (offsite) dan uji restore secara berkala."
