# Website Jurnal PKL - Dokumentasi Lengkap

## Setup Awal & Instalasi

### 1. Konfigurasi Database

Database sudah dikonfigurasi di file `.env`:

```
DB_DATABASE=jurnal_pkl
DB_USERNAME=root
DB_PASSWORD=reno123
```

### 2. Migrations & Database Schema

Migrations sudah dibuat dan dijalankan. Struktur database:

**Tabel users:**

- id (PK)
- name (string)
- email (string, unique)
- password (string, hashed)
- created_at, updated_at

**Tabel jurnal:**

- id (PK)
- user_id (FK → users)
- tanggal (date)
- jam_datang (time)
- jam_pulang (time)
- kegiatan (text)
- langkah (text)
- alat_bahan (text)
- created_at, updated_at

## Fitur Aplikasi

### 1. Authentication

- ✅ Login dengan email & password
- ✅ Register user baru
- ✅ Protected routes dengan middleware auth
- ✅ Logout functionality

**Routes:**

- `GET/POST /login` - Login page & process
- `GET/POST /register` - Register page & process
- `POST /logout` - Logout (dilindungi middleware auth)

### 2. Dashboard

- ✅ Tampilkan ringkasan jurnal terbaru (5 data terakhir)
- ✅ Statistik: Total jurnal, Jurnal hari ini, Jurnal bulan ini
- ✅ Button untuk create jurnal baru
- ✅ Link ke list jurnal lengkap

**Route:** `GET /dashboard` (auth required)

### 3. Manajemen Jurnal

Semua aksi CRUD untuk jurnal dilindungi middleware auth dan authorization check per user.

**Routes Resource:**

```
GET    /jurnal              - Tampilkan daftar jurnal user
GET    /jurnal/create       - Form create jurnal
POST   /jurnal              - Simpan jurnal baru
GET    /jurnal/{id}         - Detail jurnal
GET    /jurnal/{id}/edit    - Form edit jurnal
PUT    /jurnal/{id}         - Update jurnal
DELETE /jurnal/{id}         - Hapus jurnal
```

**Fitur:**

- Tanggal otomatis dari server (now())
- User ID otomatis dari auth()->id()
- Validasi semua input wajib diisi
- Setiap user hanya melihat jurnal miliknya
- Pagination untuk list jurnal
- Soft delete bisa ditambahkan di masa depan

## File-File Penting

### Models

- `app/Models/User.php` - Model User dengan relasi hasMany(Jurnal)
- `app/Models/Jurnal.php` - Model Jurnal dengan relasi belongsTo(User)

### Controllers

- `app/Http/Controllers/Auth/AuthController.php` - Autentikasi
- `app/Http/Controllers/JurnalController.php` - CRUD Jurnal

### Views

- `resources/views/layouts/app.blade.php` - Layout utama dengan navbar
- `resources/views/auth/login.blade.php` - Login page
- `resources/views/auth/register.blade.php` - Register page
- `resources/views/dashboard.blade.php` - Dashboard page
- `resources/views/jurnal/index.blade.php` - Daftar jurnal
- `resources/views/jurnal/create.blade.php` - Form create
- `resources/views/jurnal/edit.blade.php` - Form edit
- `resources/views/jurnal/show.blade.php` - Detail jurnal

### Routes

- `routes/web.php` - Semua route aplikasi

### Migrations

- `database/migrations/0001_01_01_000000_create_users_table.php`
- `database/migrations/2025_03_28_000000_create_jurnal_table.php`

## Cara Menggunakan

### 1. Development Server

Server sudah berjalan di `http://localhost:8000`

Untuk menjalankan ulang:

```bash
cd c:\laragon\www\laravel\laravel1
php artisan serve --port=8000
```

### 2. Akses Aplikasi

1. Buka `http://localhost:8000`
2. Klik "Register" untuk membuat akun baru
3. Isi nama, email, password
4. Login dengan akun baru
5. Dashboard akan menampilkan ringkasan jurnal
6. Klik "Tambah Jurnal Baru" untuk membuat jurnal
7. Isi semua field (jam datang, jam pulang, kegiatan, langkah, alat bahan)
8. Data akan tersimpan dengan tanggal otomatis
9. Klik "Lihat Semua Jurnal" untuk daftar lengkap

### 3. Menghapus & Edit

- Click "Lihat" untuk melihat detail jurnal
- Click "Edit" untuk mengubah jurnal
- Click "Hapus" untuk menghapus jurnal

## Testing Accounts

Belum ada default test account. Register akun baru untuk testing:

- Email: test@example.com
- Password: password123

## Perintah Artisan Penting

```bash
# Jalankan server
php artisan serve --port=8000

# Fresh migrate (reset database)
php artisan migrate:fresh

# Rollback migrations
php artisan migrate:rollback

# Create model dengan migration
php artisan make:model ModelName -m

# Create controller
php artisan make:controller ControllerName

# Create migration
php artisan make:migration create_table_name
```

## Validasi Form

### Register

- name: required, string, max:255
- email: required, email, unique:users
- password: required, min:8, confirmed

### Login

- email: required, email
- password: required

### Jurnal

- jam_datang: required, date_format:H:i
- jam_pulang: required, date_format:H:i
- kegiatan: required, string
- langkah: required, string
- alat_bahan: required, string

## Keamanan

✅ Password di-hash dengan Bcrypt
✅ CSRF protection pada semua form
✅ Middleware auth melindungi routes
✅ Authorization check di controller (user hanya bisa akses jurnal miliknya)
✅ SQL Injection prevention via Eloquent ORM
✅ XSS prevention via Blade templating

## Teknologi yang Digunakan

- **Framework:** Laravel 11
- **Database:** MySQL
- **Frontend:** Bootstrap 5
- **Authentication:** Laravel built-in Auth
- **ORM:** Eloquent

## Fitur Tambahan yang Bisa Ditambahkan

1. Soft delete untuk jurnal
2. Export PDF untuk jurnal
3. Search & filter jurnal
4. User profile page
5. Change password functionality
6. Remember me login
7. Email verification
8. Password reset
9. Jurnal sharing antar user
10. Notifikasi via email

## Support & Troubleshooting

Jika ada error, cek:

1. `.env` file konfigurasi database
2. Database connection di MySQL Laragon
3. PHP version (harus >= 8.1)
4. Composer dependencies (`composer install`)

Untuk reset database:

```bash
php artisan migrate:fresh
```

---

**Dibuat:** 28 Maret 2026
**Versi:** 1.0
