<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<h1 align="center">DigiDex</h1>

<p align="center"><b>Your Digimon Card Information Hub</b><br>Website informasi harga, deskripsi, dan ketersediaan kartu Trading Card Game (TCG).</p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Tentang DigiDex

DigiDex (TCG Market Finder) membantu pemain dan kolektor kartu menemukan informasi kartu secara terpusat: nama, deskripsi, harga pasar, dan toko yang menyediakannya. Pengguna diarahkan ke toko eksternal untuk membeli.

> DigiDex **bukan marketplace**. Sistem tidak menangani transaksi, pembayaran, maupun pengiriman. Harga dan stok dapat berbeda dari kondisi aktual di situs toko.

### Fitur

**Pengguna umum**
- Pencarian kartu berdasarkan nama
- Halaman beranda: Most Viewed, Top Stores, dan Card Listed
- Detail kartu dengan harga Yen dan Rupiah, serta daftar toko lengkap dengan rating dan tombol **Visit**
- Pencarian toko pada halaman detail kartu
- Halaman About Us dan sidebar menu
- Sign Up, Login (email atau username), Forgot Password, dan reset password

**Admin**
- Login admin dan panel khusus admin
- Kelola kartu (tambah, ubah, hapus, upload gambar), dipisah per game (Digimon / Pokemon)
- Kelola toko (tambah, ubah, hapus, upload logo), dipisah per negara (Japan / Indonesia)

### Teknologi

| Bagian | Teknologi |
|---|---|
| Framework | Laravel (Blade) |
| Autentikasi | Laravel Breeze |
| CSS | Tailwind CSS |
| Build tool | Vite + npm |
| Database | MySQL (phpMyAdmin) |

## Cara Pasang (untuk yang baru clone)

### 1. Prasyarat

Pastikan sudah terpasang:

- **PHP 8.2 atau lebih baru** (dengan ekstensi `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`)
- **Composer**
- **Node.js 18+** dan **npm**
- **MySQL** dan **phpMyAdmin** (paling mudah lewat XAMPP atau Laragon)
- **Git**

### 2. Clone dan pasang dependensi

```bash
git clone <url-repository-ini> digidex
cd digidex

composer install
npm install
```

### 3. Siapkan file `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Di Windows CMD, pakai `copy .env.example .env`.

Buka `.env`, lalu atur koneksi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=digidex
DB_USERNAME=root
DB_PASSWORD=
```

Setiap baris harus berformat `NAMA=nilai`, tanpa spasi di sekitar `=`. Jangan menempelkan perintah terminal ke dalam `.env`.

### 4. Buat database

Nyalakan MySQL (XAMPP/Laragon), buka phpMyAdmin, lalu buat database kosong bernama **`digidex`**.

### 5. Migrasi dan isi data contoh

```bash
php artisan migrate --seed
```

Perintah ini membuat semua tabel dan mengisi data contoh (akun admin, game, toko, dan kartu).

### 6. Hubungkan folder upload gambar

```bash
php artisan storage:link
```

Tanpa langkah ini, gambar yang diupload lewat panel admin akan tampil **Not Found**.

### 7. Jalankan aplikasi

Buka **dua terminal**:

```bash
# Terminal 1: build aset (Tailwind + Vite)
npm run dev

# Terminal 2: server Laravel
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

Untuk build produksi, jalankan `npm run build` sebagai pengganti `npm run dev`.

## Akun Admin

Akun admin dibuat oleh seeder:

| Field | Nilai |
|---|---|
| Email | `admin@digidex.test` |
| Username | `admin` |
| Password | `password` |

Login di `/login`. Admin otomatis diarahkan ke `/admin/cards`. **Ganti password ini sebelum aplikasi dipakai di server sungguhan.**

Form Sign Up hanya membuat akun user biasa. Untuk menjadikan akun lain sebagai admin:

```bash
php artisan tinker
```

```php
App\Models\User::where('email', 'emailkamu@gmail.com')->update(['role' => 'admin']);
```

## Lupa Password di Lokal

Pengiriman email belum dikonfigurasi. Untuk mencoba alur reset password, ubah `.env`:

```env
MAIL_MAILER=log
```

```bash
php artisan config:clear
```

Setelah mengisi email di halaman Forgot Password dan klik **NEXT**, tautan reset akan tertulis di `storage/logs/laravel.log`. Cari baris yang berisi `/reset-password/`, lalu buka URL tersebut di browser.

## Struktur Singkat

```
app/Http/Controllers/        HomeController, CardController, StoreController
app/Http/Controllers/Admin/  CardController, StoreController (CRUD admin)
app/Http/Middleware/         AdminOnly (membatasi akses /admin)
app/Models/                  User, Game, Category, Card, Store
database/migrations/         Skema tabel
database/seeders/            Data contoh + akun admin
resources/views/             Halaman Blade (home, cards, about, auth, admin)
resources/views/components/  Komponen UI (layout, card-item, store-tile, dll.)
routes/web.php               Daftar route
```

### Peta Halaman

| Halaman | URL |
|---|---|
| Beranda | `/` |
| Hasil pencarian kartu | `/cards?q=...` |
| Detail kartu + Store List | `/cards/{id}` |
| Daftar toko | `/stores` |
| About Us | `/about` |
| Login / Sign Up / Forgot Password | `/login`, `/register`, `/forgot-password` |
| Admin: Cards | `/admin/cards` |
| Admin: Stores | `/admin/stores` |

## Pemecahan Masalah

| Masalah | Solusi |
|---|---|
| `Failed to parse dotenv file` | Ada baris di `.env` yang bukan `KEY=VALUE`. Hapus baris tersebut, atau salin ulang dari `.env.example`. |
| `Duplicate entry 'admin@digidex.test'` | Seeder dijalankan dua kali. Jalankan `php artisan migrate:fresh --seed` (menghapus seluruh data). |
| `Class "App\Models\..." not found` | Jalankan `composer dump-autoload`, lalu pastikan folder `app/Models` lengkap. |
| Gambar upload Not Found | Jalankan `php artisan storage:link`. Di Windows, buka terminal sebagai Administrator jika gagal. Jika link sudah ada tapi rusak, hapus folder `public/storage` lalu ulangi. |
| Tampilan tanpa style | `npm run dev` belum jalan, atau jalankan `npm run build`. |
| Kartu Top Stores tidak membuka toko | Pastikan URL toko di admin diawali `https://`. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |

`migrate:fresh` menghapus semua tabel beserta isinya, jadi jangan dipakai pada data yang sudah penting.

## Tim Pengembang

Program Studi Sistem Informasi / Teknik Informatika, UPN "Veteran" Jawa Timur.

- Iqbal Zahy Adam (23081010168)
- Mikail Zamakhsyari (23081010115)
- Mochamad David Ainur Rochman (23081010239)
- Lukman Hakim (23081010094)

Dokumen kebutuhan lengkap ada pada SRS dan Project Charter proyek.

---

## Tentang Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).