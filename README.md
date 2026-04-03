# Lavuety 2 — Developer Documentation

Starter kit admin berbasis **Laravel 10**, **Inertia.js**, **Vue 3**, dan **Vuetify 4**, dengan navigasi sidebar yang dibaca dari database, kontrol akses per permission (**Spatie Laravel Permission**), dan pengaturan aplikasi lewat **konfigurasi global** (tabel `global_configs`).

![Screenshot aplikasi Lavuety 2](./frame_chrome_mac_dark.png)

## Stack teknologi

| Lapisan | Teknologi |
|--------|-----------|
| Backend | PHP ^8.1, Laravel 10 |
| Frontend | Vue 3, Inertia (`@inertiajs/vue3`), Vite 5 |
| UI | Vuetify 4, Material Design Icons (`@mdi/font`) |
| Auth | Laravel Breeze (Inertia + Vue) |
| RBAC | `spatie/laravel-permission` |
| Routing frontend | Ziggy (`tightenco/ziggy`) |

---

## Ringkasan fitur

### Landing (Welcome)

Halaman depan menampilkan nama aplikasi, tagline, dan metadata dari konfigurasi global. Tombol **Login** dan **Register** hanya relevan jika route tersedia; **Register** disembunyikan jika opsi `registration_open` (di pengaturan global) dinonaktifkan.

### Autentikasi (Breeze + Inertia)

- Login, logout  
- Registrasi pengguna baru (jika registrasi dibuka) — peran default diambil dari konfigurasi `default_role` (biasanya `member`)  
- Lupa password / reset password  
- Verifikasi email  
- Konfirmasi password (untuk aksi sensitif)  
- Pengguna baru yang mendaftar mendapat role sesuai seed/konfigurasi.

### Dashboard

Ringkasan untuk pengguna yang memiliki permission `menu.dashboard.view`: KPI, distribusi peran, daftar pengguna terbaru, dan statistik terkait (total pengguna, entri menu, dll.).

### Profil pengguna

- Mengubah nama dan email (perubahan email dapat memicu ulang verifikasi)  
- Upload **avatar** (file disimpan di disk `public`; pastikan `php artisan storage:link` sudah dijalankan)  
- Tema **light/dark**: toggle di layout mengirim `PATCH` ke `profile.theme` dan menyimpan preferensi di user

### Menu master

CRUD item navigasi bertingkat (parent tanpa route, child memetakan ke **named route** Laravel). Setiap baris memiliki `permission_name` yang dipakai untuk menyaring sidebar — pengguna hanya melihat menu jika punya permission tersebut. Ikon memakai nama kelas MDI (mis. `mdi-view-dashboard-outline`).

### Manajemen pengguna

Daftar pengguna: pembaruan data profil, penugasan **role** Spatie, dan penggantian **password** (sesuai permission `menu.users.manage`).

### Peran (roles)

CRUD role dan penugasan **permission** (daftar permission mengikuti yang terdaftar di aplikasi/ seeder).

### Konfigurasi global

Form terkelompok (app, company, system) untuk nilai seperti nama aplikasi, tagline, data perusahaan, **maintenance**, **buka/tutup registrasi** (`registration_open`), dan **role default** pengguna baru (`default_role`).

### Sidebar dinamis

Struktur menu dibangun dari database, difilter oleh permission user, dan di-share ke Inertia sebagai `navMenus` (lihat middleware `HandleInertiaRequests` dan komponen `NavMenuItems`).

---

## Permission dan peran (seed default)

Permission inti (didefinisikan di `Database\Seeders\LavuetySeeder`):

- Grup menu: `menu.group.dashboard`, `menu.group.manajemen`, `menu.group.pengaturan`  
- Fitur: `menu.dashboard.view`, `menu.profile.view`, `menu.menus.manage`, `menu.users.manage`, `menu.roles.manage`, `settings.global.manage`

Peran contoh:

| Peran | Akses umum |
|--------|------------|
| `super_admin` | Semua permission |
| `moderator` | Dashboard, profil (tanpa menu master, users, roles, pengaturan global) |
| `member` | Sama seperti moderator secara default |

Pada seed, pengguna **Power Member** (`power@lavuety.test`) adalah `member` dengan permission tambahan `menu.menus.manage` agar bisa menguji menu master tanpa jadi super admin.

---

## Instalasi lokal

Lingkungan tipikal: **Windows** dengan **Laragon** atau **XAMPP**. Keduanya menyediakan PHP dan MySQL; untuk frontend dev Anda juga membutuhkan **Node.js** (disarankan LTS) dan **Composer** terpisah jika belum termasuk di stack Anda.

### Prasyarat

- PHP **8.1+** dengan ekstensi umum Laravel: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo` (dan `gd` jika dibutuhkan paket lain)  
- [Composer](https://getcomposer.org/)  
- [Node.js](https://nodejs.org/) (LTS) + npm  
- MySQL atau MariaDB  
- Git (opsional, untuk clone repositori)

### Membuat database

Buat database kosong, misalnya `lavuety2`, lewat phpMyAdmin, HeidiSQL, atau CLI MySQL. Nanti isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di file `.env`.

### Langkah umum (Laragon maupun XAMPP)

1. Letakkan folder proyek di lokasi yang dilayani PHP Anda (lihat bagian Laragon/XAMPP di bawah).  
2. Di root proyek:

   ```bash
   composer install
   ```

3. Salin environment:

   ```bash
   copy .env.example .env
   ```

   Pada Git Bash/Linux: `cp .env.example .env`

4. Edit **`.env`**:
   - `APP_URL` — sesuaikan dengan URL yang Anda pakai (mis. `http://lavuety2.test` untuk virtual host, atau `http://127.0.0.1:8000` jika memakai `php artisan serve`)
   - `DB_CONNECTION=mysql`
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

5. Generate key aplikasi:

   ```bash
   php artisan key:generate
   ```

6. Migrasi dan seed:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

   `DatabaseSeeder` memanggil `LavuetySeeder` (permission, role, menu, konfigurasi global, user demo).

7. Tautan storage untuk avatar profil:

   ```bash
   php artisan storage:link
   ```

8. Dependensi frontend dan Vite (mode pengembangan):

   ```bash
   npm install
   npm run dev
   ```

   Tanpa proses Vite yang berjalan (`npm run dev`) atau tanpa build aset (`npm run build`), tampilan Inertia di lingkungan dev tidak akan lengkap.

9. Jalankan aplikasi backend:
   - **Opsi A:** `php artisan serve` lalu buka `APP_URL` yang cocok (mis. `http://127.0.0.1:8000`)  
   - **Opsi B:** Apache virtual host mengarah ke folder **`public`** proyek (bukan ke root repo)

### Laragon

- Letakkan proyek di folder `www` Laragon (mis. `C:\laragon\www\lavuety2`).  
- Start **Apache** dan **MySQL** dari Laragon.  
- Buat **virtual host** otomatis lewat menu Laragon (atau manual) agar domain seperti `lavuety2.test` mengarah ke `public`.  
- Pastikan perintah `php` dan `composer` yang dipakai di terminal adalah milik Laragon (biasanya via **Terminal** Laragon atau PATH yang sudah diset).  
- Sesuaikan `APP_URL` di `.env` dengan URL virtual host Anda.

### XAMPP

- Letakkan proyek di `C:\xampp\htdocs\lavuety2` (atau path setara).  
- Start **Apache** dan **MySQL** dari XAMPP Control Panel.  
- Jika Apache memakai port **8080** (bukan 80), gunakan `http://localhost:8080/...` dan set `APP_URL` sesuai (termasuk port).  
- Konfigurasi virtual host Apache (opsional) agar document root mengarah ke `...\lavuety2\public`.  
- Pastikan `php` di PATH mengarah ke PHP XAMPP jika menjalankan Artisan dari terminal luar.

### Catatan path Windows

Gunakan path absolut yang konsisten; hindari spasi bermasalah di path jika memungkinkan. Jika proyek berada di folder dengan spasi, selalu jalankan perintah dari direktori root proyek yang benar.

---

## Akun uji (setelah `db:seed`)

| Email | Password | Keterangan |
|--------|----------|------------|
| `admin@lavuety.test` | `password` | Role `super_admin` |
| `mod@lavuety.test` | `password` | Role `moderator` |
| `member@lavuety.test` | `password` | Role `member` |
| `power@lavuety.test` | `password` | Role `member` + permission menu master |

**Peringatan:** Ganti password dan nonaktifkan akun demo di lingkungan production.

---

## Alur penggunaan per menu

Struktur sidebar default di seed (`MenuSeeder`) mengelompokkan menu seperti berikut.

### Dashboard → Ringkasan

1. Login dengan akun yang punya permission `menu.dashboard.view`.  
2. Buka grup **Dashboard** di sidebar → **Ringkasan**.  
3. Halaman menampilkan ringkasan statistik dan informasi peran Anda.

### Manajemen → Profil

1. Buka **Manajemen** → **Profil** (permission `menu.profile.view`).  
2. Ubah nama/email, unggah avatar, simpan.  
3. Tema dari ikon tema di toolbar: perubahan disimpan ke user lewat route `profile.theme`.

### Manajemen → Menu master

1. Butuh permission `menu.menus.manage`.  
2. Tambah / edit / hapus item. Parent bisa tanpa `route_name`; child mengisi `route_name` yang sama dengan **nama route** Laravel (Ziggy) dan `permission_name` yang sudah ada di Spatie agar akses konsisten.

### Manajemen → Manajemen pengguna

1. Butuh `menu.users.manage`.  
2. Pilih pengguna di daftar → perbarui profil, role, atau password sesuai form di halaman.

### Manajemen → Peran

1. Butuh `menu.roles.manage`.  
2. Buat atau edit role, centang permission yang diperlukan, simpan.

### Pengaturan → Konfigurasi global

1. Butuh `settings.global.manage`.  
2. Ubah nilai konfigurasi per grup lalu simpan.  
3. Mengubah **`registration_open`** mempengaruhi apakah tautan/daftar registrasi pada halaman Welcome ditampilkan. Mengubah **`default_role`** mempengaruhi role yang diberikan ke pengguna baru saat registrasi dibuka.

---

## Diagram alur autentikasi (ringkas)

```mermaid
flowchart LR
  welcome[Welcome] --> login[Login]
  welcome --> register[Register jika dibuka]
  login --> dashboard[Dashboard]
  register --> verify[Verifikasi email]
  verify --> dashboard
```

---

## Lisensi

Kerangka Laravel dan dependensi masing-masing mengikuti lisensi aslinya (mis. Laravel: MIT). Sesuaikan bagian lisensi proyek Anda jika starter ini didistribusikan ulang.
