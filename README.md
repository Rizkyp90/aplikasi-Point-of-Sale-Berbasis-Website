# Kasirin - Aplikasi Point of Sale (POS) Berbasis Web 🛒

Kasirin adalah aplikasi kasir (Point of Sale) modern yang dibangun menggunakan Laravel 12. Aplikasi ini dirancang untuk memberikan solusi manajemen toko yang lengkap, mulai dari transaksi penjualan, pengelolaan produk, hingga pelaporan bisnis yang informatif untuk toko skala kecil hingga menengah.


---

## ✨ Fitur Utama

Aplikasi ini memiliki dua peran utama dengan hak akses yang terpisah: **Admin** dan **Kasir**.

### 👑 Untuk Admin
* **Dashboard Analitik**:
    * Ringkasan penjualan dan jumlah transaksi hari ini.
    * Daftar 5 produk terlaris hari ini.
    * Grafik visual pendapatan selama 7 hari terakhir untuk memantau tren bisnis.
* **Manajemen Master Data**:
    * CRUD (Create, Read, Update, Delete) penuh untuk **Produk**.
    * CRUD penuh untuk **Kategori Produk**.
* **Laporan Penjualan**:
    * Melihat riwayat semua transaksi dengan ringkasan total pendapatan.
    * Fitur filter berdasarkan rentang tanggal untuk analisis periode tertentu.
* **Pengaturan Toko**:
    * Kustomisasi profil toko (nama, alamat, logo, telepon) yang akan tampil di struk.
    * Pengaturan tarif pajak (dalam persen).
    * Kustomisasi teks header dan footer pada struk belanja.

###  cashier Untuk Kasir
* **Manajemen Sesi Kasir**:
    * **Buka Kasir**: Wajib memasukkan modal awal sebelum dapat melakukan penjualan.
    * **Tutup Kasir**: Menampilkan rekapitulasi sesi (total penjualan tunai & non-tunai) dan membandingkannya dengan jumlah uang fisik yang dihitung manual.
    * **Riwayat Sesi**: Melihat daftar transaksi yang telah dilakukan *hanya* selama sesi yang sedang aktif.
* **Antarmuka POS Cepat & Interaktif**:
    * Pencarian produk secara real-time.
    * Manajemen keranjang belanja (tambah, ubah jumlah, hapus) tanpa me-reload halaman.
* **Alur Transaksi Profesional**:
    * Pemberian diskon nominal untuk total transaksi.
    * Pilihan metode pembayaran (Tunai, Kartu, QRIS).
    * Kalkulasi uang kembalian otomatis untuk pembayaran tunai.
    * **Tahan & Lanjutkan Transaksi**: Fitur untuk menahan transaksi yang sedang berjalan, melayani pelanggan lain, lalu melanjutkannya kembali.
* **Struk Modal**: Setelah transaksi berhasil, struk akan muncul sebagai *modal pop-up* di halaman yang sama, siap untuk dicetak tanpa meninggalkan halaman POS.

---

## 🛠️ Teknologi yang Digunakan

* **[Laravel](https://laravel.com/)**: Framework PHP utama yang digunakan.
* **[Tailwind CSS](https://tailwindcss.com/)**: Framework CSS untuk desain antarmuka yang modern.
* **[Alpine.js](https://alpinejs.dev/)**: Framework JavaScript minimalis untuk interaktivitas.
* **[MySQL](https://www.mysql.com/)**: Sistem manajemen database untuk menyimpan semua data.
* **[Chart.js](https://www.chartjs.org/)**: Library untuk membuat grafik dan chart yang interaktif.

---

## 🚀 Instalasi & Setup

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di lingkungan lokal Anda.

1.  **Prasyarat**
    * PHP >= 8.2
    * Composer
    * Node.js & NPM
    * Server lokal (misalnya XAMPP, Laragon) dengan database MySQL

2.  **Clone Repository**
    ```sh
    git clone [https://github.com/Rizkyp90/aplikasi-Point-of-Sale-Berbasis-Website.git](https://github.com/Rizkyp90/aplikasi-Point-of-Sale-Berbasis-Website.git)
    cd aplikasi-Point-of-Sale-Berbasis-Website
    ```

3.  **Instal Dependensi PHP**
    ```sh
    composer install
    ```

4.  **Instal Dependensi JavaScript**
    ```sh
    npm install
    ```

5.  **Buat file `.env`**
    Salin file `.env.example` menjadi `.env`.
    ```sh
    cp .env.example .env
    ```

6.  **Generate Application Key**
    ```sh
    php artisan key:generate
    ```

7.  **Setup Database**
    * Buka file `.env` dan sesuaikan konfigurasi database Anda.
    * Buat database baru di MySQL (misalnya `db_kasirin`).
    * Jalankan migrasi untuk membuat semua tabel.
    ```sh
    php artisan migrate
    ```

8.  **Buat Storage Link**
    ```sh
    php artisan storage:link
    ```

9.  **Membuat Akun Admin Pertama**
    * Jalankan aplikasi (lihat langkah di bawah) dan daftarkan akun baru.
    * Buka terminal dan jalankan Tinker:
    ```sh
    php artisan tinker
    ```
    * Ubah peran user menjadi `admin`:
    ```php
    // Ganti 'emailanda@contoh.com' dengan email yang Anda daftarkan
    $user = App\Models\User::where('email', 'emailanda@contoh.com')->first();
    $user->role = 'admin';
    $user->save();
    exit;
    ```

---

## ▶️ Menjalankan Aplikasi

Anda perlu menjalankan dua proses di **dua terminal terpisah**.

1.  **Jalankan Backend Server**
    ```sh
    php artisan serve
    ```

2.  **Jalankan Frontend Server**
    ```sh

    npm run dev
    ```

3.  **Buka Aplikasi**
    Buka browser Anda dan akses `http://localhost:8000`.
