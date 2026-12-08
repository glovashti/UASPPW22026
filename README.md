# Soal Praktik: Bug Fixing & Deployment Laravel (Perpustakaan)

Repository ini berisi aplikasi manajemen data buku (`BukuLaravel`) yang memiliki beberapa bug pada logika, struktur data, routing, autentikasi, tampilan, dan konfigurasi deployment.

Tugas Anda adalah melakukan **clone**, mencari serta memperbaiki seluruh bug yang ada, memastikan seluruh fitur berjalan normal, lalu melakukan **deployment**.

---

## Notes untuk yang Mengerjakan
> **Pelajari basic-nya terlebih dahulu!**
> Pastikan Anda memahami dasar-dasar Laravel sebelum mulai memperbaiki error:
> - **Struktur Folder & Namespace**: Letak `Controller`, `Model`, `Middleware`, `View` (`resources/views`), `Routes` (`routes/web.php`), dan `Config` (`bootstrap/app.php`, `config/`).
> - **Routing & Alias**: Cara penulisan route, nama route (`->name(...)`), pemanggilan method controller, dan pendaftaran alias middleware.
> - **Eloquent & Struktur Data**: Query builder dasar (`orderBy`, `paginate`, `count`, `sum`, `withQueryString`).
> - **Autentikasi & Middleware**: Alur login/register Fortify, verifikasi email (`MustVerifyEmail`), role user (`admin` vs `user`), dan event/notifikasi login.
> - **Blade & Layout**: Pemanggilan `@extends`, `@section`, komponen Bootstrap (navbar, table, card), `asset()`, dan form upload (`enctype="multipart/form-data"`).

---

## 1. Setup Awal Project
1. Clone repository ini ke komputer lokal Anda.
2. Jalankan `composer install`.
3. Duplikat `.env.example` menjadi `.env`, sesuaikan konfigurasi database, lalu jalankan `php artisan key:generate`.
4. Jalankan migrasi database (`php artisan migrate`).
5. Hubungkan storage publik dengan `php artisan storage:link`.

---

## 2. Daftar Tugas & Bug yang Harus Diperbaiki

### A. Struktur Data, `count()` & `sum()`
- Pada halaman **Data Buku**, perbaiki ringkasan statistik data buku (total jumlah seluruh buku menggunakan `count()` dan total keseluruhan harga buku menggunakan `sum()`).
- Pastikan perhitungan menghitung **seluruh data** di tabel buku, bukan hanya data pada halaman pagination yang sedang aktif atau salah fungsi agregasi.

### B. Sorting Data Buku (`ASC` & `DESC`)
- Perbaiki fitur pengurutan (`ASC` dan `DESC`) pada tabel **Data Buku** untuk kolom `ID`, `Judul Buku`, `Harga`, dan `Tgl. Terbit`.
- Pastikan arah sorting bisa di-toggle bolak-balik (`ASC` ↔ `DESC`), nama kolom sesuai dengan struktur tabel database, dan urutan sorting tetap bertahan saat berpindah halaman pagination.

### C. Routing, Alias Middleware, Lokasi Folder & Typo Nama Function
- **Routing & Alias**: Periksa pendaftaran middleware alias di `bootstrap/app.php` dan pemanggilannya di `routes/web.php` agar route khusus admin berjalan tanpa error alias tidak ditemukan.
- **Lokasi Folder & Nama File View**: Beberapa file view di `resources/views/book/` namanya berubah/diacak atau dipanggil dengan nama folder yang keliru di `BookController`. Cek posisi folder dan nama file yang benar lalu sinkronkan kembali.
- **Typo Nama Function & Route**: Periksa penamaan method di Controller, pemanggilannya di `routes/web.php`, serta pemanggilan `route(...)` di navbar agar tidak muncul error `Method does not exist` atau `Route not defined`.

### D. Autentikasi Login, Register (User & Admin), Verifikasi Email & Notifikasi Login
- **Register Akun User & Admin**: Form register menyediakan pilihan level (`user` / `admin`), namun akun yang mendaftar sebagai `admin` masih tersimpan sebagai `user`. Perbaiki proses penyimpanan role saat registrasi.
- **Hak Akses Admin**: Akun dengan level `admin` masih ditolak saat mengakses menu manajemen user. Perbaiki logika pengecekan level pada middleware admin.
- **Autentikasi / Verifikasi Email**: Atur fitur verifikasi email saat login/register (aktifkan dengan membuat/melengkapi view dan konfigurasi mail yang benar, **atau** nonaktifkan verifikasi email secara konsisten di model, config, dan route).
- **Notifikasi Login**: Perbaiki fitur notifikasi saat `user` dan `admin` berhasil login (flash message / mail / database notification) agar tidak error ketika proses login dijalankan.

### E. Fitur Upload & Tampil Gambar (Cover Buku)
- Perbaiki form tambah dan edit buku agar file gambar cover buku bisa terkirim dan tersimpan ke storage dengan benar.
- Perbaiki path pemanggilan gambar di tabel **Data Buku** agar cover buku yang sudah diupload dapat tampil.

### F. Layout Navbar, Tabel & Section
- **Navbar**: Perbaiki struktur navbar agar menu tampil rapi dan tombol toggle responsive berfungsi di layar kecil.
- **Tabel**: Samakan jumlah dan urutan kolom antara `<thead>` dan `<tbody>` pada tabel **Data Buku** agar tidak bergeser.
- **Section Pagination**: Rapikan posisi informasi jumlah data dan tombol pagination agar berada di dalam layout card dengan rapi.

---

## 3. Tugas Deployment
1. Pastikan seluruh pemanggilan CSS/JS tidak di-hardcode ke `http://localhost:8000`, gunakan helper `asset()` Laravel.
2. Sesuaikan konfigurasi `.env` untuk environment server (`APP_ENV`, `APP_DEBUG`, `APP_URL`, database, dan mailer).
3. Lakukan deploy dan uji ulang semua fitur di atas (Register User/Admin, Login + Notifikasi, CRUD Buku + Upload Cover, Search, Sorting `ASC`/`DESC`, Statistik `count`/`sum`, dan Manajemen User).
