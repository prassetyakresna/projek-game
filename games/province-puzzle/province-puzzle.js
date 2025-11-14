// Database Soal dengan berbagai kategori
const allPuzzles = [
  { clue: "Provinsi paling barat Indonesia", ans: "ACEH", hint: "Dikenal dengan Serambi Mekah", difficulty: "easy" },
  { clue: "Pulau Dewata", ans: "BALI", hint: "Terkenal dengan pantai Kuta", difficulty: "easy" },
  { clue: "Ibukota Indonesia", ans: "JAKARTA", hint: "DKI...", difficulty: "easy" },
  { clue: "Provinsi dengan Danau Toba", ans: "SUMATERA UTARA", hint: "Ibukotanya Medan", difficulty: "easy" },
  { clue: "Provinsi dengan Candi Borobudur", ans: "JAWA TENGAH", hint: "Ibukotanya Semarang", difficulty: "easy" },
  { clue: "Provinsi paling timur Indonesia", ans: "PAPUA", hint: "Berbatasan dengan PNG", difficulty: "easy" },
  { clue: "Provinsi dengan Gunung Bromo", ans: "JAWA TIMUR", hint: "Ibukotanya Surabaya", difficulty: "easy" },
  { clue: "Provinsi dengan Taman Nasional Komodo", ans: "NUSA TENGGARA TIMUR", hint: "Ibukotanya Kupang", difficulty: "medium" },
  { clue: "Provinsi dengan Danau Maninjau", ans: "SUMATERA BARAT", hint: "Tanah Minang", difficulty: "medium" },
  { clue: "Provinsi dengan Tanjung Puting", ans: "KALIMANTAN TENGAH", hint: "Habitat orangutan", difficulty: "medium" },
  { clue: "Provinsi dengan Bunaken", ans: "SULAWESI UTARA", hint: "Ibukotanya Manado", difficulty: "medium" },
  { clue: "Provinsi dengan Keraton Kasepuhan", ans: "JAWA BARAT", hint: "Ibukotanya Bandung", difficulty: "medium" },
  { clue: "Provinsi dengan Danau Sentani", ans: "PAPUA", hint: "Dekat Jayapura", difficulty: "medium" },
  { clue: "Provinsi dengan Istana Maimun", ans: "SUMATERA UTARA", hint: "Warisan Kesultanan Deli", difficulty: "medium" },
  { clue: "Provinsi dengan Taman Nasional Way Kambas", ans: "LAMPUNG", hint: "Konservasi gajah", difficulty: "medium" },
  { clue: "Provinsi dengan Benteng Rotterdam", ans: "SULAWESI SELATAN", hint: "Ibukotanya Makassar", difficulty: "hard" },
  { clue: "Provinsi dengan Danau Poso", ans: "SULAWESI TENGAH", hint: "Ibukotanya Palu", difficulty: "hard" },
  { clue: "Provinsi dengan Taman Nasional Lorentz", ans: "PAPUA", hint: "Situs warisan dunia UNESCO", difficulty: "hard" },
  { clue: "Provinsi dengan Masjid Raya Baiturrahman", ans: "ACEH", hint: "Ibukotanya Banda Aceh", difficulty: "hard" },
  { clue: "Provinsi dengan Jembatan Ampera", ans: "SUMATERA SELATAN", hint: "Ibukotanya Palembang", difficulty: "hard" },
  { clue: "Provinsi dengan Taman Nasional Ujung Kulon", ans: "BANTEN", hint: "Habitat badak Jawa", difficulty: "hard" },
  { clue: "Provinsi dengan Danau Kelimutu", ans: "NUSA TENGGARA TIMUR", hint: "Danau tiga warna", difficulty: "hard" },
  { clue: "Provinsi dengan Istana Bogor", ans: "JAWA BARAT", hint: "Dulunya Kebun Raya", difficulty: "hard" },
  { clue: "Provinsi dengan Taman Nasional Tanjung Puting", ans: "KALIMANTAN TENGAH", hint: "Pusat rehabilitasi orangutan", difficulty: "hard" },
  { clue: "Provinsi dengan Pantai Losari", ans: "SULAWESI SELATAN", hint: "Kota Makassar", difficulty: "hard" }
];

let gameState = {
  difficulty: 'easy',
  currentPuzzles: [],
  hintsRemaining: 3,
  score: 0,
  startTime: null,
  timerInterval: null,
  answered: [],
  hintUsed: []
};

function startGame(difficulty) {
  gameState.difficulty = difficulty;
  gameState.hintsRemaining = difficulty === 'easy' ? 3 : difficulty === 'medium' ? 2 : 1;
  gameState.score = 0;
  gameState.answered = [];
  gameState.hintUsed = [];
  
  // Pilih soal berdasarkan difficulty
  let puzzleCount = difficulty === 'easy' ? 5 : difficulty === 'medium' ? 8 : 10;
  let filteredPuzzles = allPuzzles.filter(p => 
    difficulty === 'easy' ? p.difficulty === 'easy' :
    difficulty === 'medium' ? (p.difficulty === 'easy' || p.difficulty === 'medium') :
    true
  );
  
  // Acak dan ambil sejumlah puzzleCount
  gameState.currentPuzzles = shuffleArray(filteredPuzzles).slice(0, puzzleCount);
  
  // Tampilkan game container
  document.getElementById('menuContainer').style.display = 'none';
  document.getElementById('gameContainer').style.display = 'block';
  
  // Set level badge
  const badge = document.getElementById('levelBadge');
  badge.textContent = difficulty === 'easy' ? 'MUDAH' : difficulty === 'medium' ? 'SEDANG' : 'SULIT';
  badge.className = 'level-badge ' + difficulty;
  
  // Init game
  initGame();
  startTimer();
}

function initGame() {
  const list = document.getElementById('puzzleList');
  list.innerHTML = gameState.currentPuzzles.map((p, i) => `
    <div class="puzzle-item" id="puzzle${i}">
      <div class="puzzle-header">
        <span class="puzzle-number">${i + 1}</span>
        <div class="puzzle-clue">${p.clue}</div>
      </div>
      <input type="text" class="puzzle-input" id="input${i}" placeholder="Ketik jawaban di sini..." autocomplete="off">
      <div class="hint-text" id="hint${i}" style="display: none;">
        <span class="hint-icon">💡</span> ${p.hint}
      </div>
    </div>
  `).join('');
  
  // Update UI
  updateUI();
  
  // Add enter key listener
  document.querySelectorAll('.puzzle-input').forEach((input, i) => {
    input.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        checkSingleAnswer(i);
      }
    });
  });
}

function shuffleArray(array) {
  const arr = [...array];
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

function startTimer() {
  gameState.startTime = Date.now();
  gameState.timerInterval = setInterval(() => {
    const elapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
    const minutes = Math.floor(elapsed / 60).toString().padStart(2, '0');
    const seconds = (elapsed % 60).toString().padStart(2, '0');
    document.getElementById('timer').textContent = `${minutes}:${seconds}`;
  }, 1000);
}

function stopTimer() {
  if (gameState.timerInterval) {
    clearInterval(gameState.timerInterval);
  }
}

function useHint() {
  if (gameState.hintsRemaining <= 0) {
    showNotification('❌ Hint sudah habis!', 'error');
    return;
  }
  
  // Cari puzzle yang belum dijawab dan belum pakai hint
  let unansweredIndex = -1;
  for (let i = 0; i < gameState.currentPuzzles.length; i++) {
    if (!gameState.answered[i] && !gameState.hintUsed[i]) {
      unansweredIndex = i;
      break;
    }
  }
  
  if (unansweredIndex === -1) {
    showNotification('ℹ️ Semua hint sudah digunakan atau soal sudah dijawab!', 'info');
    return;
  }
  
  // Tampilkan hint
  const hintEl = document.getElementById(`hint${unansweredIndex}`);
  hintEl.style.display = 'flex';
  gameState.hintUsed[unansweredIndex] = true;
  gameState.hintsRemaining--;
  
  // Animasi puzzle item
  const puzzleItem = document.getElementById(`puzzle${unansweredIndex}`);
  puzzleItem.classList.add('hint-revealed');
  
  updateUI();
  showNotification('💡 Hint ditampilkan!', 'success');
}

function checkSingleAnswer(index) {
  if (gameState.answered[index]) return;
  
  const input = document.getElementById(`input${index}`);
  const puzzle = gameState.currentPuzzles[index];
  const userAnswer = input.value.trim().toUpperCase();
  
  if (!userAnswer) return;
  
  const puzzleItem = document.getElementById(`puzzle${index}`);
  
  if (userAnswer === puzzle.ans) {
    input.classList.add('correct');
    puzzleItem.classList.add('correct');
    gameState.answered[index] = true;
    
    // Hitung skor
    let points = 100;
    if (gameState.hintUsed[index]) points -= 30;
    gameState.score += points;
    
    showNotification('✅ Benar! +' + points + ' poin', 'success');
    
    // Check if all answered
    if (gameState.answered.filter(Boolean).length === gameState.currentPuzzles.length) {
      setTimeout(() => showResultModal(), 500);
    }
  } else {
    input.classList.add('wrong');
    setTimeout(() => input.classList.remove('wrong'), 500);
    showNotification('❌ Jawaban salah, coba lagi!', 'error');
  }
  
  updateUI();
}

function checkAnswers() {
  let newCorrect = 0;
  
  gameState.currentPuzzles.forEach((p, i) => {
    if (gameState.answered[i]) return; // Skip yang sudah benar
    
    const input = document.getElementById(`input${i}`);
    const userAnswer = input.value.trim().toUpperCase();
    const puzzleItem = document.getElementById(`puzzle${i}`);
    
    if (userAnswer === p.ans) {
      input.classList.add('correct');
      puzzleItem.classList.add('correct');
      gameState.answered[i] = true;
      
      let points = 100;
      if (gameState.hintUsed[i]) points -= 30;
      gameState.score += points;
      newCorrect++;
    } else if (userAnswer) {
      input.classList.add('wrong');
      puzzleItem.classList.add('wrong');
      setTimeout(() => {
        input.classList.remove('wrong');
        puzzleItem.classList.remove('wrong');
      }, 1000);
    }
  });
  
  updateUI();
  
  const correctCount = gameState.answered.filter(Boolean).length;
  
  if (correctCount === gameState.currentPuzzles.length) {
    setTimeout(() => showResultModal(), 500);
  } else if (newCorrect > 0) {
    showNotification(`✅ ${newCorrect} jawaban benar!`, 'success');
  } else {
    showNotification('❌ Tidak ada jawaban yang benar', 'error');
  }
}

function updateUI() {
  const correctCount = gameState.answered.filter(Boolean).length;
  const total = gameState.currentPuzzles.length;
  
  // Update progress
  document.getElementById('progressText').textContent = `${correctCount}/${total}`;
  const progressPercent = (correctCount / total) * 100;
  document.getElementById('progressBar').style.width = progressPercent + '%';
  
  // Update score
  document.getElementById('score').textContent = gameState.score;
  
  // Update hints
  document.getElementById('hints').textContent = gameState.hintsRemaining;
  const hintBtn = document.getElementById('hintBtn');
  if (gameState.hintsRemaining <= 0) {
    hintBtn.classList.add('disabled');
  } else {
    hintBtn.classList.remove('disabled');
  }
}

function showResultModal() {
  stopTimer();
  
  const modal = document.getElementById('resultModal');
  const correctCount = gameState.answered.filter(Boolean).length;
  const total = gameState.currentPuzzles.length;
  const accuracy = Math.round((correctCount / total) * 100);
  
  // Set icon dan title berdasarkan performa
  const modalIcon = document.getElementById('modalIcon');
  const modalTitle = document.getElementById('modalTitle');
  
  if (accuracy === 100) {
    modalIcon.textContent = '🏆';
    modalTitle.textContent = 'Sempurna!';
  } else if (accuracy >= 80) {
    modalIcon.textContent = '🎉';
    modalTitle.textContent = 'Hebat!';
  } else if (accuracy >= 60) {
    modalIcon.textContent = '😊';
    modalTitle.textContent = 'Bagus!';
  } else {
    modalIcon.textContent = '💪';
    modalTitle.textContent = 'Coba Lagi!';
  }
  
  // Set stats
  document.getElementById('finalScore').textContent = gameState.score;
  document.getElementById('finalTime').textContent = document.getElementById('timer').textContent;
  document.getElementById('accuracy').textContent = accuracy + '%';
  
  modal.style.display = 'flex';
  setTimeout(() => modal.classList.add('show'), 10);
}

function restartGame() {
  const modal = document.getElementById('resultModal');
  modal.classList.remove('show');
  setTimeout(() => {
    modal.style.display = 'none';
    startGame(gameState.difficulty);
  }, 300);
}

function backToMenu() {
  stopTimer();
  const modal = document.getElementById('resultModal');
  modal.classList.remove('show');
  modal.style.display = 'none';
  
  document.getElementById('gameContainer').style.display = 'none';
  document.getElementById('menuContainer').style.display = 'flex';
}

function showNotification(message, type) {
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.textContent = message;
  document.body.appendChild(notification);
  
  setTimeout(() => notification.classList.add('show'), 10);
  setTimeout(() => {
    notification.classList.remove('show');
    setTimeout(() => notification.remove(), 300);
  }, 2000);
}
