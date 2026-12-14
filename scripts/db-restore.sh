#!/usr/bin/env bash
# =============================================================================
# [Indeks KAMI 4.10 / 5.20 / 6.6] Restore backup hasil scripts/db-backup.sh.
#
# Pemakaian:
#   BACKUP_PASSPHRASE='...' ./scripts/db-restore.sh backups/fafakomputer-xxx.dump.gpg            # restore
#   BACKUP_PASSPHRASE='...' ./scripts/db-restore.sh backups/fafakomputer-xxx.dump.gpg --verify   # uji saja
#
# Target restore dibaca dari RESTORE_DB_URL (disarankan: database staging/baru),
# atau DB_* (env / .env). Restore ke produksi WAJIB konfirmasi ketik nama database.
# =============================================================================
set -Eeuo pipefail
umask 077

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd "$SCRIPT_DIR/.." && pwd)"
log() { printf '[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$*"; }
die() { log "ERROR: $*" >&2; exit 1; }

FILE="${1:-}"
MODE="${2:-restore}"
[[ -f "$FILE" ]] || die "Berkas backup tidak ditemukan: '$FILE'"
[[ -n "${BACKUP_PASSPHRASE:-}" ]] || die "BACKUP_PASSPHRASE wajib diisi."
command -v pg_restore >/dev/null || die "pg_restore tidak ditemukan."
command -v gpg >/dev/null || die "gpg tidak ditemukan."

if [[ -f "$FILE.sha256" ]]; then
  log "Verifikasi checksum ..."
  ( cd "$(dirname "$FILE")" && sha256sum --check --quiet "$(basename "$FILE").sha256" ) || die "Checksum tidak cocok — berkas rusak/dimodifikasi."
else
  log "PERINGATAN: berkas .sha256 tidak ada, checksum tidak diverifikasi."
fi

TMP="$(mktemp)"
trap 'rm -f "$TMP"' EXIT
gpg --batch --yes --quiet --pinentry-mode loopback --passphrase-fd 3 \
    --decrypt --output "$TMP" "$FILE" 3<<<"$BACKUP_PASSPHRASE" || die "Dekripsi gagal (passphrase salah?)."

log "Isi arsip:"
pg_restore --list "$TMP" | grep -c 'TABLE DATA' | xargs -I{} echo "  {} tabel berisi data"

if [[ "$MODE" == "--verify" ]]; then
  log "Verifikasi OK: arsip dapat didekripsi dan dibaca pg_restore."
  exit 0
fi

read_env() {
  local key="$1" file="$ROOT_DIR/.env"
  [[ -f "$file" ]] || return 0
  grep -E "^${key}=" "$file" | tail -n1 | cut -d= -f2- | sed -E 's/^"(.*)"$/\1/; s/^'\''(.*)'\''$/\1/'
}

if [[ -n "${RESTORE_DB_URL:-}" ]]; then
  CONN=(--dbname="$RESTORE_DB_URL")
  TARGET_LABEL="$(sed -E 's#.*@([^/:]+).*/([^?]+).*#\1/\2#' <<<"$RESTORE_DB_URL")"
else
  for key in DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD; do
    [[ -z "${!key:-}" ]] && { value="$(read_env "$key")"; [[ -n "$value" ]] && export "$key=$value"; }
  done
  export PGHOST="${DB_HOST:?}" PGPORT="${DB_PORT:-5432}" PGUSER="${DB_USERNAME:?}" PGPASSWORD="${DB_PASSWORD:?}" PGSSLMODE="${DB_SSLMODE:-require}"
  CONN=(--dbname="${DB_DATABASE:?}")
  TARGET_LABEL="$DB_HOST/$DB_DATABASE"
fi

echo
echo "!!! Restore akan MENIMPA tabel pada: $TARGET_LABEL"
read -r -p "Ketik nama target persis ($TARGET_LABEL) untuk melanjutkan: " CONFIRM
[[ "$CONFIRM" == "$TARGET_LABEL" ]] || die "Konfirmasi tidak cocok, restore dibatalkan."

log "Restore (single transaction: gagal = tidak ada perubahan) ..."
pg_restore "${CONN[@]}" --clean --if-exists --no-owner --no-privileges --single-transaction --exit-on-error "$TMP"
log "Restore selesai. Jalankan 'php artisan migrate --force' bila versi skema aplikasi lebih baru dari backup."
