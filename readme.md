# Sir Oscar II - Food Ordering System
Aplikasi web pemesanan makanan berbasis **PHP Native + MySQL + Bootstrap 5** yang dibuat untuk memenuhi **Ujian Praktik Pemrograman Web (Project Based)**.


## Deskripsi
**Sir Oscar II** adalah sistem informasi pemesanan makanan yang memudahkan pelanggan melihat menu, memesan, dan memantau status pesanan, serta membantu admin mengelola kategori, menu, dan transaksi.

## 👥 Pembagian Tugas
| Hari | Pelaksana | Fokus |
|------|-----------|-------|
| Hari 1 | Irsyad Ansyari Hakim | Back-End, Database, Auth, CRUD, Transaksi |
| Hari 2 | Daffa Arya Satyatma | Front-End, UI/UX, Bootstrap, Testing, Dokumentasi |

Sistem memiliki 2 peran pengguna:
- **Admin** Mengelola kategori, menu, pesanan, dan melihat statistik.
- **Pelanggan** Melihat katalog menu, mencari menu, memasukkan ke keranjang, checkout, dan melihat riwayat pesanan.


## Teknologi yang Digunakan
| Komponen | Teknologi |
|----------|-----------|
| Front-End | HTML, CSS, Bootstrap 5, JavaScript |
| Back-End | PHP Native (PDO) |
| Database | MySQL / MariaDB |
| Tools | VS Code, XAMPP, Browser, Git |


## Fitur Utama
-  **Autentikasi** — Login & Logout dengan `password_hash()` dan `password_verify()`.
-  **Keamanan** — Prepared Statements (PDO) & escape output (`htmlspecialchars`).
-  **Role-Based Access** — Pembatasan akses Admin vs Pelanggan.
-  **Dashboard Admin** — Statistik total menu, kategori, pesanan, dan pendapatan.
-  **CRUD Kategori** — Tambah, Edit, Hapus kategori menu.
-  **CRUD Menu** — Tambah, Hapus menu + upload gambar.
-  **Manajemen Pesanan** — Ubah status pesanan (`pending` → `diproses` → `selesai`).
-  **Pencarian Menu** — Search berdasarkan nama menu.
-  **Keranjang & Checkout** — Berbasis session, simpan transaksi ke database.
-  **Riwayat Pesanan** — Menampilkan detail pesanan & status.
-  **Responsif** — Tampilan menyesuaikan desktop, tablet, dan mobile.


## Struktur Folder
```
sir-oscar-2/
├── config/
│   └── koneksi.php
├── auth/
│   ├── login.php
│   └── logout.php
├── admin/
│   ├── dashboard.php
│   ├── kategori.php
│   ├── menu.php
│   └── pesanan.php
├── pelanggan/
│   ├── beranda.php
│   ├── checkout.php
│   └── riwayat.php
├── includes/
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   └── cek_login.php
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── img/
├── database/
│   └── sir_oscar_ii.sql
├── index.php
├── .gitignore
└── README.md
```


## Cara Instalasi

### 1. Clone / Download Project
```bash
git clone https://github.com/username/sir-oscar-2.git
```
Atau *copy* folder project ke:
```
C:\xampp\htdocs\sir-oscar-2
```

### 2. Jalankan XAMPP
- Buka **XAMPP Control Panel**
- Start **Apache** dan **MySQL**

### 3. Import Database
1. Buka `http://localhost/phpmyadmin`
2. Klik tab **Import**
3. Pilih file `database/sir_oscar_ii.sql`
4. Klik **Import** / **Go**

### 4. Konfigurasi Database
Sesuaikan kredensial di `config/koneksi.php` (default XAMPP: user `root`, password kosong).
```php
$host = 'localhost';
$db   = 'sir_oscar_ii';
$user = 'root';
$pass = '';
```

### 5. Akses Aplikasi
Buka browser:
```
http://localhost/sir-oscar-2/
```


## Akun Demo
| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@sir.com` | `admin123` |
| Pelanggan | `budi@sir.com` | `user123` |
| Pelanggan | `sari@sir.com` | `user123` |


## Skema Database
Database: `sir_oscar_ii` (5 tabel)

| Tabel | Fungsi |
|-------|--------|
| `users` | Data pengguna (admin & pelanggan) |
| `kategori` | Kategori menu |
| `menu` | Data menu makanan/minuman |
| `pesanan` | Header transaksi pesanan |
| `detail_pesanan` | Detail item per pesanan |


## 🧪 Cara Penggunaan Singkat
1. Login sebagai **Admin** → tambah kategori → tambah menu (upload gambar).
2. Logout → login sebagai **Pelanggan** → pilih menu → tambah ke keranjang → checkout.
3. Login kembali sebagai **Admin** → ubah status pesanan.
4. Login sebagai **Pelanggan** → cek riwayat pesanan.





