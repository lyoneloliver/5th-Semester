# Week 13 - Hello Laravel

Aplikasi web sederhana untuk menampilkan pesan **Hello, World!** menggunakan Laravel 13.

**Stack:** PHP 8.3+, Laravel 13, Blade, dan Composer.

## Screenshot

![Halaman Hello World Laravel](docs/screenshots/hello-world.png)

Tangkapan layar desktop berukuran 1366 × 900 piksel.

## Alur aplikasi

Browser membuka `/` dan diarahkan ke `/hello`. Route memanggil `HelloController`, lalu controller mengirim data ke Blade view untuk ditampilkan.

```text
Browser → routes/web.php → HelloController@index → resources/views/hello.blade.php
```

Komponen utama:

- [Route](routes/web.php) mengarahkan `/` ke `/hello` dan mendaftarkan halaman Hello World.
- [HelloController](app/Http/Controllers/HelloController.php) mengirim nama ke view.
- [Blade view](resources/views/hello.blade.php) menampilkan halaman.

## Persyaratan

- PHP 8.3 atau lebih baru.
- Composer.

## Menjalankan aplikasi di Windows

Jalankan perintah dari folder `Week 13 - Hello Laravel`:

```powershell
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman utama akan mengarahkan ke `http://127.0.0.1:8000/hello`.

## Pengujian

```powershell
php artisan test
```
