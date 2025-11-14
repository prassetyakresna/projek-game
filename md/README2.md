# 🎮 Game Edukatif - Provinsi Indonesia

Game edukatif interaktif untuk belajar tentang provinsi-provinsi di Indonesia dengan cara yang menyenangkan!

![Version](https://img.shields.io/badge/version-2.0-green)
![Status](https://img.shields.io/badge/status-active-success)
![License](https://img.shields.io/badge/license-MIT-blue)

---

## 📖 Tentang Game

Game Edukatif Provinsi Indonesia adalah aplikasi web interaktif yang dirancang untuk membantu siswa dan masyarakat umum belajar tentang provinsi-provinsi di Indonesia melalui berbagai mini-game yang menarik dan edukatif.

### 🎯 Tujuan Pembelajaran
- Mengenal nama-nama provinsi di Indonesia
- Menghafalkan ibukota setiap provinsi
- Memahami letak geografis provinsi
- Belajar sambil bermain dengan cara yang menyenangkan

---

## ✨ Fitur Utama

### 🎓 Menu Pembelajaran
1. **Kompetensi** - Tujuan dan kompetensi pembelajaran
2. **Materi** - Materi lengkap tentang provinsi Indonesia
3. **Peta** - Peta interaktif Indonesia
4. **Kuis** - Uji pemahaman dengan kuis
5. **Game** - 5 mini-game edukatif yang seru

### 🎮 Mini Games

#### 1. Memory Match 🧠
- Cocokkan provinsi dengan ibukotanya
- 3 level kesulitan (Mudah, Sedang, Sulit)
- Sistem combo untuk bonus skor
- Kesulitan: ★★☆☆☆

#### 2. Word Scramble 🔤
- Susun huruf acak menjadi nama provinsi
- Latih kemampuan spelling
- Kesulitan: ★★★☆☆

#### 3. Quick Quiz ⚡
- Jawab pertanyaan secepat mungkin
- Test pengetahuan dengan cepat
- Kesulitan: ★★★★☆

#### 4. Province Puzzle 🧩
- Teka-teki silang tentang provinsi
- Asah logika dan pengetahuan
- Kesulitan: ★★★★☆

#### 5. Speed Match 🚀
- Cocokkan provinsi dengan ciri khasnya
- Game paling menantang
- Kesulitan: ★★★★★

### 🏆 Sistem Achievement

Kumpulkan 5 achievement berbeda:
- 🏆 **Kemenangan Pertama** - Selesaikan game pertama kali
- ⚡ **Kilat** - Selesaikan game dalam < 60 detik
- 💯 **Skor Sempurna** - Dapatkan high score baru
- 🎯 **Pemain Setia** - Selesaikan 10 game
- 👑 **Master** - Selesaikan 50 game

### 📊 Statistik & Progress
- High score untuk setiap game dan level
- Total game dimainkan
- Total skor terkumpul
- Total waktu bermain
- Progress achievement

### 🎨 Visual & Audio
- Animasi smooth dan menarik
- Particle effects saat berhasil
- Sound effects untuk feedback
- Loading screen yang professional
- Responsive design untuk semua device

---

## 🚀 Cara Menggunakan

### Instalasi

1. **Clone atau Download Repository**
   ```bash
   git clone [repository-url]
   ```

2. **Letakkan di Web Server**
   - Untuk XAMPP: `C:\xampp\htdocs\projek_game`
   - Untuk WAMP: `C:\wamp\www\projek_game`
   - Atau gunakan web server lainnya

3. **Akses via Browser**
   ```
   http://localhost/projek_game
   ```

### Cara Bermain

1. **Mulai dari Menu Utama**
   - Pilih menu yang ingin Anda akses
   - Lihat statistik Anda di dashboard

2. **Pilih Game**
   - Klik tombol "Game" di menu utama
   - Pilih salah satu dari 5 mini-game

3. **Bermain Game**
   - Pilih level kesulitan (jika tersedia)
   - Ikuti instruksi di setiap game
   - Kumpulkan skor setinggi mungkin

4. **Lihat Achievement**
   - Klik tombol "Pencapaian" di menu utama
   - Lihat progress dan statistik Anda
   - Unlock semua achievement!

---

## 📁 Struktur Project

```
projek_game/
├── css/
│   ├── style.css              # Style halaman utama
│   ├── game.css               # Style halaman game
│   ├── game-system.css        # Style sistem game global
│   ├── kompetensi.css
│   ├── kuis.css
│   ├── materi.css
│   └── peta.css
├── js/
│   ├── game-system.js         # Sistem manajemen game global
│   ├── game.js
│   ├── kompetensi.js
│   ├── kuis.js
│   ├── materi.js
│   └── peta.js
├── games/
│   ├── memory-match/          # Game Memory Match
│   ├── word-scramble/         # Game Word Scramble
│   ├── quick-quiz/            # Game Quick Quiz
│   ├── province-puzzle/       # Game Province Puzzle
│   └── speed-match/           # Game Speed Match
├── images/                    # Gambar dan asset
├── md/                        # Dokumentasi
│   ├── README.md
│   ├── PENINGKATAN_GAME.md   # Dokumentasi peningkatan
│   ├── CHANGELOG.md
│   └── ...
├── index.html                 # Halaman utama
├── game.html                  # Halaman daftar game
├── achievement.html           # Halaman pencapaian
├── kompetensi.html
├── materi.html
├── peta.html
├── kuis.html
└── README.md                  # File ini
```

---

## 🛠️ Teknologi yang Digunakan

### Frontend
- **HTML5** - Struktur halaman
- **CSS3** - Styling dan animasi
- **JavaScript (Vanilla)** - Logika game dan interaksi

### Features
- **Local Storage** - Penyimpanan data lokal
- **Web Audio API** - Sound effects
- **CSS Animations** - Animasi smooth
- **Responsive Design** - Support semua device

### Fonts
- **Poppins** - Font utama
- **VT323** - Font retro untuk game UI

---

## 📱 Kompatibilitas

### Browser Support
- ✅ Chrome (Recommended)
- ✅ Firefox
- ✅ Safari
- ✅ Edge
- ✅ Opera

### Device Support
- 💻 Desktop (1920px+)
- 💻 Laptop (1366px - 1920px)
- 📱 Tablet (768px - 1366px)
- 📱 Mobile (320px - 768px)

### Requirements
- Browser modern dengan JavaScript enabled
- Local Storage support
- Web Audio API support (untuk sound)

---

## 🎯 Target Pengguna

- 👨‍🎓 Siswa SD, SMP, SMA
- 👨‍🏫 Guru dan pendidik
- 👨‍👩‍👧‍👦 Keluarga yang ingin belajar bersama
- 🎓 Siapa saja yang ingin belajar tentang Indonesia

---

## 📈 Roadmap & Future Updates

### Version 2.1 (Planned)
- [ ] Multiplayer mode
- [ ] Daily challenges
- [ ] More provinces data
- [ ] Sound toggle option
- [ ] Tutorial mode

### Version 2.2 (Planned)
- [ ] Leaderboard global
- [ ] Social media sharing
- [ ] More mini-games
- [ ] Power-ups system
- [ ] Theme customization

### Version 3.0 (Future)
- [ ] Progressive Web App (PWA)
- [ ] Offline mode
- [ ] Backend integration
- [ ] User accounts
- [ ] Cloud save

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📝 Changelog

Lihat file [CHANGELOG.md](md/CHANGELOG.md) untuk detail perubahan di setiap versi.

---

## 📄 Lisensi

Project ini menggunakan lisensi MIT. Lihat file `LICENSE` untuk detail.

---

## 👨‍💻 Developer

Dikembangkan dengan ❤️ untuk pendidikan Indonesia

---

## 📞 Kontak & Support

Jika ada pertanyaan, bug report, atau saran:
- 📧 Email: [your-email]
- 🐛 Issues: [GitHub Issues]
- 💬 Discussions: [GitHub Discussions]

---

## 🙏 Acknowledgments

- Data provinsi Indonesia dari berbagai sumber terpercaya
- Icon dan emoji dari sistem operasi
- Font dari Google Fonts
- Inspirasi dari berbagai game edukatif

---

## ⭐ Star History

Jika project ini bermanfaat, jangan lupa berikan ⭐ di GitHub!

---

**Selamat Bermain dan Belajar! 🎮🎓**

*"Belajar itu menyenangkan ketika dilakukan dengan cara yang tepat"*
