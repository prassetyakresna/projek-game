# Admin Dashboard - Game Edukasi Provinsi Indonesia

## 📋 Deskripsi
Dashboard admin modern dan responsif untuk mengelola platform Game Edukasi Provinsi Indonesia.

## 🎨 Fitur Desain
- **Modern & Clean**: Desain minimalis dengan warna yang konsisten
- **Responsive**: Tampil sempurna di desktop, tablet, dan mobile
- **Interactive Charts**: Visualisasi data dengan Chart.js
- **Modular Structure**: File terpisah untuk kemudahan maintenance

## 📁 Struktur Folder

```
admin/
├── api/                    # API endpoints untuk AJAX
│   ├── get-user-stats.php
│   └── get-game-stats.php
├── css/                    # Stylesheet
│   └── admin-style.css
├── js/                     # JavaScript files
│   ├── admin-main.js
│   └── admin-charts.js
├── includes/               # PHP includes
│   ├── config.php         # Database & configuration
│   ├── auth.php           # Authentication functions
│   ├── header.php         # Header template
│   ├── sidebar.php        # Sidebar navigation
│   └── footer.php         # Footer template
├── pages/                  # Admin pages (akan dibuat)
│   ├── users.php
│   ├── provinces.php
│   ├── games.php
│   ├── quiz.php
│   └── ... (dan lainnya)
├── index.php              # Dashboard utama
├── login.php              # Halaman login
└── logout.php             # Logout handler

```

## 🚀 Cara Menggunakan

### 1. Setup Database
Pastikan database `projek_game` sudah dibuat dengan menjalankan file SQL:
```bash
mysql -u root -p projek_game < database/projek_game.sql
```

### 2. Konfigurasi
Edit file `admin/includes/config.php` sesuai dengan setup database Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'projek_game');
```

### 3. Login
Akses: `http://localhost/projek_game/admin/login.php`

**Default Login:**
- Username: `admin`
- Password: `admin123`

**Role Lainnya:**
- Username: `moderator` / Password: `admin123`
- Username: `editor` / Password: `admin123`

## 🎯 Fitur Dashboard

### Statistics Cards
- Total Pengguna
- Total Game
- Total Provinsi
- Soal Kuis
- Achievement
- Rating Rata-rata

### Charts
- Statistik Pengguna (7 hari terakhir)
- Game Populer (Doughnut chart)

### Quick Actions
- Tambah User
- Tambah Game
- Tambah Provinsi
- Tambah Soal
- Buat Pengumuman
- Backup Database

### Tables
- Top 10 Pengguna
- Laporan Pending

## 🎨 Color Scheme

```css
Primary: #4F46E5 (Indigo)
Success: #10B981 (Green)
Warning: #F59E0B (Amber)
Danger: #EF4444 (Red)
Info: #3B82F6 (Blue)
Purple: #8B5CF6 (Purple)
```

## 📱 Responsive Breakpoints

- Desktop: > 1024px
- Tablet: 768px - 1024px
- Mobile: < 768px

## 🔐 Permission System

### Super Admin
- Full access ke semua modul
- Dapat mengelola admin lain
- Akses ke backup & settings

### Admin
- Akses ke sebagian besar modul
- Tidak bisa mengelola admin lain
- Tidak bisa delete user

### Moderator
- View & edit only
- Tidak bisa create/delete
- Fokus pada content moderation

## 🛠️ Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Charts**: Chart.js 4.4.0
- **Icons**: Font Awesome 6.4.0
- **Fonts**: Google Fonts (Inter)

## 📝 Next Steps

Untuk melengkapi dashboard, buat halaman-halaman berikut di folder `pages/`:
1. users.php - Manajemen pengguna
2. provinces.php - Manajemen provinsi
3. games.php - Manajemen game
4. quiz.php - Manajemen soal kuis
5. materials.php - Manajemen materi
6. achievements.php - Manajemen achievement
7. Dan lainnya sesuai menu sidebar

## 💡 Tips Development

1. **Gunakan PDO Prepared Statements** untuk keamanan
2. **Validasi input** di sisi server dan client
3. **Escape output** dengan htmlspecialchars()
4. **Gunakan CSRF tokens** untuk form
5. **Log semua aktivitas admin** ke activity_logs

## 🐛 Troubleshooting

### Error: Database connection failed
- Pastikan MySQL service berjalan
- Cek kredensial database di config.php

### Error: Session not working
- Pastikan session_start() dipanggil
- Cek permission folder session PHP

### Charts tidak muncul
- Cek console browser untuk error
- Pastikan Chart.js loaded
- Cek API endpoint mengembalikan data valid

## 📄 License
Projek ini dibuat untuk keperluan edukasi.
