# Inventaris Kantor

Admin panel untuk mencatat barang kantor, lokasi penempatan, dan kondisi terakhirnya. Dibuat dengan Laravel 13, MySQL, Blade, dan Tailwind CSS 4.

![Daftar aset kantor](docs/data-aset.png)

## Instalasi lokal

Siapkan PHP 8.4.1 atau lebih baru dengan ekstensi PDO MySQL, Composer 2, MySQL 8, serta Node.js 22.12+ dan npm. Pastikan MySQL sudah berjalan.

Setelah melakukan clone, buka terminal di direktori proyek dan jalankan perintah berikut.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong melalui klien MySQL.

```sql
CREATE DATABASE inventaris_kantor CHARACTER SET utf8mb4;
```

Sesuaikan bagian berikut di `.env`. Gunakan akun MySQL lokal yang punya akses untuk membuat tabel di database tersebut.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_kantor
DB_USERNAME=inventaris
DB_PASSWORD=
```

Jalankan migrasi, isi data contoh, lalu jalankan aplikasi.

```sh
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000). Untuk mengubah tampilan saat pengembangan, jalankan `npm run dev` di terminal kedua.

## Akun demo

| Email | Kata sandi |
| --- | --- |
| `admin@example.com` | `inventaris123` |

[DatabaseSeeder](database/seeders/DatabaseSeeder.php) membuat satu admin, enam lokasi dan 25 aset. Gunakan akun ini hanya untuk demo lokal. Aplikasi tidak memerlukan kredensial layanan pihak ketiga.

## Penggunaan

1. Masuk dengan akun demo. Cari aset berdasarkan nama atau kode, misalnya `INV-003`. Pilih lokasi untuk mempersempit hasil.
2. Klik **Tambah Aset**. Gunakan kode unik, pilih lokasi dan isi kondisi dengan **Baik**, **Rusak Ringan**, atau **Rusak Berat**.
3. Gunakan **Edit** untuk memindahkan barang atau memperbarui kondisinya. Catatan bersifat opsional.
4. Klik **Hapus** dan konfirmasi untuk menghapus aset secara permanen.

## Implementasi

- [AuthController](app/Http/Controllers/AuthController.php) memeriksa email dan kata sandi dengan `Auth::attempt()`. Setelah lima percobaan gagal dalam satu menit, login untuk kombinasi email dan alamat IP tersebut dibatasi sementara. Semua rute aset dilindungi middleware `auth`.
- Setiap [aset](app/Models/Asset.php) memiliki satu [lokasi](app/Models/Location.php) melalui `assets.location_id`. Satu lokasi bisa digunakan banyak aset. MySQL mencegah penghapusan lokasi yang masih dipakai.
- [AssetController](app/Http/Controllers/AssetController.php) memakai scope `filter()` pada model aset dan memuat lokasi dengan `with('location')` agar tidak menjalankan kueri lokasi per baris. Daftar menampilkan 10 aset per halaman dan mempertahankan filter saat berpindah halaman.
- Enum [AssetCondition](app/Enums/AssetCondition.php) mendefinisikan kondisi aset untuk validasi, model, form, warna label, dan data contoh.
- [AssetRequest](app/Http/Requests/AssetRequest.php) memisahkan validasi filter pencarian di `filterRules()` dan validasi data aset di `saveRules()`. Halaman tambah dan edit menggunakan [form Blade](resources/views/assets/_form.blade.php) dan aturan penyimpanan yang sama.
- [LoginRequest](app/Http/Requests/LoginRequest.php) memvalidasi email dan kata sandi sebelum proses autentikasi.
- [AssetService](app/Services/AssetService.php) menangani tambah, ubah, dan hapus aset serta melaporkan kegagalan kueri lewat `report()`. Jika operasi gagal, controller menampilkan pesan singkat dan mempertahankan isian form tambah atau edit.

## Pengujian

```sh
php artisan test
```

Tes mencakup autentikasi, akses tamu, CRUD, validasi, pencarian, filter dan pagination. Konfigurasi bawaan memakai SQLite di memori dan membutuhkan ekstensi PDO SQLite. Pastikan variabel database di terminal tidak menimpa konfigurasi `phpunit.xml` dengan database berisi data penting.
