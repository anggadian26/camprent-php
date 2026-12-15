
# CampRent — Aplikasi Dashboard Peminjaman Alat Camping (PHP + Bootstrap 5)

Aplikasi web berbasis **PHP 8+ (PDO MySQL)** dan **Bootstrap 5.3** dengan struktur folder modular standar agar mudah dikembangkan dan ditambah fitur baru.

## Struktur Folder Standar

```text
camprent-php/
├── app/
│   ├── Controllers/        # Logika request & response per modul
│   ├── Core/               # Database, Auth, Router, Helpers
│   └── Models/             # Query & logika bisnis database (PDO)
├── config/
│   └── config.php          # Konfigurasi DB, timezone, & tarif denda default
├── database/
│   └── schema.sql          # Struktur tabel MySQL & data awal (seed)
├── public/                 # Document root (akses web masuk dari sini)
│   ├── assets/css/         # Custom stylesheet
│   ├── assets/js/          # Script interaktif dashboard
│   └── index.php           # Front Controller
└── views/                  # Template UI Bootstrap 5 per fitur
    ├── auth/
    ├── dashboard/
    ├── fines/
    ├── layouts/
    ├── maintenance/
    ├── products/
    └── transactions/
```

## Cara Menjalankan

1. **Import Database**:
   - Buka phpMyAdmin atau MySQL CLI, lalu import file `database/schema.sql`.
2. **Sesuaikan Konfigurasi**:
   - Edit `config/config.php` jika username/password MySQL Anda berbeda (`DB_USER`, `DB_PASS`).
3. **Jalankan Server**:
   - Menggunakan PHP built-in server:
     ```bash
     php -S localhost:8000 -t public
     ```
   - Atau letakkan folder `camprent-php` di `htdocs` (XAMPP) lalu buka `http://localhost/camprent-php/public/`.
4. **Login Default**:
   - Username: `admin` (atau `staff`)
   - Password: `password`

## Cara Menambah Fitur Baru

1. Buat **Model** baru di `app/Models/NamaFitur.php`.
2. Buat **Controller** baru di `app/Controllers/NamaFiturController.php`.
3. Buat folder **View** di `views/namafitur/`.
4. Daftarkan route baru di array `$routes` pada `app/Core/Router.php` dan tambahkan link menu di `views/layouts/sidebar.php`.
