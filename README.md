# SIPLAN — Sistem Pengaduan dan Layanan

Aplikasi web simulasi layanan pengaduan untuk Proyek UAS mata kuliah **Keamanan Komputer**
(bagian Anggota 2: Pengembangan Aplikasi dan Database).

Pelapor mengirim pengaduan, petugas memverifikasi dan menindaklanjuti, administrator mengelola sistem.
Setiap pengaduan punya **nomor tiket unik**, dan setiap perubahan status tercatat di **riwayat tindak lanjut**.

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Database | SQLite (file lokal `database/database.sqlite`) |
| Frontend | Blade, Bootstrap 5.3, Bootstrap Icons, CSS & JS biasa |
| Server lokal | `php artisan serve` |

Semua aset frontend (Bootstrap, ikon, font) **sudah disertakan di folder `public/vendor`**, jadi aplikasi
berjalan tanpa internet dan **tidak perlu Node.js/npm**.

---

## 1. Persyaratan perangkat lunak

| Perangkat lunak | Versi | Cek dengan |
|---|---|---|
| PHP | **8.3 atau lebih baru** | `php -v` |
| Composer | 2.x | `composer -V` |
| Ekstensi PHP | `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `curl` | `php -m` |

Node.js dan npm **tidak wajib**.

> **Windows / XAMPP:** pastikan versi PHP XAMPP minimal 8.3. Buka `php.ini` (di XAMPP: `C:\xampp\php\php.ini`),
> hilangkan tanda `;` di depan baris `extension=pdo_sqlite`, `extension=sqlite3`, `extension=fileinfo`,
> dan `extension=zip`, lalu buka ulang terminal.
> Alternatif yang lebih praktis: [Laravel Herd](https://herd.laravel.com) atau `php.new`.

---

## 2. Cara cepat (satu perintah)

Setelah ZIP diekstrak, buka terminal **di dalam folder proyek**, lalu jalankan:

```bash
composer run setup
php artisan serve
```

`composer run setup` akan menginstal dependensi, membuat `.env`, membuat APP_KEY, membuat file database
SQLite, lalu menjalankan migration beserta seeder. Buka **http://127.0.0.1:8000** setelah server berjalan.

Kalau ingin langkah demi langkah, ikuti bagian 3.

---

## 3. Instalasi langkah demi langkah

### 3.1 Instal dependensi PHP

```bash
composer install
```

Perintah ini membuat folder `vendor/` (sengaja tidak disertakan di ZIP).

### 3.2 Siapkan file `.env`

Linux / macOS / Git Bash:
```bash
cp .env.example .env
```
Windows (Command Prompt):
```cmd
copy .env.example .env
```
Windows (PowerShell):
```powershell
Copy-Item .env.example .env
```

Lalu buat kunci aplikasi:
```bash
php artisan key:generate
```

Konfigurasi penting di `.env` (sudah benar secara default):
```env
APP_URL=http://127.0.0.1:8000
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=sqlite
```
`DB_DATABASE` tidak perlu diisi. Laravel otomatis memakai `database/database.sqlite`.

### 3.3 Buat file database SQLite

Linux / macOS / Git Bash:
```bash
touch database/database.sqlite
```
Windows (Command Prompt):
```cmd
type nul > database\database.sqlite
```
Windows (PowerShell):
```powershell
New-Item database\database.sqlite -ItemType File
```

> Jika langkah ini terlewat, `php artisan migrate` akan bertanya
> *"Would you like to create it?"*. Jawab **yes**.

### 3.4 Jalankan migration

```bash
php artisan migrate
```

### 3.5 Jalankan seeder (data demo)

```bash
php artisan db:seed
```

Atau sekaligus dari awal (menghapus semua data lalu mengisi ulang data demo):
```bash
php artisan migrate:fresh --seed
```

### 3.6 Jalankan aplikasi

```bash
php artisan serve
```

Buka di browser: **http://127.0.0.1:8000**

Jika port 8000 sedang dipakai:
```bash
php artisan serve --port=8080
```
lalu buka `http://127.0.0.1:8080`.

### 3.7 Menghentikan dan menjalankan kembali server

- **Hentikan:** tekan `Ctrl + C` di terminal tempat `php artisan serve` berjalan.
- **Jalankan kembali:** buka terminal di folder proyek, lalu `php artisan serve`.

Data tersimpan permanen di `database/database.sqlite`, jadi **tidak hilang** ketika server dimatikan.
Tidak perlu menjalankan migration atau seeder lagi. Jalankan `php artisan migrate:fresh --seed` hanya
jika ingin mengembalikan data ke kondisi demo awal.

---

## 4. Akun demo

Semua akun memakai password **`password`**.

| Role | Nama | Email |
|---|---|---|
| Administrator | Administrator Sistem | `admin@pengaduan.test` |
| Petugas | Budi Santoso | `petugas1@pengaduan.test` |
| Petugas | Siti Rahmawati | `petugas2@pengaduan.test` |
| Pelapor | Andi Pratama | `pelapor1@pengaduan.test` |
| Pelapor | Dewi Lestari | `pelapor2@pengaduan.test` |
| Pelapor | Rizky Ramadhan | `pelapor3@pengaduan.test` |

Selama `APP_ENV=local`, halaman login menampilkan tombol isi otomatis akun demo.
Pelapor baru juga bisa mendaftar sendiri lewat menu **Daftar sebagai pelapor**.
Seluruh data demo bersifat fiktif.

---

## 5. Fitur

**Administrator**
- Dashboard: total pelapor, petugas, dan pengaduan; jumlah pengaduan baru, diproses, selesai, dan ditolak;
  distribusi status; tren 6 bulan; jumlah pengaduan per kategori; beban kerja petugas.
- Melihat dan memfilter seluruh pengaduan (kata kunci, status, kategori, petugas).
- Menugaskan atau melepas petugas penanggung jawab (tercatat di riwayat).
- CRUD akun pelapor, petugas, dan administrator.
- CRUD kategori pengaduan.

**Petugas**
- Dashboard: total laporan, menunggu verifikasi, sedang diproses, selesai, antrean verifikasi, tugas saya,
  dan laporan terbaru.
- Mencari dan memfilter laporan (tiket/judul/lokasi/pelapor, status, kategori, penugasan).
- Detail laporan, mengubah status mengikuti alur yang sah, dan menambah catatan tindak lanjut.
- Petugas pertama yang memproses laporan otomatis menjadi penanggung jawab.

**Pelapor**
- Dashboard berisi statistik dan pengaduan terbaru miliknya.
- Formulir pengaduan dengan validasi. Nomor tiket dan tanggal pengaduan dibuat otomatis.
- Daftar dan detail pengaduan milik sendiri, progres status, dan timeline riwayat tindak lanjut.

**Alur status**

```
Diajukan → Diverifikasi → Diproses → Ditindaklanjuti → Selesai
   └──────────┴──→ Ditolak  (alasan wajib diisi)
Ditindaklanjuti → Diproses  (jika perlu dikerjakan ulang)
```
Status *Selesai* dan *Ditolak* bersifat final. Aturan transisi ada di `app/Enums/ComplaintStatus.php`.

**Format nomor tiket:** `ADU-YYYYMMDD-NNNN` (urut per hari, contoh `ADU-20261127-0001`), dengan
UNIQUE index di database.

---

## 6. Struktur database

```
users ─────────────┬──< complaints >──── complaint_categories
 (role)            │     │  user_id      (pelapor)
                   │     │  assigned_to  (petugas, nullable)
                   │     │
                   └──< complaint_updates >── complaints
                         user_id (yang memperbarui)
```

| Tabel | Kolom utama | Keterangan |
|---|---|---|
| `users` | id, name, email (unik), password, **role** (`admin`/`petugas`/`pelapor`), phone, timestamps | Akun semua role |
| `complaint_categories` | id, name (unik), description, timestamps | Kategori pengaduan |
| `complaints` | id, **ticket_number (unik)**, user_id, category_id, assigned_to, title, description, location, incident_date, status, submitted_at, timestamps | Data pengaduan |
| `complaint_updates` | id, complaint_id, user_id, previous_status, new_status, note, timestamps | Riwayat status dan tindak lanjut |

**Aturan foreign key (menjaga integritas data):**

| Relasi | Saat data induk dihapus |
|---|---|
| `complaints.user_id → users` | **RESTRICT**: akun yang punya pengaduan tidak bisa dihapus |
| `complaints.category_id → complaint_categories` | **RESTRICT**: kategori yang dipakai tidak bisa dihapus |
| `complaints.assigned_to → users` | **SET NULL**: pengaduan menjadi "belum ditugaskan" |
| `complaint_updates.complaint_id → complaints` | **CASCADE**: riwayat ikut terhapus |
| `complaint_updates.user_id → users` | **RESTRICT**: jejak audit tetap utuh |

Aturan yang sama juga dicek di controller, sehingga pengguna mendapat pesan yang jelas, bukan error database.
Tambahan dari rancangan awal: kolom `users.phone` dan `complaints.incident_date` (tanggal kejadian,
berbeda dengan `submitted_at` yang berarti tanggal pengaduan).

---

## 7. Struktur kode (panduan untuk anggota lain)

```
app/
├── Enums/UserRole.php             # daftar role (satu sumber kebenaran)
├── Enums/ComplaintStatus.php      # status, label, warna, dan aturan transisi
├── Http/Middleware/EnsureUserHasRole.php   # RBAC level route  -> alias 'role'
├── Policies/ComplaintPolicy.php   # RBAC level data (view/create/process/assign)
├── Services/ComplaintService.php  # buat pengaduan, nomor tiket, ubah status, penugasan
├── Http/Controllers/Auth/         # login, logout, registrasi pelapor
├── Http/Controllers/Admin/        # dashboard, akun, kategori, pengaduan
├── Http/Controllers/Petugas/      # dashboard, pengelolaan laporan
├── Http/Controllers/Pelapor/      # dashboard, pengaduan saya
└── Http/Requests/StoreComplaintRequest.php
bootstrap/app.php                  # pendaftaran middleware 'role'
routes/web.php                     # route dikelompokkan per role
database/migrations, database/seeders
resources/views/                   # layouts, partials, admin/, petugas/, pelapor/, auth/, errors/
public/css/app.css, public/js/app.js
tests/Feature/ComplaintFlowTest.php, tests/Unit/ComplaintStatusTest.php
```

**Lapisan otorisasi:**
1. `auth`: wajib login (guard session bawaan Laravel).
2. `role:admin|petugas|pelapor`: middleware per grup route (`routes/web.php`).
3. `ComplaintPolicy`: aturan per data, misalnya pelapor hanya boleh melihat pengaduannya sendiri dan
   petugas hanya boleh memproses laporan yang belum ditugaskan atau ditugaskan kepadanya.
4. `role` **tidak** ada di `$fillable`, jadi tidak bisa diubah lewat mass assignment.

---

## 8. Pengujian otomatis

```bash
php artisan test
```
atau `vendor/bin/phpunit`. Pengujian memakai database SQLite in-memory, jadi tidak menyentuh data demo.

---

## 9. Pekerjaan lanjutan untuk anggota kelompok lain

**Anggota 3 (autentikasi, otorisasi, keamanan aplikasi)**
- Memperkuat kebijakan password (`Password::min(8)->mixedCase()->numbers()->uncompromised()`).
- Lockout/rate limit login yang lebih ketat (saat ini `throttle:10,1` di route login dan register).
- Verifikasi email, reset password, dan opsi 2FA.
- Audit log login/logout dan aksi admin.
- Mengaktifkan `SESSION_ENCRYPT=true`, cookie `secure` dan `http_only` (bersama HTTPS), serta header keamanan
  (CSP, X-Frame-Options, dan lain-lain) melalui middleware.
- Meninjau `ComplaintPolicy` dan `EnsureUserHasRole`, misalnya menambahkan Gate untuk manajemen akun.
- Menghapus kotak akun demo di halaman login (otomatis tersembunyi bila `APP_ENV` bukan `local`).

**Anggota 4 (infrastruktur: firewall, reverse proxy, HTTPS)**
- Konfigurasi Nginx reverse proxy ke aplikasi (`php-fpm` atau `php artisan serve`).
- Sertifikat TLS dan pengalihan HTTP→HTTPS; set `APP_URL=https://…` dan `TrustProxies` bila di belakang proxy.
- Aturan firewall dan IDS/IPS.
- Untuk produksi: `APP_ENV=production`, `APP_DEBUG=false`, `php artisan config:cache route:cache view:cache`.

**Anggota 5 (pengujian dan laporan)**
- Pengujian penetrasi (SQL injection, XSS, CSRF, IDOR, brute force).
  Titik uji yang relevan: form login, form pengaduan, parameter `/…/complaints/{id}`, dan filter pencarian.
- Menambah test case di `tests/Feature`.
- Menyusun laporan akhir kelompok.

---

## 10. Pemecahan masalah

| Masalah | Solusi |
|---|---|
| `could not find driver` | Aktifkan `extension=pdo_sqlite` dan `extension=sqlite3` di `php.ini` |
| `Your requirements could not be resolved … php ^8.3` | Perbarui PHP ke 8.3 atau lebih baru |
| `No application encryption key` | Jalankan `php artisan key:generate` |
| `Database file … does not exist` | Buat `database/database.sqlite` (langkah 3.3) |
| Halaman `419 Sesi kedaluwarsa` | Muat ulang halaman lalu kirim formulir kembali |
| Tampilan berantakan atau ikon hilang | Pastikan folder `public/vendor` ikut terekstrak |
| Port 8000 sudah dipakai | `php artisan serve --port=8080` |
