# BestKom - Sistem Informasi Penjualan Komputer

BestKom adalah aplikasi sistem informasi penjualan produk komputer berbasis web yang dirancang khusus menggunakan **Laravel 11 / 13**, **PHP 8.3+**, **Bootstrap 5**, dan **MySQL**. Sistem ini mendukung operasi multi-role (Administrator dan Pelanggan) dengan antarmuka bertema gelap (*premium dark navy mode*) yang responsif.

---

## 🚀 Fitur Utama

### 1. Portal Pelanggan (User)
- **Registrasi & Login Kustom**: Sistem autentikasi mandiri (tanpa package eksternal) yang aman dengan pencegahan session fixation.
- **Katalog Belanja Interaktif**: Halaman penjelajahan produk komputer dengan pencarian dinamis, pagination, dan stok real-time.
- **Keranjang Belanja (Session-based Cart)**: Menambah, mengubah jumlah kuantitas, menghapus item belanja, serta akumulasi subtotal otomatis.
- **Checkout Transaksional (ACID)**: Proses pembelian yang menggunakan database transaction (`DB::transaction()`) dengan *row locking* untuk mencegah *race condition* stok. Transaksi otomatis dibatalkan jika stok tidak mencukupi.

### 2. Portal Administrator (Admin)
- **Dashboard Ringkasan Penjualan**: Informasi total produk, transaksi, dan total pendapatan serta pembagian status pesanan (*Pending*, *Proses*, *Lunas*).
- **Manajemen Katalog Produk (CRUD)**: Kelola produk lengkap dengan stok, spesifikasi, pencarian, dan unggah gambar produk.
- **Pengelolaan Status Pembayaran**: Verifikasi pembayaran dengan penegakan alur status pembayaran yang ketat (`Pending` -> `Proses` -> `Lunas`). Status transaksi yang sudah `Lunas` otomatis terkunci dan tidak dapat diubah kembali demi integritas keuangan.
- **Laporan Keuangan Penjualan**: Ringkasan transaksi lunas berdasarkan filter tanggal dengan formula pencegahan hitung ganda (*double-counting*) pendapatan.
- **Cetak Laporan (PDF)**: Cetak laporan keuangan bersih siap cetak langsung dari browser.

---

## 🛠️ Desain Premium & Aksesibilitas
- **Skema Warna Navy Gelap**: Menghilangkan seluruh teks hitam tidak terbaca di atas latar belakang biru tua demi aksesibilitas tinggi (WCAG compliant).
- **Native Dark Widgets**: Penggunaan atribut `color-scheme: dark` memaksa kalender browser (date picker) dan scrollbar dirender secara gelap.
- **SweetAlert2**: Notifikasi popup modern yang menyatu dengan tema gelap.
- **Webkit Autofill Hack**: Mencegah browser mengubah warna input kolom menjadi kuning terang saat menggunakan fitur pengisian otomatis.

---

## ⚙️ Petunjuk Instalasi & Jalankan Lokal

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/HAFIZH080116/BestKom.git
   cd BestKom
   ```

2. **Instal Dependensi Composer**:
   ```bash
   composer install
   ```

3. **Konfigurasi Lingkungan (`.env`)**:
   Salin berkas `.env.example` ke `.env` lalu sesuaikan kredensial database MySQL Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bestkom
   DB_USERNAME=username_anda
   DB_PASSWORD=password_anda
   
   SESSION_DRIVER=file
   ```

4. **Inisialisasi Database**:
   Impor skema SQL awal ke database MySQL Anda (`database/schema.sql`) atau jalankan seeder untuk mengisi data awal:
   ```bash
   php artisan db:seed
   ```

5. **Hubungkan Link Storage**:
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## 🔑 Kredensial Uji Coba Default

Sistem ini telah dilengkapi dengan seeder untuk akun pengujian berikut:

| Role | Username | Password | Deskripsi |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Hak akses penuh panel admin |
| **Pelanggan** | `user` | `user123` | Hak akses belanja dan riwayat |

---

## 🧪 Unit & Feature Testing
Aplikasi ini memiliki cakupan tes otomatis yang menyeluruh (19 tes, 56 assertions) untuk memastikan seluruh fitur berjalan stabil:
```bash
vendor/bin/phpunit
```
*(Seluruh pengujian menggunakan `DatabaseTransactions` sehingga aman dijalankan kapan saja tanpa merusak data asli).*
