# 🚀 Quick Guide - Dashboard Admin

## Langkah Cepat Setup Dashboard

### 1️⃣ Setup Database (5 menit)

```bash
# Buka phpMyAdmin atau MySQL CLI
# Import file SQL
```

**Via phpMyAdmin:**
1. Buka `http://localhost/phpmyadmin`
2. Pilih database `projek_game`
3. Klik tab "Import"
4. Pilih file `database/dashboard_tables.sql`
5. Klik "Go"

**Via MySQL CLI:**
```bash
mysql -u root -p projek_game < database/dashboard_tables.sql
```

### 2️⃣ Akses Dashboard

```
http://localhost/projek_game/admin/
```

**Login Credentials:**
- Username: `admin`
- Password: (sesuai setup Anda)

### 3️⃣ Fitur Dashboard

#### 📊 Statistik Cards (Atas)
- **6 Cards** menampilkan ringkasan data penting
- Update real-time dari database
- Hover untuk efek animasi

#### 📈 Charts (8 Visualisasi)
1. **Line Chart** - Statistik Pengguna 7 hari
2. **Doughnut Chart** - Game Populer
3. **Bar Chart** - Aktivitas Harian 30 hari
4. **Area Chart** - Pertumbuhan Pengguna
5. **Polar Area** - Achievement Terpopuler
6. **Radar Chart** - Waktu Bermain Rata-rata
7. **Horizontal Bar** - Provinsi Paling Dipelajari
8. **Pie Chart** - Rating & Feedback
9. **Multi-Bar Chart** - Performa Game (Full Width)

#### ⚡ Quick Actions
6 tombol aksi cepat untuk:
- Tambah User
- Tambah Game
- Tambah Provinsi
- Tambah Soal
- Buat Pengumuman
- Backup Database

#### 🏆 Leaderboard
- Top 10 Pengguna
- Badge Gold/Silver/Bronze untuk rank 1-3
- Menampilkan Level, EXP, dan Coins

#### 📋 Recent Activity
- 10 aktivitas terbaru
- Icon dinamis per tipe aktivitas
- Timestamp "time ago"

#### ⚠️ Laporan Pending
- 5 laporan terbaru yang belum ditangani
- Badge untuk tipe, priority, dan status

### 4️⃣ Fitur Tambahan

#### 🕐 Real-time Clock
- Jam digital di pojok kanan atas
- Menampilkan tanggal lengkap
- Update setiap detik

#### 🔄 Auto-refresh
- Dashboard auto-refresh setiap 5 menit
- Memastikan data selalu terbaru

#### 🎨 Animasi & Efek
- Fade-in animation saat load
- Hover effects pada cards
- Smooth transitions
- Glow effects
- Loading spinner untuk charts

### 5️⃣ Responsive Design

#### Desktop (> 1024px)
- Layout 3 kolom untuk stats
- 2 kolom untuk charts
- Sidebar tetap terlihat

#### Tablet (768px - 1024px)
- Layout 2 kolom
- Sidebar collapsible

#### Mobile (< 768px)
- Layout 1 kolom
- Sidebar hidden (toggle button)
- Touch-friendly buttons

## 🎯 Tips Penggunaan

### Memaksimalkan Dashboard

1. **Monitoring Real-time**
   - Pantau statistik cards untuk overview cepat
   - Perhatikan badge "hari ini" untuk aktivitas terkini

2. **Analisis Trend**
   - Gunakan line chart untuk melihat trend pengguna
   - Bar chart menunjukkan pola aktivitas harian

3. **Identifikasi Populer**
   - Doughnut chart menunjukkan game favorit
   - Province chart menunjukkan materi populer

4. **Performance Monitoring**
   - Radar chart untuk waktu bermain
   - Multi-bar chart untuk skor game

5. **User Engagement**
   - Pie chart untuk kepuasan pengguna (rating)
   - Polar area untuk achievement populer

### Keyboard Shortcuts

- `Ctrl + R` - Refresh dashboard
- `F5` - Reload page
- `Ctrl + F` - Search dalam page

### Best Practices

✅ **DO:**
- Cek dashboard setiap hari
- Perhatikan laporan pending
- Monitor pertumbuhan pengguna
- Analisis feedback rating
- Backup database rutin

❌ **DON'T:**
- Jangan abaikan laporan critical
- Jangan biarkan feedback tidak direview
- Jangan lupa backup data

## 🔧 Troubleshooting Cepat

### Chart tidak muncul?
```javascript
// Cek di Console Browser (F12)
// Pastikan tidak ada error JavaScript
// Pastikan Chart.js ter-load
```

### Data kosong?
```sql
-- Jalankan sample data
INSERT INTO games ...
INSERT INTO system_stats ...
```

### Styling rusak?
```bash
# Clear browser cache
Ctrl + Shift + Delete

# Hard reload
Ctrl + Shift + R
```

### API error?
```php
// Cek file api/*.php
// Pastikan database connection OK
// Cek error_log PHP
```

## 📱 Mobile Access

Dashboard dapat diakses via mobile:
1. Pastikan device di network yang sama
2. Akses via IP: `http://192.168.x.x/projek_game/admin/`
3. Login dengan credentials yang sama

## 🎨 Customization

### Mengubah Warna Tema
Edit `admin/css/admin-style.css`:
```css
:root {
    --primary: #558b2f;    /* Ubah warna primary */
    --secondary: #689f38;  /* Ubah warna secondary */
    /* ... */
}
```

### Menambah Statistik Card
1. Edit `admin/index.php`
2. Tambah HTML card baru
3. Update query di `includes/config.php`

### Menambah Chart
1. Buat API endpoint di `admin/api/`
2. Tambah canvas di `admin/index.php`
3. Inisialisasi chart di `admin/js/admin-charts.js`

## 📊 Data Management

### Backup Data
```bash
# Via phpMyAdmin
Export > SQL > Go

# Via CLI
mysqldump -u root -p projek_game > backup.sql
```

### Restore Data
```bash
# Via phpMyAdmin
Import > Choose file > Go

# Via CLI
mysql -u root -p projek_game < backup.sql
```

## 🔐 Security Tips

1. **Ganti Password Default**
   - Jangan gunakan password lemah
   - Update password secara berkala

2. **Limit Access**
   - Hanya admin yang bisa akses
   - Gunakan IP whitelist jika perlu

3. **HTTPS**
   - Gunakan HTTPS di production
   - Jangan kirim password via HTTP

4. **Session Timeout**
   - Default: 2 jam
   - Edit di `includes/config.php`

## 📞 Need Help?

- 📖 Baca dokumentasi lengkap: `DASHBOARD_README.md`
- 🐛 Report bug: Buat issue di repository
- 💡 Feature request: Diskusi dengan team
- 📧 Contact: developer@example.com

## ✨ Fitur Mendatang

- [ ] Export data ke Excel/PDF
- [ ] Email notification untuk laporan
- [ ] Dark mode toggle
- [ ] Custom date range filter
- [ ] Real-time notifications
- [ ] Multi-language support
- [ ] Advanced analytics
- [ ] API documentation

---

**Happy Monitoring! 🎉**

Dashboard ini dibuat untuk memudahkan monitoring dan analisis data game edukasi provinsi Indonesia.
