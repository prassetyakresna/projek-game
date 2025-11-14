# Dashboard Admin - Game Edukasi Provinsi Indonesia

## 📊 Fitur Dashboard

Dashboard admin telah ditingkatkan dengan berbagai statistik dan visualisasi data menggunakan **Chart.js CDN**.

### Statistik Cards (6 Cards)
1. **Total Pengguna** - Jumlah pengguna aktif + pengguna baru hari ini
2. **Total Game** - Jumlah game tersedia + game dimainkan hari ini
3. **Total Provinsi** - 38 Provinsi Indonesia
4. **Soal Kuis** - Total soal + laporan pending
5. **Achievement** - Total achievement tersedia
6. **Rating Rata-rata** - Rating dari feedback pengguna

### Visualisasi Chart (8 Charts)

#### 1. Statistik Pengguna (Line Chart)
- Menampilkan pengguna aktif dan pengguna baru dalam 7 hari terakhir
- Tipe: Line Chart dengan area fill
- Warna: Hijau gradient (tema nature)

#### 2. Game Populer (Doughnut Chart)
- Menampilkan popularitas game berdasarkan jumlah dimainkan
- Tipe: Doughnut Chart
- Warna: Multi-color palette

#### 3. Aktivitas Harian (Bar Chart)
- Menampilkan total aktivitas pengguna dalam 30 hari terakhir
- Tipe: Bar Chart
- Warna: Hijau primary

#### 4. Pertumbuhan Pengguna (Area Chart)
- Menampilkan pertumbuhan kumulatif pengguna per bulan
- Tipe: Line Chart dengan area fill
- Warna: Biru info

#### 5. Achievement Terpopuler (Polar Area Chart)
- Menampilkan achievement yang paling banyak di-unlock
- Tipe: Polar Area Chart
- Warna: Multi-color gradient

#### 6. Waktu Bermain Rata-rata (Radar Chart)
- Menampilkan rata-rata waktu bermain per game (dalam menit)
- Tipe: Radar Chart
- Warna: Orange warning

#### 7. Provinsi Paling Dipelajari (Horizontal Bar Chart)
- Menampilkan 10 provinsi yang paling banyak dipelajari
- Tipe: Horizontal Bar Chart
- Warna: Purple

#### 8. Rating & Feedback (Pie Chart)
- Menampilkan distribusi rating dari 1-5 bintang
- Tipe: Pie Chart
- Warna: Gradient dari merah ke hijau

#### 9. Performa Game (Multi-Bar Chart)
- Menampilkan skor rata-rata, maksimal, dan minimal per game
- Tipe: Grouped Bar Chart
- Warna: Hijau, Kuning, Merah
- Layout: Full width

### Fitur Tambahan

#### Recent Activity
- Menampilkan 10 aktivitas terbaru
- Icon dinamis berdasarkan tipe aktivitas
- Timestamp dengan format "time ago"

#### Quick Actions
6 tombol aksi cepat:
1. Tambah User
2. Tambah Game
3. Tambah Provinsi
4. Tambah Soal
5. Buat Pengumuman
6. Backup Database

#### Top 10 Pengguna
- Leaderboard dengan ranking
- Menampilkan level, EXP, dan coins
- Badge khusus untuk rank 1-3 (Gold, Silver, Bronze)

#### Laporan Pending
- Menampilkan 5 laporan terbaru yang belum ditangani
- Badge untuk tipe, priority, dan status

## 🎨 Desain & Styling

### Tema Warna
- **Primary**: `#558b2f` (Hijau Nature)
- **Secondary**: `#689f38` (Hijau Muda)
- **Success**: `#7cb342` (Hijau Terang)
- **Danger**: `#d32f2f` (Merah)
- **Warning**: `#f57c00` (Orange)
- **Info**: `#0288d1` (Biru)
- **Purple**: `#7b1fa2` (Ungu)

### Efek Visual
- Gradient backgrounds
- Glass-morphism effect
- Glow effects pada hover
- Smooth transitions
- Shadow effects
- Border glow

### Font
- **Primary**: Poppins (Google Fonts)
- **Secondary**: Inter (Google Fonts)

## 🔧 Teknologi

### Frontend
- **Chart.js 4.4.3** - Library visualisasi data
- **Font Awesome 6.4.0** - Icon library
- **Google Fonts** - Poppins & Inter
- **CSS3** - Custom styling dengan gradient & effects

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL/MariaDB** - Database
- **PDO** - Database connection

## 📁 Struktur File

```
admin/
├── api/
│   ├── get-user-stats.php          # API untuk statistik pengguna
│   ├── get-game-stats.php          # API untuk statistik game
│   ├── get-daily-activity.php      # API untuk aktivitas harian
│   ├── get-user-growth.php         # API untuk pertumbuhan pengguna
│   ├── get-achievement-stats.php   # API untuk statistik achievement
│   ├── get-playtime-stats.php      # API untuk waktu bermain
│   ├── get-province-stats.php      # API untuk statistik provinsi
│   ├── get-rating-stats.php        # API untuk rating feedback
│   └── get-game-performance.php    # API untuk performa game
├── css/
│   └── admin-style.css             # Styling dashboard
├── js/
│   └── admin-charts.js             # Chart.js initialization
├── includes/
│   ├── config.php                  # Database config & helper functions
│   ├── header.php                  # Header dengan CDN links
│   └── ...
└── index.php                       # Dashboard utama
```

## 🚀 Instalasi

### 1. Import Database
```sql
-- Jalankan file SQL untuk membuat tabel
source database/dashboard_tables.sql;
```

### 2. Konfigurasi Database
Edit file `admin/includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'projek_game');
```

### 3. Akses Dashboard
Buka browser dan akses:
```
http://localhost/projek_game/admin/
```

## 📊 API Endpoints

Semua API endpoint mengembalikan data dalam format JSON:

### GET /admin/api/get-user-stats.php
```json
{
  "labels": ["01 Jan", "02 Jan", ...],
  "activeUsers": [45, 52, ...],
  "newUsers": [8, 12, ...]
}
```

### GET /admin/api/get-game-stats.php
```json
{
  "labels": ["Quick Quiz", "Memory Match", ...],
  "values": [1250, 980, ...]
}
```

### GET /admin/api/get-daily-activity.php
```json
{
  "labels": ["01 Jan", "02 Jan", ...],
  "values": [120, 145, ...]
}
```

Dan seterusnya untuk endpoint lainnya...

## 🎯 Fitur Responsif

Dashboard fully responsive dengan breakpoints:
- **Desktop**: > 1024px (Full layout)
- **Tablet**: 768px - 1024px (2 columns)
- **Mobile**: < 768px (1 column)

## 🔐 Keamanan

- Session-based authentication
- PDO prepared statements
- XSS protection dengan htmlspecialchars()
- CSRF protection (recommended to add)

## 📈 Performance

- Lazy loading untuk charts
- Optimized database queries
- CDN untuk library eksternal
- Minified CSS & JS (production)

## 🐛 Troubleshooting

### Chart tidak muncul?
1. Pastikan Chart.js CDN ter-load
2. Cek console browser untuk error
3. Pastikan API endpoint mengembalikan data valid

### Data tidak muncul?
1. Cek koneksi database
2. Pastikan tabel sudah dibuat
3. Jalankan sample data SQL

### Styling tidak sesuai?
1. Clear browser cache
2. Pastikan admin-style.css ter-load
3. Cek path CSS di header.php

## 📝 Catatan

- Dashboard menggunakan data real-time dari database
- Chart akan otomatis update saat data berubah
- Semua warna dan styling dapat dikustomisasi di admin-style.css
- API endpoint dapat diperluas sesuai kebutuhan

## 🎨 Customization

### Mengubah Warna Chart
Edit file `admin/js/admin-charts.js`:
```javascript
const chartColors = {
    primary: '#558b2f',    // Ubah sesuai keinginan
    secondary: '#689f38',
    // ...
};
```

### Menambah Chart Baru
1. Buat API endpoint baru di `admin/api/`
2. Tambahkan canvas di `admin/index.php`
3. Inisialisasi chart di `admin/js/admin-charts.js`

## 📞 Support

Jika ada pertanyaan atau issue, silakan buat issue di repository atau hubungi developer.

---

**Version**: 2.0  
**Last Updated**: 2024  
**Developer**: Game Edukasi Provinsi Indonesia Team
