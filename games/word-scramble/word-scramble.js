const provinces = [
  { name: 'Aceh', region: 'Sumatera', difficulty: 1 },
  { name: 'Sumatera Utara', region: 'Sumatera', difficulty: 2 },
  { name: 'Sumatera Barat', region: 'Sumatera', difficulty: 2 },
  { name: 'Riau', region: 'Sumatera', difficulty: 1 },
  { name: 'Jambi', region: 'Sumatera', difficulty: 1 },
  { name: 'Sumatera Selatan', region: 'Sumatera', difficulty: 2 },
  { name: 'Bengkulu', region: 'Sumatera', difficulty: 2 },
  { name: 'Lampung', region: 'Sumatera', difficulty: 2 },
  { name: 'Banten', region: 'Jawa', difficulty: 1 },
  { name: 'Jawa Barat', region: 'Jawa', difficulty: 2 },
  { name: 'DKI Jakarta', region: 'Jawa', difficulty: 2 },
  { name: 'Jawa Tengah', region: 'Jawa', difficulty: 2 },
  { name: 'DI Yogyakarta', region: 'Jawa', difficulty: 2 },
  { name: 'Jawa Timur', region: 'Jawa', difficulty: 2 },
  { name: 'Bali', region: 'Bali', difficulty: 1 },
  { name: 'Nusa Tenggara Barat', region: 'Nusa Tenggara', difficulty: 3 },
  { name: 'Nusa Tenggara Timur', region: 'Nusa Tenggara', difficulty: 3 },
  { name: 'Kalimantan Barat', region: 'Kalimantan', difficulty: 2 },
  { name: 'Kalimantan Tengah', region: 'Kalimantan', difficulty: 2 },
  { name: 'Kalimantan Selatan', region: 'Kalimantan', difficulty: 2 },
  { name: 'Kalimantan Timur', region: 'Kalimantan', difficulty: 2 },
  { name: 'Kalimantan Utara', region: 'Kalimantan', difficulty: 2 },
  { name: 'Sulawesi Utara', region: 'Sulawesi', difficulty: 2 },
  { name: 'Sulawesi Tengah', region: 'Sulawesi', difficulty: 2 },
  { name: 'Sulawesi Selatan', region: 'Sulawesi', difficulty: 2 },
  { name: 'Sulawesi Tenggara', region: 'Sulawesi', difficulty: 2 },
  { name: 'Gorontalo', region: 'Sulawesi', difficulty: 2 },
  { name: 'Sulawesi Barat', region: 'Sulawesi', difficulty: 2 },
  { name: 'Maluku', region: 'Maluku', difficulty: 1 },
  { name: 'Maluku Utara', region: 'Maluku', difficulty: 2 },
  { name: 'Papua', region: 'Papua', difficulty: 1 },
  { name: 'Papua Barat', region: 'Papua', difficulty: 2 }
];

let gameState = {
  currentProvince: null,
  score: 0,
  level: 1,
  streak: 0,
  bestStreak: 0,
  hintsRemaining: 3,
  timeRemaining: 30,
  timerInterval: null,
  usedProvinces: [],
  difficulty: 'MUDAH'
};

function scrambleWord(word) {
  let arr = word.split('');
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr.join('');
}

function getAvailableProvinces() {
  const maxDifficulty = Math.min(3, Math.floor(gameState.level / 5) + 1);
  return provinces.filter(p => 
    !gameState.usedProvinces.includes(p.name) && 
    p.difficulty <= maxDifficulty
  );
}

function loadQuestion() {
  const available = getAvailableProvinces();
  
  if (available.length === 0) {
    gameState.usedProvinces = [];
  }
  
  const randomProvince = available[Math.floor(Math.random() * available.length)];
  gameState.currentProvince = randomProvince;
  gameState.usedProvinces.push(randomProvince.name);
  
  let scrambled = scrambleWord(randomProvince.name);
  let attempts = 0;
  while (scrambled === randomProvince.name && attempts < 10) {
    scrambled = scrambleWord(randomProvince.name);
    attempts++;
  }
  
  document.getElementById('scrambledWord').textContent = scrambled;
  document.getElementById('answerInput').value = '';
  document.getElementById('result').textContent = '';
  document.getElementById('result').className = '';
  document.getElementById('hintContainer').style.display = 'none';
  document.getElementById('answerInput').focus();
  
  updateDifficulty();
  resetTimer();
}

function checkAnswer() {
  const input = document.getElementById('answerInput').value.trim();
  const result = document.getElementById('result');
  
  if (!input) {
    result.textContent = '⚠️ Masukkan jawaban terlebih dahulu!';
    result.className = 'error';
    shakeElement(document.getElementById('answerInput'));
    return;
  }
  
  if (input.toLowerCase() === gameState.currentProvince.name.toLowerCase()) {
    const timeBonus = Math.floor(gameState.timeRemaining / 2);
    const streakBonus = gameState.streak * 5;
    const baseScore = 10 + (gameState.currentProvince.difficulty * 5);
    const totalScore = baseScore + timeBonus + streakBonus;
    
    gameState.score += totalScore;
    gameState.level++;
    gameState.streak++;
    
    if (gameState.streak > gameState.bestStreak) {
      gameState.bestStreak = gameState.streak;
    }
    
    updateStats();
    
    result.textContent = `✓ Benar! +${totalScore} poin`;
    if (streakBonus > 0) {
      result.textContent += ` (Streak Bonus: +${streakBonus})`;
    }
    result.className = 'success';
    
    if (gameState.streak >= 3) {
      showCombo(gameState.streak);
    }
    
    pulseElement(document.getElementById('score'));
    pulseElement(document.getElementById('streak'));
    
    setTimeout(loadQuestion, 1500);
  } else {
    gameState.streak = 0;
    updateStats();
    result.textContent = '✗ Salah! Coba lagi atau skip.';
    result.className = 'error';
    shakeElement(document.getElementById('answerInput'));
  }
}

function skipQuestion() {
  gameState.streak = 0;
  updateStats();
  const result = document.getElementById('result');
  result.textContent = `Jawabannya: ${gameState.currentProvince.name} (${gameState.currentProvince.region})`;
  result.className = 'info';
  setTimeout(loadQuestion, 2000);
}

function useHint() {
  if (gameState.hintsRemaining <= 0) return;
  
  gameState.hintsRemaining--;
  document.getElementById('hintCount').textContent = gameState.hintsRemaining;
  
  if (gameState.hintsRemaining === 0) {
    document.getElementById('hintBtn').disabled = true;
  }
  
  const province = gameState.currentProvince;
  const hintText = `Provinsi di ${province.region} - Huruf pertama: ${province.name[0]}`;
  
  document.getElementById('hintText').textContent = hintText;
  document.getElementById('hintContainer').style.display = 'block';
}

function resetTimer() {
  clearInterval(gameState.timerInterval);
  gameState.timeRemaining = 30;
  updateTimer();
  
  gameState.timerInterval = setInterval(() => {
    gameState.timeRemaining--;
    updateTimer();
    
    if (gameState.timeRemaining <= 0) {
      gameOver();
    }
  }, 1000);
}

function updateTimer() {
  const timerEl = document.getElementById('timer');
  timerEl.textContent = gameState.timeRemaining;
  
  const progress = (gameState.timeRemaining / 30) * 100;
  document.getElementById('progressBar').style.width = progress + '%';
  
  if (gameState.timeRemaining <= 10) {
    timerEl.style.color = '#ff5252';
    pulseElement(timerEl);
  } else {
    timerEl.style.color = '#ffffff';
  }
}

function updateDifficulty() {
  const badge = document.getElementById('difficultyBadge');
  
  if (gameState.level <= 5) {
    gameState.difficulty = 'MUDAH';
    badge.style.background = 'linear-gradient(135deg, rgba(33, 150, 243, 0.9), rgba(30, 136, 229, 0.9))';
  } else if (gameState.level <= 10) {
    gameState.difficulty = 'SEDANG';
    badge.style.background = 'linear-gradient(135deg, rgba(255, 152, 0, 0.9), rgba(251, 140, 0, 0.9))';
  } else {
    gameState.difficulty = 'SULIT';
    badge.style.background = 'linear-gradient(135deg, rgba(244, 67, 54, 0.9), rgba(229, 57, 53, 0.9))';
  }
  
  badge.textContent = gameState.difficulty;
}

function gameOver() {
  clearInterval(gameState.timerInterval);
  
  document.getElementById('finalScore').textContent = gameState.score;
  document.getElementById('finalLevel').textContent = gameState.level;
  document.getElementById('finalStreak').textContent = gameState.bestStreak;
  
  document.getElementById('gameOverModal').classList.add('show');
}

function restartGame() {
  gameState = {
    currentProvince: null,
    score: 0,
    level: 1,
    streak: 0,
    bestStreak: 0,
    hintsRemaining: 3,
    timeRemaining: 30,
    timerInterval: null,
    usedProvinces: [],
    difficulty: 'MUDAH'
  };
  
  document.getElementById('hintCount').textContent = 3;
  document.getElementById('hintBtn').disabled = false;
  document.getElementById('gameOverModal').classList.remove('show');
  
  updateStats();
  loadQuestion();
}

function showCombo(streak) {
  const comboEl = document.getElementById('comboDisplay');
  comboEl.textContent = `🔥 ${streak}x COMBO! 🔥`;
  comboEl.classList.add('show');
  
  setTimeout(() => {
    comboEl.classList.remove('show');
  }, 1500);
}

function pulseElement(element) {
  element.classList.add('pulse');
  setTimeout(() => {
    element.classList.remove('pulse');
  }, 500);
}

function shakeElement(element) {
  element.style.animation = 'shake 0.5s';
  setTimeout(() => {
    element.style.animation = '';
  }, 500);
}

function updateStats() {
  document.getElementById('score').textContent = gameState.score;
  document.getElementById('level').textContent = gameState.level;
  document.getElementById('streak').textContent = gameState.streak;
}

document.getElementById('answerInput').addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    checkAnswer();
  }
});

const style = document.createElement('style');
style.textContent = `
  @keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
  }
`;
document.head.appendChild(style);

loadQuestion();
