# 📁 Struktur File Project

## 🎯 Struktur Folder

```
projek_game/
├── css/                    # Folder CSS untuk setiap halaman
│   ├── style.css          # CSS untuk halaman utama (index.html)
│   ├── kompetensi.css     # CSS untuk halaman kompetensi
│   ├── materi.css         # CSS untuk halaman materi
│   ├── peta.css           # CSS untuk halaman peta
│   ├── kuis.css           # CSS untuk halaman kuis
│   └── game.css           # CSS untuk halaman menu game
│
├── js/                     # Folder JavaScript untuk halaman utama
│   ├── kompetensi.js      # JavaScript untuk halaman kompetensi
│   ├── materi.js          # JavaScript untuk halaman materi
│   ├── peta.js            # JavaScript untuk halaman peta
│   ├── kuis.js            # JavaScript untuk halaman kuis
│   └── game.js            # (tidak digunakan - game sudah dipisah)
│
├── games/                  # Folder untuk semua game (TERPISAH)
│   ├── memory-match/      # Game Memory Match
│   │   ├── memory-match.html
│   │   ├── memory-match.css
│   │   └── memory-match.js
│   │
│   ├── word-scramble/     # Game Word Scramble
│   │   ├── word-scramble.html
│   │   ├── word-scramble.css
│   │   └── word-scramble.js
│   │
│   ├── quick-quiz/        # Game Quick Quiz
│   │   ├── quick-quiz.html
│   │   └── quick-quiz.js
│   │
│   ├── province-puzzle/   # Game Province Puzzle
│   │   ├── province-puzzle.html
│   │   └── province-puzzle.js
│   │
│   └── speed-match/       # Game Speed Match
│       ├── speed-match.html
│       └── speed-match.js
│
├── index.html             # Halaman utama (menu)
├── kompetensi.html        # Halaman kompetensi
├── materi.html            # Halaman materi
├── peta.html              # Halaman peta interaktif
├── kuis.html              # Halaman kuis
└── game.html              # Halaman menu game (pilih game)
```

## 🎮 Daftar Game

### 1. 🧠 Memory Match (★★☆☆☆)
- **Lokasi**: `games/memory-match/`
- **Deskripsi**: Cocokkan provinsi dengan ibukotanya
- **File**: 3 file (HTML, CSS, JS)

### 2. 🔤 Word Scramble (★★★☆☆)
- **Lokasi**: `games/word-scramble/`
- **Deskripsi**: Susun huruf jadi nama provinsi
- **File**: 3 file (HTML, CSS, JS)

### 3. ⚡ Quick Quiz (★★★★☆)
- **Lokasi**: `games/quick-quiz/`
- **Deskripsi**: Jawab pertanyaan secepat mungkin
- **File**: 3 file (HTML, CSS, JS)

### 4. 🧩 Province Puzzle (★★★★☆)
- **Lokasi**: `games/province-puzzle/`
- **Deskripsi**: Teka-teki silang provinsi Indonesia
- **File**: 3 file (HTML, CSS, JS)

### 5. 🚀 Speed Match (★★★★★)
- **Lokasi**: `games/speed-match/`
- **Deskripsi**: Cocokkan provinsi dengan ciri khasnya
- **File**: 3 file (HTML, CSS, JS)

## 🎨 Tema Desain

Semua halaman menggunakan tema **Hijau Natural** yang konsisten:
- Background: Gradasi hijau gelap (#1a3a1a → #3d6a3d)
- Accent: Hijau terang (#c5e1a5, #aed581)
- Highlight: Emas (#ffd700)
- Font: Poppins & VT323

## 📝 Catatan Penting

1. **JavaScript Terpisah**: Setiap halaman dan game memiliki file JavaScript sendiri
2. **CSS Terpisah**: Setiap game memiliki CSS sendiri untuk kemudahan maintenance
3. **Struktur Bersih**: Setiap game dalam folder terpisah
4. **Responsive**: Semua halaman responsive untuk mobile dan desktop

## 🚀 Cara Menjalankan

1. Pastikan XAMPP sudah running
2. Akses: `http://localhost/projek_game/`
3. Pilih menu yang diinginkan
4. Untuk game, pilih menu "Game" lalu pilih game yang ingin dimainkan

## 🔧 Cara Menambah Game Baru

1. Buat folder baru di `games/nama-game/`
2. Buat file: `nama-game.html`, `nama-game.css`, `nama-game.js`
3. Tambahkan link di `game.html`
4. Gunakan template CSS yang sudah ada atau buat baru
