# Panduan UAS: Clone → Database → Bug Fixing → Push → Deploy

Kode di folder ini SUDAH diperbaiki.

## 0. Siapkan
XAMPP, Git, Composer, PHP 8.3 (cek: `php -v`). Project ini Laravel 13, PHP 8.2 tidak didukung.

## 1. Clone
    git clone https://github.com/USERNAME/NAMA-REPO.git
    cd NAMA-REPO
    composer install
    copy .env.example .env
    php artisan key:generate

## 2. Database
1. Buka XAMPP, Start **Apache** dan **MySQL**.
2. Buka http://localhost/phpmyadmin, buat database `perpustakaan`.
3. Di `.env`, ubah (hapus tanda #):

        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=perpustakaan
        DB_USERNAME=root
        DB_PASSWORD=
        MAIL_MAILER=log

4. Jalankan:

        php artisan migrate
        php artisan db:seed --class=BookSeeder
        php artisan storage:link
        php artisan serve

5. Buka http://127.0.0.1:8000

## 3. Bug fixing
Cara kerja: jalankan, baca error, cari file, perbaiki, refresh.

### app/Http/Controllers/BookController.php
| Salah | Benar |
|---|---|
| `'tanggal'` di `$allowedSorts` | `'tgl_terbit'` |
| `=== 'asc' ? 'asc' : 'asc'` | `=== 'desc' ? 'desc' : 'asc'` |
| `paginate($batas)` | `paginate($batas)->withQueryString()` |
| `$books->count()` | `Book::count()` |
| `Book::count('harga')` | `Book::sum('harga')` |
| `view('books.create')` | `view('book.create')` |
| `function stroe` | `function store` |

### Nama file view (resources/views/book)
- `ubah_buku.blade.php` → `edit.blade.php`
- `pencarian.blade.php` → `search.blade.php`

### routes/web.php
- `'serach'` → `'search'`
- `middleware(['is_admin'])` → `middleware(['admin'])` (alias ada di `bootstrap/app.php`)
- `['auth', 'verified']` → `['auth']`

### Verifikasi email (dimatikan)
- `app/Models/User.php`: hapus `implements MustVerifyEmail` dan baris `use`-nya
- `config/fortify.php`: hapus `Features::emailVerification(),`

### app/Notifications/LoginNotification.php
- `['mail', 'database']` → `['mail']`
- `$this->user->username` → `$this->user->name`

### Upload dan tampil cover
- `create.blade.php` dan `edit.blade.php`: di `<form>` tambah `enctype="multipart/form-data"`
- `index.blade.php`: `asset('uploads/' . ...)` → `asset('storage/' . ...)`

### Tabel, sorting, pagination (book/index.blade.php)
- Tambah `<th>Cover</th>` setelah kolom ID
- Link Judul dan Harga: pakai `'direction' => ($sort == 'KOLOM' && $direction == 'asc') ? 'desc' : 'asc'` (Harga tadinya salah pakai `order`)
- Pindahkan blok pagination ke dalam `card-body`

### Layout (Bootstrap di repo ini versi 4)
- `layout/master.blade.php`: CSS `http://localhost:8000/...` → `{{ asset('css/bootstrap.min.css') }}`
- Tambah tombol `navbar-toggler` (`data-toggle="collapse" data-target="#navbarNav"`)
- `class="collapse"` → `class="collapse navbar-collapse"`
- `route('users.index')` → `route('user.index')`
- `me-auto`/`ms-auto` → `mr-auto`/`ml-auto`
- Tombol tutup alert: `class="close" data-dismiss="alert"`
- `AppServiceProvider.php`: `useBootstrapFive()` → `useBootstrapFour()`

### Deploy
- `bootstrap/app.php`: tambah `$middleware->trustProxies(at: '*');`

## 4. Cek fitur
Register user dan admin, login (muncul notifikasi), tambah/edit/hapus buku, upload cover, search, sorting, pindah halaman, total buku dan harga, menu Data User (admin).

## 5. Push
Kalau folder hasil clone dari repo kamu sendiri:

    git add .
    git commit -m "fix bug"
    git push

Kalau dari ekstrak zip ini (belum ada git), buat repo KOSONG di GitHub lalu:

    git init
    git add .
    git commit -m "fix bug"
    git branch -M main
    git remote add origin https://github.com/USERNAME/NAMA-REPO.git
    git push -u origin main

Kalau clone dari repo dosen tapi push ke repo kamu:

    git remote set-url origin https://github.com/USERNAME/NAMA-REPO.git
    git push -u origin HEAD

`.env` dan `vendor` memang tidak ikut ter-push.

## 6. Deploy (Railway / Render)
1. Deploy dari repo GitHub, Dockerfile otomatis dipakai.
2. Environment variable: `APP_KEY` (dari `php artisan key:generate --show`), `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=(url deploy)`, `DB_CONNECTION=sqlite`, `MAIL_MAILER=log`.
3. Tanpa volume, data dan cover hilang saat redeploy.

## 7. Kalau ada error
Baca baris pertama pesan error. Log lengkap: `storage/logs/laravel.log`.

| Error | Solusi |
|---|---|
| `php`/`composer`/`git` is not recognized | Belum terpasang atau belum masuk PATH |
| `requires php ^8.3` | Pakai PHP 8.3 |
| `vendor/autoload.php` not found | `composer install` |
| ext-... is missing | Aktifkan extension di `php.ini` (hapus `;`), misal `zip`, `fileinfo`, `pdo_mysql` |
| No application encryption key | `php artisan key:generate` |
| Connection refused (2002) | Start MySQL di XAMPP |
| Unknown database | Buat database di phpMyAdmin, samakan dengan `.env` |
| Table doesn't exist | `php artisan migrate` |
| `.env` diubah tapi tidak ngefek | `php artisan optimize:clear`, lalu `serve` ulang |
| 419 Page Expired | Cek `@csrf` di form |
| 404 | Cek URL dan `php artisan route:list` |
| 405 Method Not Allowed | Samakan method form dengan route (GET/POST/PUT/DELETE) |
| View not found | Cek nama folder dan file di `resources/views` |
| Route not defined | Cek `->name()` |
| Gambar tidak muncul | `php artisan storage:link` dan cek `enctype` |
| git: remote origin already exists | `git remote set-url origin URL` |
| git push rejected | Repo tujuan tidak kosong: `git pull --rebase origin main`, lalu push |
| git: Please tell me who you are | `git config --global user.name "Nama"` dan `git config --global user.email "email"` |
