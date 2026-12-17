# Panduan Lanjutan & Handoff Proyek (`cloudcuy`)

Dokumen ini dibuat sebagai panduan bagi tim setelah melakukan `git pull`, berisi status fitur yang sudah selesai, cara menjalankan di lokal, serta daftar tugas yang belum dikerjakan.

---

## 1. Cara Setup Setelah `git pull` (Lokal Windows / Laragon)

1. **Install dependencies:**
   ```bash
   composer install
   ```
2. **Siapkan `.env`:**
   - Salin `.env.example` menjadi `.env` (jika belum ada) dan jalankan `php artisan key:generate`.
   - Pastikan konfigurasi database mengarah ke MySQL Laragon:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=fp_cloudcomputing
     DB_USERNAME=root
     DB_PASSWORD=

     SERVER_DRIVER=mock
     SERVER_API_URL=http://127.0.0.1:8080/api
     SERVER_API_TOKEN=
     FEATURE_VPS_ENABLED=false
     FEATURE_POWERDNS_ENABLED=false
     ```
3. **Buat database & jalankan migrasi + seeder:**
   - Nyalakan **MySQL** di Laragon, buat database bernama `fp_cloudcomputing`.
   - Jalankan:
     ```bash
     php artisan migrate:fresh --seed
     php artisan storage:link
     ```
4. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

### Akun Demo (Hasil Seeder)
- **Admin:** `http://127.0.0.1:8000/login?as=admin` → `admin@cloudcuy.my.id` / `password`
- **Client (Raka):** `http://127.0.0.1:8000/login` → `raka@contoh.id` / `password`

---

## 2. Yang Sudah Selesai (Fase 1 – Fase 4)

- **Fase 1 (Pondasi Data & Adapter Server):**
  - Seluruh migration, model, relasi, dan seeder (`users`, `hosting_packages`, `client_services`, `orders`, `invoices`, `domains`, `databases`, `ftp_accounts`, `vps_containers`, `tickets`, `ticket_messages`, `server_settings`, `provisioning_logs`).
  - Kontrak `App\Contracts\ServerManagerInterface` beserta `MockServerManager` (simulasi lokal) dan `RemoteApiServerManager` (siap tembak REST API Server Agent).
- **Fase 2 (UI Kit & Website Jualan):**
  - Desain neo-brutalist `cloudcuy` (`public/assets/css/cloudcuy.css`, `public/assets/js/cloudcuy.js`).
  - Landing page, katalog Hosting & VPS, checkout, pembayaran QRIS/Transfer + upload bukti bayar, status verifikasi, bantuan, dan auth (`/login`, `/register`, `/forgot-password`).
- **Fase 3 (Panel Admin `/admin/*`):**
  - Ringkasan dashboard, Pelanggan (+ tambah manual, reset password, suspend/unsuspend, hapus), Pesanan & Paket (verifikasi bukti bayar + zoom + CRUD paket), Server (`Service Stack Control`, `Container VPS`, `Console Log`), Tiket Bantuan, dan Pengaturan (termasuk **Koneksi Server Fisik** `mock`/`api` & **Test Connection**).
- **Fase 4 (Panel User `/client/*`):**
  - Ringkasan, Website Manager (domain/subdomain, PHP 8.1–8.3, SSL, hapus), File & FTP (Remote File Manager + Code Editor + Rename/Hapus + FTP), Database Manager (MariaDB + password sekali tampil), VPS Manager, Tagihan & Invoice PDF, Bantuan, dan Akun.

---

## 3. Yang Belum Dikerjakan (Next Steps)

Berikut daftar hal yang **belum** diimplementasikan dan siap dilanjutkan:

1. **Hardening Keamanan & Session:**
   - Aktifkan `SESSION_ENCRYPT=true` di `.env` dan pastikan cookie `http_only`, `same_site=lax`, `secure` (di produksi).
   - Middleware global `SecurityHeaders` (`X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Content-Security-Policy`, `Permissions-Policy`).
   - Middleware cek status user aktif pada setiap request (jika di-suspend admin saat sedang login, otomatis logout).
   - Rate limiting (`throttle`) pada `/login`, `/register`, `/forgot-password`, `/pesan`, dan `/bantuan`.
   - Validasi wajib `https://` untuk `SERVER_API_URL` saat mode `api` di produksi.

2. **Sistem Peringatan (*Warning*), Ban & Deteksi Aktivitas Mencurigakan:**
   - Fitur **Beri Peringatan** di Detail Pelanggan Admin + banner peringatan di Panel User + auto-suspend jika mencapai batas peringatan.
   - Pencatatan log `[WARN]` otomatis untuk: gagal login berulang, percobaan melebihi kuota paket, dan percobaan *path traversal* di File Manager.
   - **Disk Quota Guard** saat upload file di File Manager.

3. **Integrasi Server Fisik Ubuntu (Tim Server):**
   > [!IMPORTANT]
   > Langkah koneksi ke server fisik hanya dilakukan **ketika Server Agent di server fisik Ubuntu sudah benar-benar siap** dan **membutuhkan konfirmasi tim/pemilik server** terlebih dahulu sebelum mengubah mode dari `MOCK` ke `LIVE API`.

   - Membangun **Server Agent** di server fisik Ubuntu yang mengimplementasikan endpoint sesuai kontrak `ServerManagerInterface` di `.agent/rules/panel-architect.md` (prioritas 4 stack inti: `OpenLiteSpeed`, `MariaDB`, `Pure-FTPd`, `Cloudflare Tunnel` + Remote File Manager).
   - Setelah Server Agent siap dan ada konfirmasi untuk menghubungkan, masuk ke **Admin → Pengaturan → Koneksi Server Fisik**, ubah driver ke `LIVE API`, masukkan URL & API Key, lalu klik **Test Connection**.
