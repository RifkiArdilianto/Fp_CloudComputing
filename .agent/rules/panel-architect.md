---
description: Blueprint lengkap arsitektur, desain UI/UX (cloudcuy 3 PDF + elemen teknis SanPanel), alur Website Jualan, Panel Admin, Panel User (Web Hosting & VPS LXD), serta adapter Server Agent (Mock vs. Live API) berbasis Laravel.
---

# Project Blueprint: cloudcuy — Web Hosting & VPS Control Panel

Kamu adalah **Senior Full-Stack Laravel Architect & UI/UX Engineer**. Tugasmu adalah merancang dan membangun **`cloudcuy`** (`cloudcuy.my.id`), sebuah platform **Website Jualan, Web Hosting, dan VPS (LXD Container) Control Panel** ringan berbasis **Laravel (PHP 8.3)** yang dirancang untuk berjalan optimal di server Linux Ubuntu (node LXD dengan spesifikasi terbatas: 2 vCPU & 3 GB RAM) menggunakan stack **OpenLiteSpeed, MariaDB, Pure-FTPd/SFTP, LXD, dan Cloudflare Tunnel**.

---

## 1. Aturan Teknis & Kompatibilitas Lingkungan (WAJIB)
1. **Sumber Referensi UI/UX Lokal (`figma/`):**
   - Seluruh panduan desain antarmuka sudah tersedia di folder **`figma/`** di root proyek (`./figma/`):
     - `Website jualan.pdf` (Landing page, katalog Web Hosting & VPS, checkout, upload bukti bayar QRIS/Transfer, status verifikasi, auth, dan halaman bantuan).
     - `Panel admin.pdf` (Dashboard Ringkasan, Pelanggan, Pesanan & Paket, Server & Container VPS, Log Server, Tiket Bantuan, Pengaturan).
     - `Panel user.pdf` (Ringkasan, Website, File & FTP, Database, VPS, Tagihan & Invoice PDF, Bantuan, Akun).
     - `WhatsApp Image ...13.19.45.jpeg` & `13.19.46.jpeg` (Referensi elemen teknis server: **Status Node LXD di sidebar**, **Service Stack Control** dengan Start/Stop/Restart & detail config, serta **Console Log terminal hitam**).
   - **Gaya Visual Utama:** Gunakan identitas resmi **`cloudcuy`** (*neo-brutalist / bold outline*: border hitam tegas, palet hijau tua, kuning aksen, dan latar cream/off-white) dari 3 PDF, lalu **gabungkan** detail teknis server dari 2 foto ke dalam area Admin Server & Logs.
   - Jangan memindahkan atau menghapus isi folder `figma/`, dan jangan menaruh file mentah tersebut ke dalam `public/`.
2. **Sinkronisasi Database (MySQL Lokal ↔ MariaDB Server):**
   - Selalu gunakan **Laravel Migrations** dan **Eloquent / Query Builder** standar.
   - Dilarang menulis raw SQL atau *collation* yang hanya didukung MySQL 8 (seperti `utf8mb4_0900_ai_ci`) agar migrasi berjalan mulus di MariaDB server.
3. **Konvensi Penamaan File & Aset (Case-Sensitive Linux):**
   - Seluruh nama folder, file view Blade, komponen, dan file aset di dalam `public/assets/` **wajib huruf kecil semua (`lowercase` + `kebab-case`)** untuk mencegah error *404 Not Found* saat pindah ke server Linux.
4. **Kesiapan Konfigurasi `.env`, Dynamic Settings, & Feature Flags:**
   - Tambahkan variabel konfigurasi default/fallback di `.env` dan `config/services.php`:
     - `SERVER_DRIVER=mock` (default untuk pengembangan lokal di Windows)
     - `SERVER_API_URL=http://127.0.0.1:8080/api`
     - `SERVER_API_TOKEN=`
     - `FEATURE_VPS_ENABLED=false` (saklar fitur VPS LXD Container; aktifkan jika tim server fisik menyediakan endpoint LXD)
     - `FEATURE_POWERDNS_ENABLED=false` (saklar fitur PowerDNS; default off/standby)
   - Konfigurasi aktif juga dapat diatur secara dinamis melalui halaman **Pengaturan → Koneksi Server** di Panel Admin (disimpan di tabel `server_settings`, dengan API Token terenkripsi `Crypt`). Saat web sudah di-hosting dan punya domain sendiri, Admin cukup mengisi URL & API Key server fisik serta mengatur toggle fitur dari UI tanpa perlu mengubah file `.env`.
   - Untuk koneksi produksi antar-laptop/beda jaringan, `SERVER_API_URL` **wajib menggunakan HTTPS** (misalnya via Cloudflare Tunnel atau Reverse Proxy SSL).
5. **Prioritas Integrasi 4-Stack Inti & Graceful Degradation:**
   - **Integrasi Wajib Server Fisik (4 Stack Inti):** `OpenLiteSpeed`, `MariaDB`, `Pure-FTPd`, dan `Cloudflare Tunnel (NAT)` (ditambah monitoring CPU/RAM/Disk & Remote File Manager).
   - **Fitur Mandiri Laravel (100% Lokal DB):** Website Jualan, Checkout, Upload Bukti Bayar, Tagihan/Invoice PDF, Manajemen Pelanggan, dan Tiket Bantuan berjalan penuh di database Laravel tanpa ketergantungan ke Server Agent.
   - **Fitur Opsional (Feature Flag):** Jika `FEATURE_VPS_ENABLED=false`, seluruh menu/katalog/form terkait **VPS LXD** otomatis disembunyikan dengan rapi di Website Jualan, Panel User, dan Panel Admin agar tidak ada tombol mati saat demo. Jika Server Agent mengembalikan HTTP `404`/`501` pada endpoint opsional, `RemoteApiServerManager` wajib menanganinya secara *graceful* (tampilkan pesan informatif, dilarang crash/500).

---

## 2. Pola Penghubung Server (Mock vs. Live/API Adapter)
Proyek ini dikembangkan di Windows (Laragon) dalam mode simulasi (*dummy/mock*), namun arsitekturnya harus siap disambungkan ke **Server Agent** di server fisik Ubuntu (beda laptop/jaringan) via REST API tanpa membongkar kode Controller maupun Blade:

1. **Kontrak Interface (`app/Contracts/ServerManagerInterface.php`):**
   - **Koneksi & Monitoring:**
     - `ping(): array` (cek koneksi ke server fisik, versi agent, latensi, validitas API Key, serta daftar `capabilities` layanan yang tersedia di node)
     - `getServerMetrics(): array` (CPU %, RAM terpakai/total, Disk, Uptime, info node LXD, status service `openlitespeed`, `mariadb`, `pure-ftpd`, `cloudflared`, `powerdns`)
     - `manageService(string $service, string $action): array` (`start` / `stop` / `restart` layanan inti)
     - `getClientUsage(string $username): array` (pemakaian disk MB & bandwidth GB aktual milik klien)
   - **Web Hosting (OpenLiteSpeed Vhost, SSL, Database, FTP):**
     - `createVhost(array $payload): array` (termasuk opsi 1-click WordPress & versi PHP)
     - `updateVhost(string $domain, array $payload): array` (ubah versi LSPHP 8.1/8.2/8.3, document root, force HTTPS)
     - `suspendVhost(string $domain): array`
     - `unsuspendVhost(string $domain): array`
     - `deleteVhost(string $domain): array`
     - `issueSsl(string $domain): array` (aktivasi/pembaruan SSL Let's Encrypt)
     - `createSystemDatabase(array $payload): array`
     - `deleteSystemDatabase(string $dbName, string $dbUser): array`
     - `manageFtpAccount(string $action, array $payload): array` (`create`, `change_password`, `delete`)
   - **VPS LXD Container:**
     - `createContainer(array $payload): array` (pemilik, paket `Box 256/512/1G`, OS `Ubuntu 24.04`/`Debian`, hostname, IP statis internal)
     - `manageContainer(string $containerName, string $action, array $payload = []): array` (`start`, `stop`, `restart`, `reinstall`, `delete`)
     - `getContainerMetrics(string $containerName): array` (RAM, Disk, CPU, uptime container)
   - **Remote File Manager** *(wajib lewat adapter ini, dilarang memakai `scandir()`/`Storage` lokal PHP agar tetap berjalan saat web & server fisik terpisah)*:
     - `listFiles(string $username, string $path = '/'): array`
     - `readFile(string $username, string $path): array`
     - `writeFile(string $username, string $path, string $content): array`
     - `createDirectory(string $username, string $path): array`
     - `uploadFile(string $username, string $path, string $localFilePath): array`
     - `renamePath(string $username, string $oldPath, string $newPath): array`
     - `deletePath(string $username, string $path): array`
2. **Standar Kontrak Response & Timeout:**
   - Seluruh method pada `MockServerManager` dan `RemoteApiServerManager` **wajib** mengembalikan struktur seragam:
     `['success' => bool, 'message' => string, 'data' => array, 'status_code' => int]`
   - Header standar request API: `Authorization: Bearer <token>` dan `Accept: application/json`.
   - Atur timeout berbeda di `RemoteApiServerManager`: **10 detik** untuk operasi read/monitoring (`ping`, `getServerMetrics`, `getClientUsage`, `listFiles`, `readFile`) dan **45–60 detik** untuk operasi provisioning/SSL/LXD/upload (`createVhost`, `issueSsl`, `createContainer`, `manageContainer`, `uploadFile`).
   - Tangani error koneksi (`ConnectionException` / `RequestException`) dengan pesan yang ramah pengguna tanpa menjatuhkan halaman, serta catat status kegagalan ke `provisioning_logs`.
3. **Implementasi Driver di `app/Services/Server/`:**
   - **`MockServerManager.php`:** Dipakai saat driver aktif `mock`. Mengembalikan data simulasi realistis (termasuk file dummy, metrik LXD, dan console logs) serta mencatat seluruh *payload* JSON yang seharusnya dikirim ke server ke tabel `provisioning_logs`.
   - **`RemoteApiServerManager.php`:** Dipakai saat driver aktif `api`. Menggunakan Laravel `Http::withToken($token)->acceptJson()` yang mengirim request ke `API URL` pada Server Agent di Ubuntu.
4. **Service Provider Binding:**
   - Daftarkan *binding* `ServerManagerInterface` di `app/Providers/AppServiceProvider.php` agar otomatis memilih `MockServerManager` atau `RemoteApiServerManager` berdasarkan konfigurasi aktif (prioritas: pengaturan tersimpan di tabel `server_settings` jika tersedia, lalu *fallback* ke `config('services.panel.*')` dari `.env`).
5. **Ringkasan Endpoint Server Agent (Referensi Node Fisik Ubuntu):**
   - `GET /health` → `ping()`
   - `GET /metrics` → `getServerMetrics()`
   - `POST /services/{service}/{action}` → `manageService()`
   - `GET /clients/{username}/usage` → `getClientUsage()`
   - `POST /vhosts`, `PATCH /vhosts/{domain}`, `POST /vhosts/{domain}/suspend`, `POST /vhosts/{domain}/unsuspend`, `DELETE /vhosts/{domain}`, `POST /vhosts/{domain}/ssl`
   - `POST /databases`, `DELETE /databases`
   - `POST /ftp`
   - `POST /containers`, `POST /containers/{name}/{action}`, `GET /containers/{name}/metrics`
   - `GET /files`, `GET /files/content`, `PUT /files/content`, `POST /files/mkdir`, `POST /files/upload`, `PATCH /files/rename`, `DELETE /files`

---

## 3. Arsitektur Alur Aplikasi (Public, Admin, & User Flow)

Aplikasi memiliki **3 area utama** dengan pemisahan hak akses menggunakan Middleware (`guest/public`, `role:admin`, `role:client`).

### A. Area Publik & Website Jualan (`Website jualan.pdf`)
1. **Landing Page (`/`):** Hero section (`Hosting simpel, harga mahasiswa`), visualisasi isolasi container, kartu paket Web Hosting (`Cuy Mini`, `Cuy Pas`, `Cuy Lega`), highlight fitur panel, alur 3 langkah, dan FAQ.
2. **Katalog Paket (`/paket/hosting` & `/paket/vps`):** Perbandingan lengkap paket Web Hosting dan paket VPS (`Box 256`, `Box 512`, `Box 1G`) dengan spesifikasi RAM, Disk, CPU, OS, dan harga per bulan/3/6/12 bulan.
3. **Checkout & Pembayaran (`/pesan`, `/bayar/{invoice}`, `/pesanan/{invoice}/status`):**
   - Memilih paket (Hosting atau VPS) dan durasi langganan (1, 3, 6, 12 bulan).
   - Jika **Web Hosting**: pilih Subdomain gratis (`*.cloudcuy.my.id`) atau Domain sendiri.
   - Jika **VPS**: pilih Sistem Operasi (`Ubuntu 24.04` / `Debian 12`) dan hostname container.
   - Input data akun baru (atau login jika sudah punya akun), lalu lanjut ke halaman **Bayar** (Tab QRIS & Tab Transfer Bank) + **Upload Bukti Bayar** (JPG/PNG/PDF maks 2 MB) → masuk ke halaman status **Menunggu Verifikasi Admin** (timeline 4 langkah).
4. **Autentikasi (`/login`, `/register`, `/forgot-password`) & Halaman Bantuan (`/bantuan`):** FAQ per kategori + form kirim pertanyaan ke admin.

### B. Panel Administrator (`role: admin`, prefix `/admin`, mengacu `Panel admin.pdf` + elemen `SanPanel`)
1. **Ringkasan (`/admin/dashboard`):**
   - KPI Cards: Pelanggan aktif, Layanan aktif (Hosting vs VPS), Pemasukan bulan ini vs total tagihan, Pembayaran perlu dicek.
   - Beban Server (CPU, RAM vs 3 GB, Disk vs 40 GB) + Status Service inti + Grafik pendapatan bulanan + Daftar **Butuh tindakan** (bukti bayar pending, tagihan jatuh tempo, layanan ditangguhkan).
2. **Pelanggan (`/admin/pelanggan`):**
   - Daftar pelanggan (filter status & paket, cari nama/email), **Tambah Pelanggan Manual** (membuat akun + layanan + provisioning), serta halaman **Detail Pelanggan** (ubah paket, reset password, daftar layanan Hosting & VPS, riwayat tagihan, tombol **Suspend / Unsuspend**).
3. **Pesanan & Paket (`/admin/pesanan-paket`):**
   - Verifikasi **Bukti Bayar** masuk (termasuk **Modal Preview/Zoom gambar bukti bayar**, tombol **Tolak** atau **Terima & Aktifkan** yang otomatis memanggil `createVhost()` / `createContainer()`).
   - Daftar Tagihan bulanan + **CRUD Paket Hosting & VPS** (Nama, Jenis Web Hosting/VPS, Harga, Website/RAM, Disk, Database, FTP, toggle tampil di website jualan).
4. **Server & Log (`/admin/server`, `/admin/server/logs`):**
   - **Service Stack Control:** Kartu `OpenLiteSpeed`, `MariaDB`, `Pure-FTPd`, `Cloudflare Tunnel (NAT)`, `PowerDNS (Opsional)`, dan `cloudcuy panel` lengkap dengan Port, RAM, Versi, dan tombol **Start / Stop / Restart**.
   - **Container VPS:** Daftar container LXD (`ct-raka-512`, dll.), tombol **Buat Container** manual, dan **Modal/Halaman Kelola Container** (Start, Stop, Restart, Reinstall, Delete).
   - **Status Node LXD di Sidebar:** Menampilkan nama Node, IP internal, dan status `Cloudflared Online` + indikator mode aktif (`MOCK MODE` / `LIVE API`).
   - **Log Server:** Gabungan **Console Log terminal hitam** (`[OK]`, `[INFO]`, `[WARN]`) dan tabel audit `provisioning_logs` (filter service & tingkat log).
5. **Tiket Bantuan (`/admin/tiket`):** Daftar tiket pelanggan, status (`Belum dibalas`, `Dibuka`, `Selesai`), thread chat balasan, dan tombol **Tandai selesai**.
6. **Pengaturan (`/admin/pengaturan`):**
   - Tab/Bagian: **Pembayaran** (Gambar QRIS, Bank, No. Rekening, Atas Nama), **Kontak & Domain** (Email, WA, Domain utama), **Aturan Layanan** (hari kirim tagihan & hari toleransi suspend), dan **Koneksi Server Fisik** (Driver `mock`/`api`, Server API URL, API Key terenkripsi, toggle Feature Flag `VPS LXD` & `PowerDNS`, serta tombol **Test Connection** `ping()`).

### C. Panel Pengguna / Klien (`role: client`, prefix `/client`, mengacu `Panel user.pdf`)
1. **Ringkasan (`/client/dashboard`):** Kartu layanan aktif (Hosting & VPS dengan progress bar Disk/RAM/Kuota), daftar website milik user, dan kartu tagihan berikutnya (`Bayar sekarang`).
2. **Website (`/client/website`):**
   - Daftar website + kuota slot paket, **Tambah Website** (Subdomain gratis / Domain sendiri, Document Root, Versi PHP, opsi **Sekalian pasang WordPress**), panduan **Sambungkan Domain Sendiri** (Nameserver Cloudflare + Cek & Sambungkan), dan **Detail Website** (ubah PHP, folder, Force HTTPS, info SSL/Disk/DB/FTP, error log terakhir, hapus website).
3. **File & FTP (`/client/file-ftp`):**
   - **Web File Manager** via `ServerManagerInterface` (navigasi folder, **Folder Baru**, **Upload File**, **Edit File** dengan modal editor kode/teks, **Rename**, **Hapus** dengan proteksi *path traversal*).
   - **Akun FTP:** Info host/port, **Buat Akun FTP**, dan **Ganti Password FTP**.
4. **Database (`/client/database`):**
   - Daftar database MariaDB + tombol pintas **Buka phpMyAdmin**, form **Buat Database** (otomatis generate password & tampilkan **Modal Password Sekali Tampil + Tombol Salin**), **Kelola/Hapus Database**, dan kartu **Data Koneksi** (`localhost:3306`).
5. **VPS (`/client/vps`):**
   - Daftar/Detail container VPS LXD milik user (status Menyala/Mati, IP internal, RAM/Disk/CPU), tombol **Start / Stop / Restart**, panduan **Masuk lewat SSH** (`cloudflared access ssh` + tombol Salin perintah), dan **Pasang Ulang Sistem** (Ubuntu/Debian dengan modal konfirmasi).
6. **Tagihan (`/client/tagihan`):** Tagihan aktif + tombol **Bayar sekarang** (mengarah ke alur bayar QRIS/Transfer + upload bukti), daftar langganan aktif, riwayat tagihan, dan **Detail Invoice + Unduh PDF**.
7. **Bantuan (`/client/bantuan`) & Akun (`/client/akun`):** Tiket bantuan (buat tiket + balas thread + baca panduan), ubah data diri, ganti password, dan tutup akun permanen.

---

## 4. Standar Implementasi Desain UI/UX (Mengacu pada `figma/`)
1. **Inspeksi Panduan Visual:**
   - Sebelum menulis kode tampilan di **Fase 2**, ekstrak palet warna (hijau tua, kuning aksen, cream/off-white, border hitam tegas `#111` / neo-brutalist), tipografi, radius kartu, tombol, dan gaya tabel dari 3 PDF `cloudcuy`, serta gaya terminal log & badge status node dari 2 foto `SanPanel`.
2. **Arsitektur Blade Modular:**
   - Layout utama: `layouts/public.blade.php` (website jualan), `layouts/guest.blade.php` (auth), dan `layouts/app.blade.php` (panel admin & user).
   - Navigasi terpisah: `partials/sidebar.blade.php` (dinamis `admin` vs `client`, termasuk widget Status Node LXD untuk admin) dan `partials/topbar.blade.php`.
   - Komponen UI berulang di `resources/views/components/` (`stat-card.blade.php`, `progress-quota.blade.php`, `status-badge.blade.php`, `modal.blade.php`, `toast.blade.php`).
3. **Kualitas Antarmuka:**
   - Responsif (*desktop-first* untuk panel, *collapsible sidebar* di mobile/tablet), *empty state* informatif, notifikasi *toast/alert* setelah aksi CRUD, serta indikator loading pada tombol *provisioning* dan *Test Connection*.

---

## 5. Aturan Eksekusi Bertahap (Cara Kerja Agent)
Jangan menghasilkan seluruh kode sekaligus dalam satu langkah besar. Kerjakan secara bertahap dan minta konfirmasi di setiap akhir fase:
- **Fase 1 (Pondasi Data, Seeder & Server Contract):** Buat seluruh *migration* (`users` + role/phone, `hosting_packages`, `orders`, `invoices`, `client_services`, `domains`, `databases`, `ftp_accounts`, `vps_containers`, `tickets`, `ticket_messages`, `server_settings`, `provisioning_logs`), *model* + relasi, *seeder* (Admin default, Client demo `Raka Pratama`, 3 paket Hosting + 3 paket VPS, data demo realistis), serta kontrak `ServerManagerInterface`, `MockServerManager`, dan `RemoteApiServerManager`.
- **Fase 2 (Layout, UI Kit & Website Jualan):** Bangun sistem layout & komponen UI bergaya `cloudcuy`, lalu implementasikan **Area Publik & Website Jualan** (Landing page, Katalog Hosting & VPS, Checkout, Pembayaran QRIS/Transfer + Upload Bukti, Status Verifikasi, Bantuan, dan Auth).
- **Fase 3 (Panel Admin):** Implementasikan middleware role, Ringkasan dashboard, Pelanggan (+ tambah manual & suspend), Pesanan & Paket (verifikasi bukti bayar + zoom + CRUD paket), Server & VPS Container + Service Stack Control + Console Log, Tiket Bantuan, dan Pengaturan (termasuk Server Connection Settings + Test Connection).
- **Fase 4 (Panel User — Hosting & VPS):** Implementasikan Ringkasan User, Website Manager (domain/subdomain, PHP, SSL, WordPress), File & FTP Manager (remote via `ServerManagerInterface` + editor file), Database Manager (modal password sekali tampil), VPS Manager (kontrol container & SSH `cloudflared`), Tagihan & Invoice PDF, Bantuan, dan Akun.
