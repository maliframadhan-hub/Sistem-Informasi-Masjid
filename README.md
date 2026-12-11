<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Kwitansi Digital via WhatsApp dan Email

Kwitansi dibuat ketika pengurus memverifikasi infaq. Aplikasi mengirim pesan WhatsApp
melalui Twilio dan menyertakan tautan kwitansi yang dapat dicetak atau disimpan sebagai PDF.
Nomor WhatsApp wajib diisi saat mencatat infaq. Tautan kwitansi bertanda tangan dan berlaku
selama satu tahun.

Lengkapi nilai berikut pada `.env` menggunakan kredensial akun Twilio Anda:

- `TWILIO_ACCOUNT_SID` dan `TWILIO_AUTH_TOKEN`
- `TWILIO_WHATSAPP_FROM` dalam format `whatsapp:+<nomor pengirim>`
- `TWILIO_WHATSAPP_CONTENT_SID` untuk template WhatsApp yang telah disetujui

Kwitansi juga dikirim ke alamat email jamaah pada data infaq. Untuk menggunakan Gmail,
aktifkan verifikasi 2 langkah pada akun pengirim lalu buat **App Password**. Simpan
konfigurasi SMTP berikut di `.env` (gunakan App Password, bukan password Gmail biasa):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_SCHEME=tls
MAIL_USERNAME=alamat-pengirim@gmail.com
MAIL_PASSWORD=password-aplikasi-gmail
MAIL_FROM_ADDRESS=alamat-pengirim@gmail.com
MAIL_FROM_NAME="Masjid Ar-Raudhah"
```

Setelah mengubah `.env`, jalankan `php artisan config:clear` dan `php artisan migrate`.
Email berisi ringkasan transaksi, lampiran PDF kwitansi, dan tautan aman untuk membuka
kwitansi. Email jamaah wajib diisi saat transaksi dibuat. Status pengiriman Gmail dan
WhatsApp tercatat terpisah; pengurus dapat mencoba kembali dari halaman detail infaq.

Template Twilio harus menggunakan enam variabel berurutan: nama jamaah, nomor kwitansi,
nominal, kategori, tanggal infaq, dan tautan kwitansi. Pastikan `APP_URL` di `.env`
menggunakan alamat HTTPS publik yang dapat dibuka jamaah, bukan `localhost`.
Jika pengiriman gagal, pengurus dapat mengirim ulang dari halaman detail infaq.

Contoh isi template: `Infaq Anda telah diverifikasi, {{1}}. Kwitansi {{2}} sebesar
{{3}} untuk kategori {{4}} pada {{5}} dapat dibuka di {{6}}.`

## API Infaq untuk Postman

Jalankan server lokal dengan `php artisan serve`, lalu import file
`postman/Masjid-Infaq-API.postman_collection.json` ke Postman. Pada Collection Variables,
isi `admin_email` dan `admin_password` dengan akun admin lokal; `base_url` sudah diarahkan
ke `http://127.0.0.1:8000`. Jalankan request **Login Admin** untuk menyimpan token, dan
jalankan **Daftar Kategori Infaq** sebelum **Tambah Infaq**. ID kategori dan ID infaq akan
disimpan otomatis untuk request berikutnya.

Untuk deploy, gunakan domain HTTPS dan jalankan
`php artisan migrate --force`. Agar tersedia kategori awal, jalankan
`php artisan db:seed --class=DonationCategorySeeder --force`. Token API berlaku selama 24 jam secara default; atur
`SANCTUM_EXPIRATION` dalam menit pada `.env` untuk mengubah masa berlakunya.

Semua request yang mengirim JSON perlu header `Accept: application/json`. Request POST
juga menggunakan `Content-Type: application/json`.

| Method | Endpoint | Akses |
| --- | --- | --- |
| POST | `/api/login` | Publik, dibatasi 5 request per menit |
| POST | `/api/logout` | Token Sanctum |
| GET | `/api/user` | Token Sanctum |
| GET | `/api/donation-categories` | Publik |
| POST | `/api/donations` | Publik, dibatasi 10 request per menit |
| GET | `/api/donations` | Token Sanctum akun admin |
| GET | `/api/donations/{id}` | Token Sanctum akun admin |

Untuk login, kirim `{"email":"admin@example.com","password":"password"}` ke
`POST /api/login`. Salin `access_token` dari respons, lalu di Postman pilih
**Authorization > Bearer Token** dan tempel token tersebut. Akun harus memiliki
`role` bernilai `admin` untuk membaca data donasi. Logout mencabut token yang sedang
digunakan.

Untuk melihat kategori, kirim GET `/api/donation-categories`, lalu gunakan salah satu
`id` yang dikembalikan pada body JSON berikut ke `POST /api/donations`:

```json
{
  "donation_category_id": 1,
  "donor_name": "Nama Donatur",
  "donor_email": "donatur@example.com",
  "donor_phone": "08123456789",
  "amount": 50000,
  "payment_method": "qris",
  "notes": "Infaq melalui Postman"
}
```

Nilai `payment_method` yang diterima: `cash`, `transfer`, `qris`, atau `other`.
Donasi baru berstatus `pending`; status tidak dapat ditentukan melalui endpoint publik.
Respons validasi menggunakan HTTP 422, kredensial salah menggunakan HTTP 401, dan akses
daftar/detail donasi oleh non-admin menggunakan HTTP 403. Pastikan kategori sudah ada
di tabel `donation_categories` sebelum mengirim donasi.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
"# Sistem-Informasi-Masjid" 
