# ShopEase Week 12

**Nama:** Lyonel Oliver Dwiputra
**NRP:** 5025241145
**Kelas:** PBKK D

ShopEase Week 12 melanjutkan project Week 11. Admin toko mengelola produk, kategori, dan kebijakan toko; pelanggan dapat mengelola alamat, checkout, mengirim bukti transfer, dan memantau pesanan; staf gudang menangani pesanan yang telah dibayar.

## Status fitur

| Fitur | Status |
|---|---|
| Registrasi, login, logout, dan Remember Me Week 11 | Tersedia |
| Pengaturan toko: ongkir, batas gratis ongkir, rekening, instruksi, kontak | Tersedia di panel Admin Toko |
| Buku alamat: tambah, ubah, hapus, alamat utama | Tersedia untuk pelanggan |
| Keranjang database dan snapshot harga | Tersedia; checkout meminta persetujuan bila harga berubah |
| Checkout alamat, ongkir, pembayaran manual, dan pengurangan stok | Tersedia |
| Pesanan pelanggan, unggah bukti pembayaran, pembatalan sebelum diproses | Tersedia |
| Verifikasi/penolakan pembayaran dan riwayat status | Tersedia untuk admin |
| Produk dan kategori admin | Tersedia; menonaktifkan kategori menyembunyikan produknya |
| Produk unggulan dan carousel beranda | Tersedia |
| Antrean gudang | Tersedia untuk role `operator` dan `admin`; hanya pesanan terbayar |
| Menu panel responsif | Menu panel dapat dibuka-tutup pada layar kecil |
| Bootstrap lokal | CSS dan JavaScript Bootstrap 5.3.3 disediakan dari `public/assets/bootstrap/`, tanpa ketergantungan CDN |
| Screenshot desktop halaman publik, customer, admin, dan gudang pada 1366 x 900 px | 21 halaman didokumentasikan |
| Verifikasi visual pada lebar 390 px | Belum dilakukan |

Fitur akun selain autentikasi Week 11, seperti profil dan perangkat, serta manajemen pengguna, laporan, dan riwayat masuk admin tidak termasuk implementasi di atas.

## Panel Admin Toko

Panel ini adalah **administrasi toko ShopEase**—bukan panel administrator framework. Admin dapat membuka:

- `/admin` — dashboard.
- `/admin/products` — tambah, ubah, aktif/nonaktifkan produk, dan tandai produk unggulan.
- `/admin/categories` — tambah, ubah, dan aktif/nonaktifkan kategori.
- `/admin/orders` — tinjau pembayaran, batalkan pesanan yang belum dikirim, dan lihat riwayatnya.
- `/admin/pengaturan` — atur ongkos kirim, batas gratis ongkir, rekening, instruksi pembayaran, dan kontak toko.

Staf gudang memakai `/gudang/orders`. Link menuju panel dan fitur akun tampil sesuai role setelah login.

## Database dan migration

Database aktif: **`db_shopease_week12`**. Konfigurasi koneksi dibaca dari `.env`; file tersebut tidak boleh diunggah atau menuliskan kredensial ke README.

Migration Week 12 bersifat tambahan:

- `2026-12-02-131100_CreateStoreSettings` — tabel `store_settings` dan record default `id = 1`.
- `2026-12-02-142000_AddFeaturedProducts` — flag produk unggulan.
- `2026-12-02-143000_CreateCommerceWorkflow` — `addresses`, `cart_items`, `orders`, `order_items`, `order_status_history`.
- `2026-12-02-144000_AddOrderPaymentDetails` — snapshot informasi pembayaran dan metadata tinjauan pembayaran.
- `2026-12-02-144100_FixCommerceForeignKeyActions` — aksi foreign key yang sesuai untuk data pesanan dan stok.

Jalankan `php spark migrate:status` untuk melihat status. Jangan menjalankan `migrate:refresh`, menghapus database, atau mengimpor ulang dump SQL ke database berisi data.

## Menjalankan aplikasi di Windows

Jalankan perintah dari folder **ShopEase Week 12**:

```powershell
composer install
php spark migrate:status
php spark migrate
php spark serve
```

Server pengembangan tersedia di `http://localhost:8080`. Pastikan MariaDB berjalan dan `.env` menunjuk ke database Week 12. Jika PHP CLI tidak menemukan ekstensi `intl`, periksa konfigurasi dengan `php --ini`, aktifkan `extension=intl` pada `php.ini` yang dimuat CLI, lalu buka ulang terminal. Koneksi database juga membutuhkan ekstensi PHP `mysqli`.

Registrasi tidak otomatis membuat akun admin. Gunakan akun dengan role `admin` yang telah disiapkan untuk mengakses panel. Role tersimpan pada tabel `users`; jangan menaruh password atau kredensial pada dokumentasi.

## Screenshot

Screenshot berikut diambil dari aplikasi lokal pada viewport desktop 1366 x 900 px. Bootstrap dilayani dari aset lokal agar tampilan tidak bergantung pada akses CDN. Halaman customer, admin, dan gudang memakai data demo sementara; akun/pesanan demo dibersihkan dan pengaturan toko dipulihkan setelah pengambilan screenshot.

### Halaman publik

![Beranda ShopEase](docs/screenshots/beranda.png)

![Katalog produk ShopEase](docs/screenshots/katalog.png)

![Detail produk ShopEase](docs/screenshots/detail-produk.png)

![Login ShopEase](docs/screenshots/login.png)

![Registrasi ShopEase](docs/screenshots/daftar.png)

### Halaman customer

![Beranda customer](docs/screenshots/customer-beranda.png)

![Buku alamat customer](docs/screenshots/customer-alamat.png)

![Form tambah alamat](docs/screenshots/customer-form-alamat.png)

![Keranjang customer](docs/screenshots/customer-keranjang.png)

![Checkout customer](docs/screenshots/customer-checkout.png)

![Riwayat pesanan customer](docs/screenshots/customer-pesanan.png)

![Detail pesanan customer dan riwayat status](docs/screenshots/customer-detail-pesanan.png)

### Panel admin toko

![Dashboard admin toko](docs/screenshots/admin-dashboard.png)

![Kelola produk](docs/screenshots/admin-produk.png)

![Form tambah produk](docs/screenshots/admin-form-produk.png)

![Kelola kategori](docs/screenshots/admin-kategori.png)

![Form tambah kategori](docs/screenshots/admin-form-kategori.png)

![Semua pesanan admin](docs/screenshots/admin-pesanan.png)

![Detail pesanan admin](docs/screenshots/admin-detail-pesanan.png)

![Pengaturan toko](docs/screenshots/admin-pengaturan.png)

### Halaman staf gudang

![Antrean gudang](docs/screenshots/gudang-antrean.png)

## Route aplikasi

| Method | Route | Akses |
|---|---|---|
| GET | `/` | Umum |
| GET | `/products`, `/products/{slug}` | Umum |
| GET | `/masuk`, `/daftar` | Tamu |
| POST | `/masuk`, `/daftar` | Tamu |
| POST | `/keluar` | Pengguna login |
| GET | `/cart`, `/checkout`, `/pesanan`, `/pesanan/{id}` | Pelanggan |
| POST | `/cart/add/{productId}`, `/cart/{id}/update`, `/cart/{id}/remove` | Pelanggan |
| POST | `/cart/accept-prices`, `/checkout` | Pelanggan |
| GET | `/akun/alamat`, `/akun/alamat/baru`, `/akun/alamat/{id}/edit` | Pelanggan |
| POST | `/akun/alamat`, `/akun/alamat/{id}`, `/akun/alamat/{id}/hapus`, `/akun/alamat/{id}/utama` | Pelanggan |
| POST | `/pesanan/{id}/pembayaran`, `/pesanan/{id}/batal` | Pelanggan pemilik pesanan |
| GET | `/gudang/orders` | `operator`, `admin` |
| POST | `/gudang/orders/{id}/status` | `operator`, `admin` |
| GET/POST | `/admin/pengaturan` | Admin |
| GET | `/admin/products`, `/admin/categories`, `/admin/orders` | Admin |
| POST | Route perubahan produk, kategori, pembayaran, dan pembatalan di `/admin` | Admin |

Semua form yang mengubah data menggunakan CSRF. Pengaturan toko divalidasi di server dan output yang ditampilkan di-escape. Bukti pembayaran disimpan di direktori `writable`, bukan sebagai file publik.

## Pengujian

Pemeriksaan sintaks PHP untuk aplikasi:

```powershell
Get-ChildItem app -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Periksa route dan jalankan tes PHPUnit:

```powershell
php spark routes
php -d extension=php_sqlite3.dll vendor\bin\phpunit --no-coverage
```

Test suite menggunakan SQLite in-memory agar tidak menulis ke database aktif. Lulusnya test suite tidak menggantikan pemeriksaan alur checkout, unggah file, verifikasi pembayaran, dan pengiriman di browser.
