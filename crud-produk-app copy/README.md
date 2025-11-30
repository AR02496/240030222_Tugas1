## 1. Deskripsi Aplikasi
- Entitas utama: Produk (nama, kategori, harga, stok, gambar, status)
- Aplikasi memungkinkan pengelolaan data produk dengan validasi dasar dan upload file gambar.

## 2. Spesifikasi Teknis
- PHP: 8.4.13
- DBMS: MySQL
- Driver: PDO
- Struktur Folder:
  - `config/`: Konfigurasi database.
  - `models/`: Kelas model (Product).
  - `repositories/`: Kelas repository (ProductRepository) untuk akses data.
  - `public/`: File utama (index.php) dan tampilan HTML.
  - `uploads/`: Folder penyimpanan gambar.

## 3. Instruksi Menjalankan Aplikasi
1. Impor `schema.sql` ke MySQL (gunakan phpMyAdmin atau CMD: `mysql -u root -p < schema.sql`).
2. Konfigurasi koneksi di `config/database.php` (ubah $user dan $pass).
3. Jalankan server: `php -S localhost:8000 -t public` pada CMD.
4. Akses: http://localhost:8000/index.php

## 4. Contoh Skenario Uji
1. Tambah produk: Klik `Tambah produk`, isi form, upload gambar JPG/PNG (opsional), klik `Tambah` jika sudah lengkap (pastikan kolom kosong terisi semua untuk menghindari error).

2. Tampilkan daftar: Lihat tabel produk, daftar akan langsung tertampil.

3. Ubah produk: Klik Edit, update data.

4. Hapus produk: Klik Hapus, konfirmasi saat pop up muncul dari atas layar.