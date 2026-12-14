# Kebijakan Keamanan — fafakomputer

Dokumen ini menjelaskan cara melaporkan celah keamanan, versi yang didukung,
kontrol keamanan yang sudah diterapkan (dipetakan ke Indeks KAMI BSSN), serta
prosedur operasional backup/restore dan penanganan insiden.

---

## 1. Melaporkan celah keamanan

**Jangan** membuka issue publik untuk celah keamanan.

Kirim laporan secara privat melalui salah satu kanal berikut:

1. **GitHub Private Vulnerability Reporting** — tab *Security* → *Report a vulnerability* pada repositori ini.
2. Email **hello@fafakomputer.web.id** dengan subjek `[SECURITY]`.
3. WhatsApp **+62 895-3650-35256** (untuk hal mendesak; detail teknis tetap kirim via email).

Mohon sertakan: deskripsi celah, langkah reproduksi, dampak, URL/endpoint terkait, dan
(bila ada) bukti konsep. Jangan mengakses, mengubah, atau menyimpan data pribadi pengguna
lain melebihi yang diperlukan untuk membuktikan celah.

| Tahap | Target waktu |
|---|---|
| Konfirmasi laporan diterima | ≤ 3 hari kerja |
| Penilaian awal & tingkat keparahan | ≤ 7 hari kerja |
| Perbaikan celah kritis/tinggi | ≤ 14 hari |
| Perbaikan celah sedang/rendah | rilis terjadwal berikutnya |

Kami tidak menempuh jalur hukum terhadap pelapor yang beritikad baik dan mengikuti panduan ini.

## 2. Versi yang didukung

Aplikasi ini di-deploy sebagai satu layanan web (bukan pustaka), sehingga hanya versi
yang berjalan di produksi yang menerima perbaikan keamanan.

| Versi | Didukung |
|---|---|
| Branch `deploy` (produksi, https://fafakomputer.web.id) | ✅ |
| Branch `main` | ✅ (sumber rilis berikutnya) |
| Commit/branch lain | ❌ |

Platform: PHP 8.2+ (produksi: runtime `vercel-php`), Laravel 12, PostgreSQL (Supabase).

## 3. Kontrol keamanan yang diterapkan

| Indeks KAMI | Kontrol | Implementasi |
|---|---|---|
| 5.15, 6.15 | Tanpa kredensial bawaan | Akun admin awal dibuat `AdminUserSeeder` dari env (`ADMIN_*`); password admin/member bawaan yang pernah ada di riwayat git dinonaktifkan oleh migration |
| 6.15 | Password kuat | Min. 10 karakter, huruf besar+kecil, angka — `PasswordPolicy` |
| 6.15 | 2FA wajib panel admin | TOTP (RFC 6238) untuk role `admin` & `technician`, recovery code sekali pakai, proteksi replay, secret terenkripsi |
| 6.15 | Reset password aman | Password acak 14 karakter, tampil sekali ke admin, member wajib ganti saat login |
| 6.16 | Rate limit & lockout | 5x gagal → kunci 15 menit (login admin/member, verifikasi 2FA, form tracking) + throttle per IP; disimpan di store `database` agar berlaku di serverless |
| 6.17 | Manajemen sesi | Idle timeout panel admin 30 menit; cookie `Secure`, `HttpOnly`, `SameSite=Strict`; isi sesi dienkripsi; ID sesi diregenerasi saat login |
| 5.16, 6.15 | Least privilege | Gate per fitur: `technician` tidak bisa kelola member, staf, voucher, laporan, pengaturan, audit log |
| 5.16, 6.15 | Kelola Staf (akun per orang) | Menu admin *Kelola Staf*: tambah staf (password sementara sekali tampil, wajib ganti + setup 2FA sendiri), ubah role, reset password (sesi lama langsung putus), reset 2FA, nonaktifkan/aktifkan (akun tidak dihapus); admin tidak bisa mengubah akunnya sendiri; semua aksi tercatat di audit log |
| 6.19 | Security headers | CSP ber-nonce (tanpa `unsafe-inline`/`unsafe-eval` pada script), HSTS 1 tahun, `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy: same-origin`, `Permissions-Policy`, SRI untuk Chart.js |
| 6.26 | Pencegahan XSS | Seluruh inline event handler diganti `data-*` + dispatcher (`resources/js/csp-actions.js`); data server ke DOM via `textContent`/properti; validasi format nomor WA |
| 6.26 | Error tanpa bocor info | Halaman error kustom (4xx/5xx); `APP_DEBUG` dipaksa nonaktif di produksi |
| 6.30 | ID tidak dapat ditebak | Kode tiket `FK-/ORD-YYYYMM-XXXXXXXX` (8 karakter acak CSPRNG, ~40 bit) |
| 5.29 | Masking data pribadi | Nama, nomor WA, alamat, dan nomor telepon di teks keluhan disamarkan pada halaman tracking publik |
| 6.9–6.11 | Audit log | Tabel `audit_logs` append-only: login berhasil/gagal, logout, lockout, 2FA, create/update/delete oleh staf (pelaku, objek, waktu, IP); nilai sensitif disamarkan; halaman admin dengan filter |
| 5.14, 7.10 | Persetujuan PDP | Checkbox wajib + halaman `/kebijakan-privasi`; waktu & versi persetujuan disimpan |
| 7.11–7.14 | Hak subjek data | Halaman `/akun`: lihat, ubah, hapus akun (booking dianonimkan); salinan data atas permintaan via kontak privasi |
| 7.15 | Retensi data | `privacy:purge-bookings` (anonimisasi > 24 bulan) & `audit:prune` (> 12 bulan), terjadwal harian |
| 4.10, 5.20, 6.6 | Backup | `scripts/db-backup.sh` (pg_dump → GPG AES-256 → SHA-256), workflow backup harian + uji restore otomatis |
| 6.28, 6.29 | Pengembangan aman | CI: `composer audit`, `npm audit`, Larastan, feature test, gitleaks; Dependabot mingguan |
| 6.31 | Pengelolaan secret | `.env*` di-ignore (kecuali `.env.example`), riwayat git dipindai, gitleaks di CI |

## 4. Konfigurasi produksi (wajib)

Set environment variable berikut di Vercel (*Project Settings → Environment Variables*):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...            # php artisan key:generate --show
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=strict
SESSION_ENCRYPT=true
CACHE_LIMITER_STORE=database  # lockout tidak berfungsi tanpa ini (CACHE_STORE=array di Vercel)
CRON_SECRET=<string acak ≥ 32 karakter>
DB_* / DB_SSLMODE=require
```

Langkah deploy pertama setelah pembaruan keamanan ini:

```bash
php artisan migrate --force
# isi ADMIN_USERNAME, ADMIN_EMAIL, ADMIN_PASSWORD sementara di env, lalu:
php artisan db:seed --class=AdminUserSeeder --force
# hapus ADMIN_PASSWORD dari env setelah berhasil
```

Saat login pertama, admin akan diminta memindai QR 2FA dan menyimpan recovery code.
Setiap pegawai memakai akun sendiri (dibuat lewat *Admin → Kelola Staf*) dan memindai QR 2FA
di HP-nya sendiri; tidak ada akun admin bersama.

Bila staf kehilangan perangkat authenticator: admin lain menekan **Reset 2FA** di *Kelola Staf*.
Hanya bila **semua** admin kehilangan perangkat dan recovery code:
`php artisan security:reset-2fa <username> --env=production` (dari mesin dengan akses database produksi).

## 5. Backup & restore database

### Backup manual

Prasyarat: PostgreSQL client (`pg_dump`/`pg_restore`) versi ≥ versi server Supabase, `gpg`, `sha256sum`.
Gunakan connection string Supabase **port 5432** (direct/session pooler), bukan 6543.

```bash
export SUPABASE_DB_URL='postgresql://postgres.<ref>:<password>@aws-0-<region>.pooler.supabase.com:5432/postgres'
export BACKUP_PASSPHRASE='<passphrase panjang, simpan di password manager>'
./scripts/db-backup.sh
# hasil: backups/fafakomputer-supabase-<UTC>.dump.gpg (+ .sha256)
```

### Backup otomatis

Workflow `.github/workflows/db-backup.yml` berjalan harian 01:30 WIB, menguji hasil backup
(dekripsi + `pg_restore --list`), lalu menyimpannya sebagai artefak terenkripsi selama 30 hari.
Isi secret repositori `SUPABASE_DB_URL` dan `BACKUP_PASSPHRASE`. Fitur *Point-in-Time Recovery*
Supabase (paket berbayar) dapat dipakai sebagai lapisan tambahan.

### Restore

```bash
export BACKUP_PASSPHRASE='...'
# 1. Uji berkas (tanpa menyentuh database)
./scripts/db-restore.sh backups/<berkas>.dump.gpg --verify
# 2. Pulihkan ke database staging/baru terlebih dahulu
export RESTORE_DB_URL='postgresql://...:5432/postgres'
./scripts/db-restore.sh backups/<berkas>.dump.gpg
# skrip meminta ketik ulang nama target; restore berjalan dalam satu transaksi
php artisan migrate --force   # bila skema aplikasi lebih baru dari backup
```

Lakukan **uji restore ke database staging minimal 1x per bulan** dan catat hasilnya.

## 6. Retensi data

| Data | Masa simpan | Mekanisme |
|---|---|---|
| Identitas pada booking (nama, WA, alamat, keluhan, foto) | 24 bulan tanpa aktivitas | `php artisan privacy:purge-bookings` (anonimisasi; `--mode=delete` untuk hapus total, `--dry-run` untuk uji) |
| Audit log | 12 bulan | `php artisan audit:prune` |
| Akun member | sampai dihapus pemilik | halaman `/akun` |

Penjadwalan: `routes/console.php` (02:00 WIB) untuk hosting dengan `schedule:run`; di Vercel
dipicu oleh `vercel.json` → `crons` ke `/internal/cron/retention` (wajib header `Authorization: Bearer $CRON_SECRET`).

## 7. Penanganan insiden (ringkas)

1. **Batasi**: rotasi `APP_KEY` (semua sesi & data terenkripsi ikut tidak berlaku — siapkan re-setup 2FA), password database Supabase, dan `CRON_SECRET`; nonaktifkan akun yang terdampak.
2. **Telusuri**: halaman *Admin → Audit Log* (filter IP/waktu/aktivitas), log Vercel, log Supabase.
3. **Pulihkan**: dari backup terverifikasi terakhir (bagian 5).
4. **Lapor**: kegagalan pelindungan data pribadi wajib diberitahukan kepada subjek data dan lembaga terkait paling lambat 3 x 24 jam (UU No. 27/2022 Pasal 46).
5. **Evaluasi**: catat akar masalah dan perbaikan di dokumen pasca-insiden.

## 8. Risiko sisa yang diketahui

- `style-src` CSP masih mengizinkan `'unsafe-inline'` (atribut `style=` di view). Tidak bisa mengeksekusi script; dapat diperketat setelah atribut style dipindah ke kelas.
- Form tracking memakai GET sehingga kode tiket & nomor WA muncul di URL/riwayat peramban; kebocoran ke situs lain dicegah `Referrer-Policy: same-origin`.
- Password tidak diperiksa terhadap daftar password bocor (HaveIBeenPwned) atas keputusan pemilik sistem; yang berlaku hanya aturan panjang & kompleksitas. Risiko password umum (mis. `Password1234`) dimitigasi oleh 2FA wajib untuk staf dan lockout 5x gagal.
- Advisory `PKSA-dsy9-9bhh-pkx6` (`laravel/pint`, alat format dev, tidak di-deploy) dikecualikan di `composer.json` karena versi perbaikannya membutuhkan PHP 8.3. Hapus pengecualian setelah PHP lokal ≥ 8.3.
- GitHub Actions direferensikan dengan tag versi mayor (`@v4`), bukan hash commit.
