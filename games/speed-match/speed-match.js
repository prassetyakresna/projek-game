const allMatchData = [
  {
    'Aceh': 'Masjid Raya Baiturrahman',
    'Sumatera Utara': 'Danau Toba',
    'Jawa Barat': 'Gedung Sate',
    'DKI Jakarta': 'Monas',
    'Jawa Tengah': 'Lawang Sewu',
    'Bali': 'Pura Tanah Lot'
  },
  {
    'Sumatera Barat': 'Jam Gadang',
    'Yogyakarta': 'Candi Borobudur',
    'Jawa Timur': 'Candi Bromo',
    'Kalimantan Timur': 'Orangutan',
    'Sulawesi Selatan': 'Rumah Tongkonan',
    'Papua': 'Raja Ampat',
    'Nusa Tenggara Barat': 'Gunung Rinjani',
    'Lampung': 'Gajah Sumatera'
  },
  {
    'Riau': 'Istana Siak',
    'Bengkulu': 'Rumah Raflesia',
    'Jambi': 'Candi Muaro Jambi',
    'Kalimantan Barat': 'Tugu Khatulistiwa',
    'Sulawesi Utara': 'Bunaken',
    'Maluku': 'Pantai Ora',
    'Banten': 'Baduy',
    'Kalimantan Selatan': 'Pasar Terapung'
  }
];

let gameState = {
  level: 1,
  score: 0,
  combo: 0,
  matched: 0,
  selected: null,
  startTime: Date.now(),
  hints: 3,
  soundEnabled: true,
  totalMatches: 6,
  matchData: {}
};

const particles = [];
let canvas, ctx;

function init() {
  setupCanvas();
  loadHighScore();
  loadLevel();
  setInterval(updateTimer, 1000);
  animateParticles();
}

function setupCanvas() {
  canvas = document.getElementById('particleCanvas');
  ctx = canvas.getContext('2d');
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
  
  window.addEventListener('resize', () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  });
}

function loadLevel() {
  const levelIndex = Math.min(gameState.level - 1, allMatchData.length - 1);
  gameState.matchData = allMatchData[levelIndex];
  gameState.totalMatches = Object.keys(gameState.matchData).length;
  gameState.matched = 0;
  
  const provinces = Object.keys(gameState.matchData);
  const landmarks = provinces.map(p => gameState.matchData[p]);
  
  landmarks.sort(() => Math.random() - 0.5);
  
  const leftHTML = '<div class="column-header">🏛️ Provinsi</div>' + 
    provinces.map((p, i) => `<div class="match-item" onclick="selectLeft(${i}, '${p.replace(/'/g, "\\'")}')"><span>${p}</span></div>`).join('');
  
  const rightHTML = '<div class="column-header">🎭 Ciri Khas</div>' + 
    landmarks.map((l, i) => `<div class="match-item" onclick="selectRight(${i}, '${l.replace(/'/g, "\\'")}')"><span>${l}</span></div>`).join('');
  
  document.getElementById('leftColumn').innerHTML = leftHTML;
  document.getElementById('rightColumn').innerHTML = rightHTML;
  
  updateUI();
}

function selectLeft(idx, val) {
  const items = document.querySelectorAll('#leftColumn .match-item');
  if (items[idx].classList.contains('matched')) return;
  
  playSound('select');
  items.forEach(el => el.classList.remove('selected'));
  items[idx].classList.add('selected');
  gameState.selected = val;
}

function selectRight(idx, val) {
  if (!gameState.selected) {
    playSound('error');
    return;
  }
  
  const rightItems = document.querySelectorAll('#rightColumn .match-item');
  const rightEl = rightItems[idx];
  
  if (rightEl.classList.contains('matched')) return;
  
  if (gameState.matchData[gameState.selected] === val) {
    handleCorrectMatch(idx, rightEl);
  } else {
    handleWrongMatch(rightEl);
  }
  
  gameState.selected = null;
  document.querySelectorAll('#leftColumn .match-item').forEach(el => el.classList.remove('selected'));
}

function handleCorrectMatch(idx, rightEl) {
  playSound('correct');
  
  const leftIdx = Object.keys(gameState.matchData).indexOf(gameState.selected);
  const leftItems = document.querySelectorAll('#leftColumn .match-item');
  
  leftItems[leftIdx].classList.add('matched');
  rightEl.classList.add('matched');
  
  gameState.matched++;
  gameState.combo++;
  
  const comboBonus = gameState.combo * 10;
  gameState.score += 100 + comboBonus;
  
  createParticles(rightEl.getBoundingClientRect());
  updateUI();
  
  if (gameState.matched === gameState.totalMatches) {
    setTimeout(showResult, 500);
  }
}

function handleWrongMatch(rightEl) {
  playSound('wrong');
  gameState.combo = 0;
  gameState.score = Math.max(0, gameState.score - 20);
  
  rightEl.classList.add('wrong');
  setTimeout(() => rightEl.classList.remove('wrong'), 500);
  
  updateUI();
}

function useHint() {
  if (gameState.hints <= 0) return;
  
  playSound('hint');
  gameState.hints--;
  document.getElementById('hintCount').textContent = gameState.hints;
  
  if (gameState.hints === 0) {
    document.getElementById('hintBtn').disabled = true;
  }
  
  const leftItems = document.querySelectorAll('#leftColumn .match-item');
  const rightItems = document.querySelectorAll('#rightColumn .match-item');
  
  for (let i = 0; i < leftItems.length; i++) {
    if (!leftItems[i].classList.contains('matched')) {
      const province = leftItems[i].textContent.trim();
      const landmark = gameState.matchData[province];
      
      leftItems[i].classList.add('hint');
      setTimeout(() => leftItems[i].classList.remove('hint'), 1000);
      
      for (let j = 0; j < rightItems.length; j++) {
        if (rightItems[j].textContent.trim() === landmark) {
          rightItems[j].classList.add('hint');
          setTimeout(() => rightItems[j].classList.remove('hint'), 1000);
          break;
        }
      }
      break;
    }
  }
}

function updateUI() {
  document.getElementById('score').textContent = gameState.score;
  document.getElementById('combo').textContent = gameState.combo + 'x';
  document.getElementById('level').textContent = gameState.level;
  document.getElementById('progressText').textContent = `${gameState.matched}/${gameState.totalMatches}`;
  
  const progress = (gameState.matched / gameState.totalMatches) * 100;
  document.getElementById('progressBar').style.width = progress + '%';
  
  if (gameState.combo > 0) {
    document.getElementById('combo').classList.add('pulse');
    setTimeout(() => document.getElementById('combo').classList.remove('pulse'), 500);
  }
}

function updateTimer() {
  const elapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
  const min = Math.floor(elapsed / 60);
  const sec = elapsed % 60;
  document.getElementById('timer').textContent = `${min}:${sec.toString().padStart(2, '0')}`;
}

function showResult() {
  const finalTime = document.getElementById('timer').textContent;
  document.getElementById('finalTime').textContent = finalTime;
  document.getElementById('finalScore').textContent = gameState.score;
  
  const highScore = getHighScore();
  if (gameState.score > highScore) {
    saveHighScore(gameState.score);
    document.getElementById('resultTitle').textContent = '🏆 NEW HIGH SCORE!';
  }
  
  document.getElementById('highScore').textContent = Math.max(gameState.score, highScore);
  document.getElementById('resultModal').classList.add('show');
  
  playSound('complete');
}

function closeModal() {
  document.getElementById('resultModal').classList.remove('show');
}

function nextLevel() {
  closeModal();
  gameState.level++;
  gameState.hints = 3;
  gameState.startTime = Date.now();
  document.getElementById('hintBtn').disabled = false;
  document.getElementById('hintCount').textContent = gameState.hints;
  loadLevel();
}

function resetGame() {
  gameState = {
    level: 1,
    score: 0,
    combo: 0,
    matched: 0,
    selected: null,
    startTime: Date.now(),
    hints: 3,
    soundEnabled: gameState.soundEnabled,
    totalMatches: 6,
    matchData: {}
  };
  
  document.getElementById('hintBtn').disabled = false;
  document.getElementById('hintCount').textContent = gameState.hints;
  loadLevel();
}

function toggleSound() {
  gameState.soundEnabled = !gameState.soundEnabled;
  document.getElementById('soundText').textContent = gameState.soundEnabled ? 'ON' : 'OFF';
}

function playSound(type) {
  if (!gameState.soundEnabled) return;
  
  const audioContext = new (window.AudioContext || window.webkitAudioContext)();
  const oscillator = audioContext.createOscillator();
  const gainNode = audioContext.createGain();
  
  oscillator.connect(gainNode);
  gainNode.connect(audioContext.destination);
  
  const sounds = {
    select: { freq: 400, duration: 0.1 },
    correct: { freq: 600, duration: 0.2 },
    wrong: { freq: 200, duration: 0.3 },
    hint: { freq: 500, duration: 0.15 },
    complete: { freq: 800, duration: 0.4 }
  };
  
  const sound = sounds[type] || sounds.select;
  oscillator.frequency.value = sound.freq;
  gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
  gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + sound.duration);
  
  oscillator.start(audioContext.currentTime);
  oscillator.stop(audioContext.currentTime + sound.duration);
}

function createParticles(rect) {
  const colors = ['#4caf50', '#8bc34a', '#cddc39', '#ffd700'];
  
  for (let i = 0; i < 20; i++) {
    particles.push({
      x: rect.left + rect.width / 2,
      y: rect.top + rect.height / 2,
      vx: (Math.random() - 0.5) * 8,
      vy: (Math.random() - 0.5) * 8 - 2,
      life: 1,
      color: colors[Math.floor(Math.random() * colors.length)],
      size: Math.random() * 6 + 3
    });
  }
}

function animateParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  
  for (let i = particles.length - 1; i >= 0; i--) {
    const p = particles[i];
    
    p.x += p.vx;
    p.y += p.vy;
    p.vy += 0.2;
    p.life -= 0.02;
    
    if (p.life <= 0) {
      particles.splice(i, 1);
      continue;
    }
    
    ctx.globalAlpha = p.life;
    ctx.fillStyle = p.color;
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
    ctx.fill();
  }
  
  ctx.globalAlpha = 1;
  requestAnimationFrame(animateParticles);
}

function saveHighScore(score) {
  localStorage.setItem('speedMatchHighScore', score);
}

function getHighScore() {
  return parseInt(localStorage.getItem('speedMatchHighScore') || '0');
}

function loadHighScore() {
  const highScore = getHighScore();
  if (highScore > 0) {
    console.log('High Score:', highScore);
  }
}

init();
