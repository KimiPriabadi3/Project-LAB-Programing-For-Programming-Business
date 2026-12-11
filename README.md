# L&W – Toko Parfum Premium

L&W adalah platform ritel premium tempat pelanggan bisa menjelajahi, mencari, dan membeli koleksi parfum eksklusif dari berbagai merek ternama. Website ini dibangun dengan **PHP Murni (Pure PHP)** dan memakai **HTTP request (GET dan POST)** untuk semua operasi **Create, Read, Update, dan Delete (CRUD)**. Website dikelola oleh admin yang dapat mengatur produk, brand, dan transaksi.

> **Mata Kuliah:** Programming for Business (COSC6050003 | COSC6067052)
> **Kode Soal:** O272-COSC6050-LW03-00
> **Semester:** Ganjil 2026/2027

## Anggota Kelompok

| Nama | NIM |
|------|-----|
| Muhammad Altaf Baihaqi Priabadi | 2902721623 |
| Bryant Riefsha Athallah | 2902723471 |
| Irsyad Alfayyadh Wibowo | 2902693052 |
| Excel Rizky Nazaraya | 2902691173 |

**Kelas:** `LB80`

## Repository GITHUB
https://github.com/KimiPriabadi3/Project-LAB-Programing-For-Programming-Business

## Teknologi yang Digunakan

- **Bahasa:** PHP 
- **Database:** MySQl 
- **Server:** XAMPP 8.2.12 
- **Editor:** Visual Studio Code App
- **Frontend:** HTML, CSS, JavaScript


## Cara Menjalankan

1. Salin folder proyek ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu pilih file `database/lw_db.sql` dan klik **Import**. Database `lw_db` akan dibuat otomatis beserta datanya.
4. Buka `http://localhost/Project-LAB-Programing-For-Programming-Business/index.php` di browser.

> Catatan: mengimpor ulang `lw_db.sql` akan mengembalikan database ke data awal, sehingga akun yang didaftarkan lewat halaman Register sebelumnya akan terhapus.

## Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gmail.com | admin12345 |
| Member | member1@gmail.com | member12345 |

## Role Pengguna dan Fitur

### Guest (belum login)
- Home (banner full-width dengan scroll vertikal)
- Login (dengan opsi Remember Me)
- Register
- Katalog Produk (pencarian, filter brand, pengurutan, jumlah hasil)
- Detail Produk (tidak bisa menambah ke keranjang, otomatis diarahkan ke halaman Login)

### Member
- Home
- Katalog Produk
- Detail Produk (input jumlah dan tombol Add to Cart)
- Cart (pilih item, ubah jumlah, hapus item, total item terpilih)
- Checkout (alamat pengiriman, ringkasan pesanan, stok otomatis berkurang)
- Riwayat Transaksi

### Admin
- Dashboard (jumlah total produk, brand, dan transaksi)
- Manage Brand (tambah dan edit lewat popup, hapus hanya jika brand belum dipakai produk)
- Manage Product (daftar produk, tambah, edit, dan hapus hanya jika produk belum tercatat di transaksi)
- Add / Edit Product (validasi lengkap dan upload gambar .jpg atau .png)
- View Transactions (semua transaksi beserta user dan daftar itemnya)

## Fitur Tambahan (Hidden Creativities)

- Tema warna terinspirasi Stand Crazy Diamond (JoJo's Bizarre Adventure)
- Empat parfum anime original (Son Goku, Frieza, Emilia, Vivian) dengan gambar botol buatan sendiri
- Musik tema karakter di halaman detail produk anime, lengkap dengan tombol nyala/mati
- Link "About" ke wiki karakter pada produk anime
- Banner Home yang bergeser satu per satu dengan indikator titik dan bisa diklik menuju Catalog sesuai brand

Penjelasan lengkap dan daftar referensi file tambahan ada di dokumen dokumentasi proyek.