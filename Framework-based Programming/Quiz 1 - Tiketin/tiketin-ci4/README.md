# Quiz 1 - TIKETIN

**Nama:** Lyonel Oliver Dwiputra
**NRP:** 5025241145
**Kelas:** PBKK D

TIKETIN adalah aplikasi web untuk mencari acara, memesan tiket, dan mengelola transaksi. Pengelola dapat mengatur acara dan kategori tiket, memverifikasi pembayaran simulasi, serta memeriksa tiket saat check-in.

**Stack:** PHP 8.2+, CodeIgniter 4, MySQL/MariaDB, Bootstrap 5.

## Screenshot aplikasi 
### Customer

<table>
<tr>
<td><strong>Beranda</strong><br><img src="docs/screenshots/beranda.png" alt="Beranda TIKETIN" width="100%"></td>
<td><strong>Daftar acara</strong><br><img src="docs/screenshots/daftar-acara.png" alt="Daftar acara TIKETIN" width="100%"></td>
</tr>
<tr>
<td><strong>Detail acara</strong><br><img src="docs/screenshots/detail-acara.png" alt="Detail acara TIKETIN" width="100%"></td>
<td><strong>Login</strong><br><img src="docs/screenshots/login.png" alt="Halaman login TIKETIN" width="100%"></td>
</tr>
</table>

### Admin

<table>
<tr>
<td><strong>Dashboard</strong><br><img src="docs/screenshots/admin-dashboard.png" alt="Dashboard admin TIKETIN" width="100%"></td>
<td><strong>Kelola acara</strong><br><img src="docs/screenshots/admin-events.png" alt="Halaman kelola acara admin TIKETIN" width="100%"></td>
</tr>
<tr>
<td><strong>Booking dan pembayaran</strong><br><img src="docs/screenshots/admin-bookings.png" alt="Halaman booking dan pembayaran admin TIKETIN" width="100%"></td>
<td><strong>Validasi tiket</strong><br><img src="docs/screenshots/admin-check-in.png" alt="Halaman validasi tiket admin TIKETIN" width="100%"></td>
</tr>
</table>

## Status fitur

| Fitur | Status |
|---|---|
| Registrasi, login, logout, dan session | Tersedia |
| Role `admin`, `customer`, dan `officer` | Tersedia melalui filter route |
| Daftar acara publik, detail, dan pencarian nama/lokasi | Tersedia |
| Pengelolaan acara: tambah, ubah, hapus, draft/published | Tersedia untuk admin |
| Kategori acara | Pilihan kategori tersedia saat mengelola acara |
| Kategori tiket, harga, kuota, dan batas pembelian | Pembuatan kategori tersedia untuk admin |
| Pemesanan dan reservasi stok atomik | Tersedia; mencegah overselling |
| Booking kedaluwarsa | Stok dikembalikan saat booking kedaluwarsa diproses |
| Pembayaran | Simulasi manual; customer mengirim konfirmasi dan admin memverifikasi |
| E-ticket | Kode tiket unik dan token QR dibuat setelah pembayaran diverifikasi |
| Validasi/check-in | Input kode tiket; tiket yang sudah digunakan ditolak |
| Dashboard admin | Statistik acara, booking, dan pengguna |
| Organizer, manajemen pengguna, laporan, dan pengaturan | Belum diimplementasikan |

Role `organizer` sudah tersedia pada data role, tetapi dashboard dan route pengelolaan organizer belum dibuat. Organizer belum dapat menggunakan fitur aplikasi.

## Aplikasi dan akses

### Customer

- `/` — beranda dan acara mendatang.
- `/events` — daftar dan pencarian acara.
- `/events/{slug}` — detail acara, harga, dan stok tiket.
- `/customer/dashboard` — ringkasan akun.
- `/customer/bookings` — riwayat booking.
- `/customer/bookings/{id}` — ringkasan pembayaran dan e-ticket.

### Admin

- `/admin/dashboard` — ringkasan aplikasi.
- `/admin/events` — daftar acara.
- `/admin/events/create` — tambah acara dan pilih kategori acara.
- `/admin/events/{id}/edit` — ubah acara.
- `/admin/events/{id}/tickets` — tambah kategori tiket untuk acara.
- `/admin/bookings` — lihat booking dan verifikasi pembayaran yang sudah dikonfirmasi customer.
- `/admin/check-in` — validasi tiket menggunakan kode tiket.

### Ticket Officer

Petugas dengan role `officer` menggunakan `/officer/check-in` untuk memvalidasi kode tiket dan mencatat check-in.

## Database dan migration

Konfigurasi database dibaca dari `.env`. Template `env` menggunakan database `tiketin`; sesuaikan nama database, username, dan password dengan konfigurasi MySQL/MariaDB lokal.

Migration `2026-12-02-000001_CreateTiketinTables` membuat 13 tabel utama:

`roles`, `users`, `event_categories`, `events`, `ticket_categories`, `bookings`, `booking_items`, `payments`, `e_tickets`, `check_ins`, `payment_logs`, `activity_logs`, dan `event_officers`.

Lihat status migration dengan `php spark migrate:status`. Hindari menghapus atau me-reset database yang sudah berisi data.

## Menjalankan aplikasi di Windows

Jalankan perintah dari folder **`Quiz 1 - Tiketin\tiketin-ci4`**:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item env .env }
```

Edit `.env`, khususnya `database.default.database`, `database.default.username`, dan `database.default.password`. Buat database sekali jika belum tersedia:

```powershell
php spark db:create tiketin
```

Lalu jalankan migration, data demo, dan server:

```powershell
php spark migrate
php spark db:seed TiketinSeeder
php spark serve
```

Buka `http://localhost:8080`. Pastikan service MySQL/MariaDB berjalan dan PHP CLI memiliki ekstensi `intl`, `mbstring`, dan `mysqli` atau `pdo_mysql`.

## Akun demo

Seeder menyediakan:

- **Admin:** `admin@tiketin.test`
- **Password:** `password`

Ganti password demo sebelum deployment. Registrasi publik hanya membuat akun customer. Jangan menyimpan kredensial produksi dalam README atau file yang di-commit.

## Alur uji

1. Login sebagai admin dan buat acara.
2. Tambahkan kategori tiket beserta harga dan kuotanya.
3. Daftar sebagai customer, buka acara, lalu pesan tiket.
4. Pada detail booking, kirim konfirmasi pembayaran simulasi.
5. Login sebagai admin dan verifikasi pembayaran pada halaman Booking.
6. Login kembali sebagai customer untuk melihat e-ticket.
7. Login sebagai admin atau officer, masukkan kode tiket pada halaman Check-in. Tiket yang sama tidak dapat digunakan kembali.

## Route aplikasi

| Method | Route | Akses |
|---|---|---|
| GET | `/` | Umum |
| GET | `/events`, `/events/{slug}` | Umum |
| GET | `/register`, `/login` | Tamu |
| POST | `/auth/register`, `/auth/login` | Tamu |
| POST | `/logout` | Pengguna login |
| GET | `/customer/dashboard`, `/customer/bookings`, `/customer/bookings/{id}` | Customer |
| POST | `/customer/bookings` | Customer |
| POST | `/customer/bookings/{id}/pay` | Pemilik booking |
| GET | `/admin/dashboard`, `/admin/events`, `/admin/events/create` | Admin |
| GET | `/admin/events/{id}/edit`, `/admin/events/{id}/tickets` | Admin |
| POST | `/admin/events`, `/admin/events/{id}/update`, `/admin/events/{id}/delete` | Admin |
| POST | `/admin/events/{id}/tickets` | Admin |
| GET | `/admin/bookings`, `/admin/check-in` | Admin |
| POST | `/admin/bookings/{id}/verify`, `/admin/check-in` | Admin |
| GET/POST | `/officer/check-in` | Officer |

Form yang mengubah data dilindungi CSRF. Route manajemen dibatasi filter role.

## Pengujian

Jalankan dari folder `tiketin-ci4`:

```powershell
php spark routes
php spark migrate:status
Get-ChildItem app -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

