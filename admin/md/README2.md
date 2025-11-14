# 🎮 Admin Dashboard - Game Edukasi Provinsi Indonesia

![Version](https://img.shields.io/badge/version-2.0-green)
![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![Chart.js](https://img.shields.io/badge/Chart.js-4.4.3-orange)
![License](https://img.shields.io/badge/license-MIT-blue)

Dashboard admin yang powerful dan modern untuk mengelola Game Edukasi Provinsi Indonesia dengan visualisasi data yang menarik menggunakan Chart.js.

## ✨ Highlights

- 🎨 **9 Jenis Chart** - Line, Bar, Doughnut, Pie, Radar, Polar Area, dan Multi-Bar
- 📊 **Real-time Statistics** - 6 kartu statistik dengan data live
- 🕐 **Real-time Clock** - Jam digital dengan tanggal lengkap
- 🎭 **Smooth Animations** - Loading, fade-in, hover effects
- 📱 **Fully Responsive** - Desktop, tablet, dan mobile
- 🎨 **Nature Theme** - Tema hijau yang konsisten dan menarik
- ⚡ **Auto-refresh** - Update otomatis setiap 5 menit
- 🔐 **Secure** - PDO prepared statements, XSS protection

## 🖼️ Preview

### Dashboard Overview
```
┌─────────────────────────────────────────────────────────┐
│  📊 Dashboard                          🕐 12:34:56      │
│  Selamat datang di Admin Panel                         │
├─────────────────────────────────────────────────────────┤
│  👥 Total      🎮 Total      🗺️ Total                   │
│  Pengguna      Game         Provinsi                    │
│  1,234         6            38                          │
├─────────────────────────────────────────────────────────┤
│  📈 User Stats          📊 Game Popular                 │
│  [Line Chart]           [Doughnut Chart]                │
├─────────────────────────────────────────────────────────┤
│  📊 Daily Activity      📈 User Growth                  │
│  [Bar Chart]            [Area Chart]                    │
├─────────────────────────────────────────────────────────┤
│  🏆 Achievements        ⏱️ Play Time                    │
│  [Polar Area]           [Radar Chart]                   │
├─────────────────────────────────────────────────────────┤
│  🗺️ Provinces          ⭐ Ratings                       │
│  [H-Bar Chart]          [Pie Chart]                     │
├─────────────────────────────────────────────────────────┤
│  📊 Game Performance (Full Width)                       │
│  [Multi-Bar Chart]                                      │
└─────────────────────────────────────────────────────────┘
```

## 🚀 Quick Start

### 1. Setup Database
```bash
# Import SQL file
mysql -u root -p projek_game < database/dashboard_tables.sql
```

### 2. Configure
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'projek_game');
```

### 3. Access
```
http://localhost/projek_game/admin/
```

### 4. Login
```
Username: admin
Password: [your_password]
```

## 📊 Features

### Statistics Cards (6)
1. **Total Pengguna** - Jumlah user + user baru hari ini
2. **Total Game** - Jumlah game + dimainkan hari ini
3. **Total Provinsi** - 38 provinsi Indonesia
4. **Soal Kuis** - Total soal + laporan pending
5. **Achievement** - Total achievement tersedia
6. **Rating** - Rating rata-rata + feedback baru

### Charts (9)
1. **User Statistics** - Line chart (7 hari)
2. **Game Popularity** - Doughnut chart
3. **Daily Activity** - Bar chart (30 hari)
4. **User Growth** - Area chart (12 bulan)
5. **Achievements** - Polar area chart
6. **Play Time** - Radar chart
7. **Provinces** - Horizontal bar chart
8. **Ratings** - Pie chart
9. **Game Performance** - Multi-bar chart

### Additional Features
- ⚡ Quick Actions (6 buttons)
- 📋 Recent Activity (10 items)
- 🏆 Top 10 Users Leaderboard
- ⚠️ Pending Reports
- 🕐 Real-time Clock
- 🔄 Auto-refresh

## 🎨 Design

### Color Palette
```css
Primary:   #558b2f  /* Hijau Nature */
Secondary: #689f38  /* Hijau Muda */
Success:   #7cb342  /* Hijau Terang */
Danger:    #d32f2f  /* Merah */
Warning:   #f57c00  /* Orange */
Info:      #0288d1  /* Biru */
Purple:    #7b1fa2  /* Ungu */
```

### Typography
- **Primary**: Poppins (Google Fonts)
- **Secondary**: Inter (Google Fonts)

### Effects
- Glass-morphism
- Gradient backgrounds
- Glow effects
- Smooth transitions
- Loading animations
- Hover effects

## 🔧 Technology Stack

### Frontend
- **Chart.js 4.4.3** - Data visualization
- **Font Awesome 6.4.0** - Icons
- **Google Fonts** - Typography
- **CSS3** - Styling & animations
- **Vanilla JavaScript** - Interactivity

### Backend
- **PHP 7.4+** - Server-side
- **MySQL/MariaDB** - Database
- **PDO** - Database connection

## 📁 Project Structure

```
admin/
├── api/                    # API endpoints
│   ├── get-user-stats.php
│   ├── get-game-stats.php
│   ├── get-daily-activity.php
│   ├── get-user-growth.php
│   ├── get-achievement-stats.php
│   ├── get-playtime-stats.php
│   ├── get-province-stats.php
│   ├── get-rating-stats.php
│   └── get-game-performance.php
├── css/
│   └── admin-style.css     # Main stylesheet
├── js/
│   ├── admin-main.js       # Main JavaScript
│   ├── admin-charts.js     # Chart initialization
│   └── chart-loader.js     # Loading animations
├── includes/
│   ├── config.php          # Configuration
│   ├── auth.php            # Authentication
│   ├── header.php          # Header template
│   ├── footer.php          # Footer template
│   └── sidebar.php         # Sidebar template
├── md/                     # Documentation
│   ├── DASHBOARD_README.md
│   ├── QUICK_GUIDE.md
│   ├── CHANGELOG_DASHBOARD.md
│   └── TESTING_GUIDE.md
├── index.php               # Dashboard main page
├── login.php               # Login page
└── README.md               # This file
```

## 📖 Documentation

### Available Guides
1. **[DASHBOARD_README.md](md/DASHBOARD_README.md)** - Comprehensive documentation
2. **[QUICK_GUIDE.md](md/QUICK_GUIDE.md)** - Quick start guide
3. **[CHANGELOG_DASHBOARD.md](md/CHANGELOG_DASHBOARD.md)** - Version history
4. **[TESTING_GUIDE.md](md/TESTING_GUIDE.md)** - Testing procedures

### API Documentation
All API endpoints return JSON:
```json
{
  "labels": ["Label 1", "Label 2"],
  "values": [100, 200]
}
```

## 🔐 Security

- ✅ Session-based authentication
- ✅ PDO prepared statements
- ✅ XSS protection (htmlspecialchars)
- ✅ CSRF protection (recommended)
- ✅ Input validation
- ✅ Error handling

## 📱 Responsive Design

### Breakpoints
- **Desktop**: > 1024px
- **Tablet**: 768px - 1024px
- **Mobile**: < 768px

### Features
- Collapsible sidebar
- Stacked layouts
- Touch-friendly buttons
- Optimized chart sizes

## ⚡ Performance

### Optimizations
- CDN for external libraries
- Lazy loading for charts
- Optimized database queries
- Minified assets (production)
- Auto-refresh (5 minutes)

### Metrics
- Load time: < 3 seconds
- Chart render: < 500ms
- Memory usage: Optimized

## 🐛 Troubleshooting

### Charts not showing?
1. Check Chart.js CDN loaded
2. Check API endpoints
3. Check browser console
4. Clear cache

### No data?
1. Check database connection
2. Run sample data SQL
3. Check table names

### Styling issues?
1. Clear browser cache
2. Hard reload (Ctrl+Shift+R)
3. Check CSS file path

## 🔄 Updates

### Version 2.0 (Current)
- ✅ 7 new charts added
- ✅ Real-time clock
- ✅ Loading animations
- ✅ Enhanced styling
- ✅ Better UX
- ✅ Comprehensive docs

### Version 1.0
- Basic dashboard
- 2 charts
- Simple styling

## 🎯 Roadmap

### Upcoming Features
- [ ] Export to Excel/PDF
- [ ] Email notifications
- [ ] Dark mode
- [ ] Custom date range
- [ ] Real-time WebSocket
- [ ] Multi-language
- [ ] Advanced filters
- [ ] Mobile app

## 🤝 Contributing

Contributions are welcome! Please:
1. Fork the repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create pull request

## 📄 License

This project is licensed under the MIT License.

## 👥 Team

**Game Edukasi Provinsi Indonesia Team**
- Developer: [Your Name]
- Designer: [Designer Name]
- Tester: [Tester Name]

## 📞 Support

### Need Help?
- 📖 Read documentation in `md/` folder
- 🐛 Report bugs via GitHub issues
- 💡 Feature requests welcome
- 📧 Email: developer@example.com

### Resources
- [Chart.js Documentation](https://www.chartjs.org/docs/)
- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)

## 🙏 Acknowledgments

- Chart.js team for amazing library
- Font Awesome for icons
- Google Fonts for typography
- Community for feedback

## 📊 Statistics

- **Lines of Code**: ~5,000+
- **Files**: 25+
- **Charts**: 9
- **API Endpoints**: 9
- **Documentation Pages**: 4

## 🎉 Thank You!

Thank you for using our Admin Dashboard. We hope it helps you manage your game education platform effectively!

---

**Made with ❤️ by Game Edukasi Provinsi Indonesia Team**

**Version 2.0** | **2024** | **MIT License**

---

## Quick Links

- [Dashboard](index.php)
- [Documentation](md/DASHBOARD_README.md)
- [Quick Guide](md/QUICK_GUIDE.md)
- [Testing Guide](md/TESTING_GUIDE.md)
- [Changelog](md/CHANGELOG_DASHBOARD.md)

---

**Happy Managing! 🚀**
