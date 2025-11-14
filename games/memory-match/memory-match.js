const provinsiDataLevels = {
  1: { // Mudah - 6 pasang
    'Aceh': 'Banda Aceh',
    'Sumatera Utara': 'Medan',
    'Sumatera Barat': 'Padang',
    'Riau': 'Pekanbaru',
    'Jambi': 'Jambi',
    'Lampung': 'Bandar Lampung'
  },
  2: { // Sedang - 8 pasang
    'Aceh': 'Banda Aceh',
    'Sumatera Utara': 'Medan',
    'Sumatera Barat': 'Padang',
    'Riau': 'Pekanbaru',
    'Jambi': 'Jambi',
    'Sumatera Selatan': 'Palembang',
    'Bengkulu': 'Bengkulu',
    'Lampung': 'Bandar Lampung'
  },
  3: { // Sulit - 12 pasang
    'Aceh': 'Banda Aceh',
    'Sumatera Utara': 'Medan',
    'Sumatera Barat': 'Padang',
    'Riau': 'Pekanbaru',
    'Jambi': 'Jambi',
    'Sumatera Selatan': 'Palembang',
    'Bengkulu': 'Bengkulu',
    'Lampung': 'Bandar Lampung',
    'DKI Jakarta': 'Jakarta',
    'Jawa Barat': 'Bandung',
    'Jawa Tengah': 'Semarang',
    'Jawa Timur': 'Surabaya'
  }
};

let gameState = {
  cards: [],
  flipped: [],
  matched: [],
  moves: 0,
  score: 0,
  combo: 0,
  maxCombo: 0,
  level: 1,
  startTime: null,
  timerInterval: null
};

function initGame(level = 1) {
  const provinsiData = provinsiDataLevels[level];
  const provinces = Object.keys(provinsiData);
  const cards = [];
  
  provinces.forEach(prov => {
    cards.push({ type: 'provinsi', value: prov, id: Math.random() });
    cards.push({ type: 'ibukota', value: provinsiData[prov], id: Math.random() });
  });
  
  cards.sort(() => Math.random() - 0.5);
  
  if (gameState.timerInterval) clearInterval(gameState.timerInterval);
  
  gameState = {
    cards: cards,
    flipped: [],
    matched: [],
    moves: 0,
    score: 0,
    combo: 0,
    maxCombo: 0,
    level: level,
    startTime: Date.now(),
    timerInterval: setInterval(updateTimer, 1000)
  };
  
  renderGame();
  updateStats();
  updateHighScore();
  updateProgress();
}

function renderGame() {
  const grid = document.getElementById('memoryGrid');
  grid.innerHTML = '';
  
  // Adjust grid columns based on level
  const columns = gameState.level === 1 ? 4 : gameState.level === 2 ? 4 : 6;
  grid.style.gridTemplateColumns = `repeat(${columns}, 1fr)`;
  
  gameState.cards.forEach((card, index) => {
    const cardEl = document.createElement('div');
    cardEl.className = 'memory-card';
    cardEl.innerHTML = '<span class="card-back">?</span>';
    cardEl.dataset.index = index;
    cardEl.onclick = () => flipCard(index);
    grid.appendChild(cardEl);
  });
}

function flipCard(index) {
  if (gameState.flipped.length >= 2 || 
      gameState.flipped.includes(index) || 
      gameState.matched.includes(index)) return;
  
  const card = gameState.cards[index];
  const cardEl = document.querySelectorAll('.memory-card')[index];
  
  if (typeof gameSystem !== 'undefined' && gameSystem.playSound) {
    gameSystem.playSound('click');
  }
  cardEl.innerHTML = `<span class="card-front">${card.value}</span>`;
  cardEl.classList.add('flipped');
  gameState.flipped.push(index);
  
  if (gameState.flipped.length === 2) {
    gameState.moves++;
    updateStats();
    setTimeout(checkMatch, 800);
  }
}

function checkMatch() {
  const [idx1, idx2] = gameState.flipped;
  const card1 = gameState.cards[idx1];
  const card2 = gameState.cards[idx2];
  const provinsiData = provinsiDataLevels[gameState.level];
  
  const cards = document.querySelectorAll('.memory-card');
  
  const isMatch = (card1.type === 'provinsi' && card2.type === 'ibukota' && provinsiData[card1.value] === card2.value) ||
                  (card2.type === 'provinsi' && card1.type === 'ibukota' && provinsiData[card2.value] === card1.value);
  
  if (isMatch) {
    if (typeof gameSystem !== 'undefined' && gameSystem.playSound) {
      gameSystem.playSound('success');
    }
    cards[idx1].classList.add('matched');
    cards[idx2].classList.add('matched');
    gameState.matched.push(idx1, idx2);
    
    // Combo system
    gameState.combo++;
    if (gameState.combo > gameState.maxCombo) gameState.maxCombo = gameState.combo;
    
    const comboBonus = gameState.combo > 1 ? gameState.combo * 5 : 0;
    gameState.score += 10 + comboBonus;
    
    if (gameState.combo > 1) showCombo(gameState.combo);
    createParticles(cards[idx1]);
    
    updateStats();
    updateProgress();
    
    if (gameState.matched.length === gameState.cards.length) {
      clearInterval(gameState.timerInterval);
      setTimeout(() => gameComplete(), 500);
    }
  } else {
    if (typeof gameSystem !== 'undefined' && gameSystem.playSound) {
      gameSystem.playSound('error');
    }
    gameState.combo = 0;
    cards[idx1].innerHTML = '<span class="card-back">?</span>';
    cards[idx2].innerHTML = '<span class="card-back">?</span>';
    cards[idx1].classList.remove('flipped');
    cards[idx2].classList.remove('flipped');
  }
  
  gameState.flipped = [];
}

function updateStats() {
  document.getElementById('moves').textContent = gameState.moves;
  document.getElementById('score').textContent = gameState.score;
  document.getElementById('combo').textContent = gameState.combo + 'x';
}

function updateHighScore() {
  let highScore = 0;
  if (typeof gameSystem !== 'undefined' && gameSystem.getHighScore) {
    highScore = gameSystem.getHighScore('memory-match', gameState.level);
  }
  document.getElementById('highScore').textContent = highScore;
}

function updateProgress() {
  const progress = (gameState.matched.length / gameState.cards.length) * 100;
  const progressBar = document.getElementById('progressBar');
  progressBar.style.width = progress + '%';
  progressBar.textContent = Math.round(progress) + '%';
}

function showCombo(combo) {
  const comboDisplay = document.getElementById('comboDisplay');
  const streakDisplay = document.getElementById('streakDisplay');
  
  comboDisplay.textContent = `${combo}x COMBO! 🔥`;
  comboDisplay.classList.add('show');
  setTimeout(() => comboDisplay.classList.remove('show'), 600);
  
  if (combo >= 3) {
    streakDisplay.textContent = combo >= 5 ? 'AMAZING! ⭐' : 'GREAT! ✨';
    streakDisplay.classList.add('show');
    setTimeout(() => streakDisplay.classList.remove('show'), 800);
  }
}

function createParticles(element) {
  const rect = element.getBoundingClientRect();
  const emojis = ['⭐', '✨', '🌟', '💫'];
  
  for (let i = 0; i < 6; i++) {
    const particle = document.createElement('div');
    particle.className = 'particle';
    particle.textContent = emojis[Math.floor(Math.random() * emojis.length)];
    particle.style.left = rect.left + rect.width / 2 + 'px';
    particle.style.top = rect.top + rect.height / 2 + 'px';
    
    const angle = (Math.PI * 2 * i) / 6;
    const distance = 50 + Math.random() * 30;
    const tx = Math.cos(angle) * distance;
    const ty = Math.sin(angle) * distance;
    
    particle.style.setProperty('--tx', tx + 'px');
    particle.style.setProperty('--ty', ty + 'px');
    
    document.body.appendChild(particle);
    setTimeout(() => particle.remove(), 1000);
  }
}

async function gameComplete() {
  if (typeof gameSystem !== 'undefined' && gameSystem.playSound) {
    gameSystem.playSound('win');
  }
  
  const elapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
  const timeBonus = Math.max(0, 100 - elapsed);
  const comboBonus = gameState.maxCombo * 10;
  const perfectBonus = gameState.moves === gameState.cards.length / 2 ? 50 : 0;
  const finalScore = gameState.score + timeBonus + comboBonus + perfectBonus;
  
  gameState.finalScore = finalScore;
  gameState.elapsed = elapsed;
  
  await saveScore(finalScore, elapsed, true);
  
  let message = `🎉 SELAMAT! GAME SELESAI! 🎉\n\n`;
  message += `━━━━━━━━━━━━━━━━━━━━\n`;
  message += `⏱️  Waktu: ${Math.floor(elapsed / 60)}:${(elapsed % 60).toString().padStart(2, '0')}\n`;
  message += `👣 Langkah: ${gameState.moves}\n`;
  message += `🔥 Max Combo: ${gameState.maxCombo}x\n`;
  message += `━━━━━━━━━━━━━━━━━━━━\n`;
  message += `⭐ Skor Dasar: ${gameState.score}\n`;
  message += `🎁 Bonus Waktu: +${timeBonus}\n`;
  message += `🔥 Bonus Combo: +${comboBonus}\n`;
  if (perfectBonus > 0) {
    message += `✨ Bonus Perfect: +${perfectBonus}\n`;
  }
  message += `━━━━━━━━━━━━━━━━━━━━\n`;
  message += `🏆 SKOR AKHIR: ${finalScore}\n`;
  
  const isNewHighScore = typeof gameSystem !== 'undefined' && gameSystem.getHighScore && finalScore > gameSystem.getHighScore('memory-match', gameState.level);
  
  if (isNewHighScore) {
    message += `\n🎊 HIGH SCORE BARU! 🎊\n`;
  }
  
  if (perfectBonus > 0) {
    message += `\n✨ PERFECT MATCH! ✨\n`;
  }
  
  alert(message);
  updateHighScore();
  
  return { finalScore, elapsed };
}

async function saveScore(score, timeTaken, completed) {
  try {
    const response = await fetch('/projek_game/api/game/save-score.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ game_id: 2, score, time_taken: timeTaken, completed, level: gameState.level })
    });
    const result = await response.json();
    if (result.success) {
      console.log('Skor tersimpan:', result.data);
    }
  } catch (error) {
    console.error('Gagal menyimpan skor:', error);
  }
}

function updateTimer() {
  const elapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
  const minutes = Math.floor(elapsed / 60);
  const seconds = elapsed % 60;
  document.getElementById('timer').textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
}

function resetGame() {
  clearInterval(gameState.timerInterval);
  initGame(gameState.level);
}

function changeLevel(level) {
  document.querySelectorAll('.level-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.level == level);
  });
  initGame(level);
}

// Initialize
window.addEventListener('load', () => {
  setTimeout(() => {
    document.getElementById('loadingScreen').classList.add('hidden');
  }, 600);
});

initGame();
