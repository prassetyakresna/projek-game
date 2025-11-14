const startBtn = document.getElementById('startBtn');
const restartBtn = document.getElementById('restartBtn');
const gameScreen = document.getElementById('game-screen');
const startMenu = document.getElementById('start-menu');
const gameOver = document.getElementById('game-over');
const wordsContainer = document.getElementById('words-container');
const powerupsContainer = document.getElementById('powerups-container');
const scoreEl = document.getElementById('score');
const levelEl = document.getElementById('level');
const comboEl = document.getElementById('combo');
const livesEl = document.getElementById('lives');
const wpmEl = document.getElementById('wpm');
const accuracyEl = document.getElementById('accuracy');
const highScoreEl = document.getElementById('high-score');
const highScoreMenuEl = document.getElementById('high-score-menu');
const finalScoreEl = document.getElementById('final-score');
const finalLevelEl = document.getElementById('final-level');
const finalWpmEl = document.getElementById('final-wpm');
const finalAccuracyEl = document.getElementById('final-accuracy');
const finalComboEl = document.getElementById('final-combo');
const finalPowerupsEl = document.getElementById('final-powerups');
const finalWordsEl = document.getElementById('final-words');
const newRecordEl = document.getElementById('new-record');
const bottomLine = document.getElementById('bottom-line');
const comboDisplay = document.getElementById('combo-display');
const streakDisplay = document.getElementById('streak-display');
const feedbackEl = document.getElementById('feedback');
const progressFill = document.getElementById('progress-fill');
const achievementsEl = document.getElementById('achievements');

let words = [
  'aceh', 'sumatera utara', 'sumatera barat', 'riau', 'jambi',
  'sumatera selatan', 'bengkulu', 'lampung', 'banten', 'jawa barat',
  'dki jakarta', 'jawa tengah', 'di yogyakarta', 'jawa timur', 'bali',
  'nusa tenggara barat', 'nusa tenggara timur', 'kalimantan barat',
  'kalimantan tengah', 'kalimantan selatan', 'kalimantan timur',
  'kalimantan utara', 'sulawesi utara', 'sulawesi tengah', 'sulawesi selatan',
  'sulawesi tenggara', 'gorontalo', 'sulawesi barat', 'maluku', 'maluku utara',
  'papua', 'papua barat', 'kepulauan riau', 'bangka belitung'
];

let fallingWords = [];
let powerups = [];
let score = 0;
let level = 1;
let combo = 0;
let maxCombo = 0;
let streak = 0;
let lives = 3;
let active = false;
let animationFrame;
let correctKeys = 0;
let totalKeys = 0;
let startTime = 0;
let wordCount = 0;
let powerupsCollected = 0;
let difficulty = 'normal';
let highScore = localStorage.getItem('speedTypeHighScore') || 0;
let lastWordTime = 0;
let activeWord = null;
let slowMotion = false;
let doublePoints = false;
let shield = false;

const difficultySettings = {
  easy: { speed: 0.1, spawnRate: 3000, maxWords: 2, lives: 5 },
  normal: { speed: 0.15, spawnRate: 2500, maxWords: 3, lives: 3 },
  hard: { speed: 0.25, spawnRate: 1800, maxWords: 4, lives: 2 }
};

const achievements = [
  { id: 'speed_demon', name: 'Speed Demon', desc: 'WPM > 60', icon: '⚡', unlocked: false },
  { id: 'combo_master', name: 'Combo Master', desc: 'Combo 20x', icon: '🔥', unlocked: false },
  { id: 'survivor', name: 'Survivor', desc: 'Level 10', icon: '🛡️', unlocked: false },
  { id: 'perfectionist', name: 'Perfectionist', desc: 'Akurasi 100%', icon: '💎', unlocked: false },
  { id: 'power_collector', name: 'Power Collector', desc: '10 Power-ups', icon: '⭐', unlocked: false }
];

// Particle System
const canvas = document.getElementById('particles');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let particles = [];

class Particle {
  constructor(x, y, color) {
    this.x = x;
    this.y = y;
    this.size = Math.random() * 3 + 2;
    this.speedX = Math.random() * 3 - 1.5;
    this.speedY = Math.random() * 3 - 1.5;
    this.color = color;
    this.life = 100;
  }

  update() {
    this.x += this.speedX;
    this.y += this.speedY;
    this.life -= 2;
    if (this.size > 0.2) this.size -= 0.05;
  }

  draw() {
    ctx.fillStyle = this.color;
    ctx.globalAlpha = this.life / 100;
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
    ctx.fill();
  }
}

function createParticles(x, y, count, color) {
  for (let i = 0; i < count; i++) {
    particles.push(new Particle(x, y, color));
  }
}

function animateParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  particles = particles.filter(p => p.life > 0);
  particles.forEach(p => {
    p.update();
    p.draw();
  });
  requestAnimationFrame(animateParticles);
}

animateParticles();

window.addEventListener('resize', () => {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
});

// Difficulty Selection
document.querySelectorAll('.diff-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.diff-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    difficulty = btn.dataset.diff;
  });
});

// Word Class
class FallingWord {
  constructor(text, id) {
    this.text = text;
    this.id = id;
    this.typedIndex = 0;
    this.positionY = 50;
    this.element = document.createElement('div');
    this.element.className = 'falling-word';
    this.element.id = `word-${id}`;
    this.active = false;
    this.render();
    wordsContainer.appendChild(this.element);
  }

  render() {
    let display = "";
    for (let i = 0; i < this.text.length; i++) {
      const char = this.text[i];
      if (i < this.typedIndex) {
        display += `<span class="typed">${char}</span>`;
      } else if (i === this.typedIndex && this.active) {
        display += `<span class="highlight">${char}</span>`;
      } else {
        display += `<span class="remaining">${char}</span>`;
      }
    }
    this.element.innerHTML = display;
    if (this.active) {
      this.element.classList.add('active-word');
    } else {
      this.element.classList.remove('active-word');
    }
  }

  update() {
    const speed = slowMotion ? difficultySettings[difficulty].speed * 0.5 : difficultySettings[difficulty].speed;
    this.positionY += speed + (level * 0.01);
    this.element.style.top = this.positionY + "px";
    
    const dangerZone = bottomLine.offsetTop - 50;
    if (this.positionY >= dangerZone) {
      this.element.style.color = '#ff5252';
    }
    
    return this.positionY + 40 >= bottomLine.offsetTop;
  }

  complete() {
    this.element.classList.add('word-complete');
    setTimeout(() => this.remove(), 300);
  }

  remove() {
    this.element.remove();
  }
}

// Powerup Class
class Powerup {
  constructor(type, id) {
    this.type = type;
    this.id = id;
    this.positionY = 50;
    this.positionX = Math.random() * 70 + 15;
    this.element = document.createElement('div');
    this.element.className = 'powerup';
    this.element.id = `powerup-${id}`;
    
    const icons = { slow: '⏰', double: '💰', shield: '🛡️' };
    this.element.innerHTML = `<span class="powerup-icon">${icons[type]}</span>`;
    this.element.style.left = this.positionX + '%';
    powerupsContainer.appendChild(this.element);
  }

  update() {
    this.positionY += 0.3;
    this.element.style.top = this.positionY + "px";
    return this.positionY + 40 >= bottomLine.offsetTop;
  }

  collect() {
    this.element.classList.add('collected');
    setTimeout(() => this.remove(), 300);
  }

  remove() {
    this.element.remove();
  }
}

// Game Functions
function startGame() {
  startMenu.classList.add('hidden');
  gameOver.classList.add('hidden');
  gameScreen.classList.remove('hidden');
  resetGame();
  active = true;
  startTime = Date.now();
  lastWordTime = Date.now();
  spawnWord();
  update();
}

function resetGame() {
  score = 0;
  level = 1;
  combo = 0;
  maxCombo = 0;
  streak = 0;
  lives = difficultySettings[difficulty].lives;
  correctKeys = 0;
  totalKeys = 0;
  wordCount = 0;
  powerupsCollected = 0;
  fallingWords = [];
  powerups = [];
  activeWord = null;
  slowMotion = false;
  doublePoints = false;
  shield = false;
  wordsContainer.innerHTML = '';
  powerupsContainer.innerHTML = '';
  updateUI();
  achievements.forEach(a => a.unlocked = false);
}

function spawnWord() {
  if (!active) return;
  
  const maxWords = difficultySettings[difficulty].maxWords;
  if (fallingWords.length < maxWords) {
    const text = words[Math.floor(Math.random() * words.length)];
    const word = new FallingWord(text, Date.now());
    fallingWords.push(word);
    
    if (!activeWord) {
      activeWord = word;
      word.active = true;
      word.render();
    }
  }
  
  // Spawn powerup randomly
  if (Math.random() < 0.15 && powerups.length < 2) {
    const types = ['slow', 'double', 'shield'];
    const type = types[Math.floor(Math.random() * types.length)];
    const powerup = new Powerup(type, Date.now());
    powerups.push(powerup);
  }
  
  const spawnRate = difficultySettings[difficulty].spawnRate - (level * 50);
  setTimeout(spawnWord, Math.max(spawnRate, 1000));
}

function update() {
  if (!active) return;
  
  // Update words
  for (let i = fallingWords.length - 1; i >= 0; i--) {
    const word = fallingWords[i];
    const hitBottom = word.update();
    
    if (hitBottom) {
      word.remove();
      fallingWords.splice(i, 1);
      if (word === activeWord) {
        loseLife();
        selectNextWord();
      }
    }
  }
  
  // Update powerups
  for (let i = powerups.length - 1; i >= 0; i--) {
    const powerup = powerups[i];
    const hitBottom = powerup.update();
    
    if (hitBottom) {
      powerup.remove();
      powerups.splice(i, 1);
    }
  }
  
  updateProgress();
  animationFrame = requestAnimationFrame(update);
}

function selectNextWord() {
  activeWord = null;
  for (let word of fallingWords) {
    if (word.typedIndex === 0) {
      activeWord = word;
      word.active = true;
      word.render();
      break;
    }
  }
}

function updateProgress() {
  if (activeWord) {
    const progress = (activeWord.typedIndex / activeWord.text.length) * 100;
    progressFill.style.width = progress + '%';
  }
}

function updateUI() {
  scoreEl.textContent = score;
  levelEl.textContent = level;
  comboEl.textContent = combo + 'x';
  livesEl.innerHTML = '❤️'.repeat(lives);
  wpmEl.textContent = calculateWPM();
  accuracyEl.textContent = calculateAccuracy() + '%';
  highScoreEl.textContent = highScore;
  highScoreMenuEl.textContent = highScore;
}

function calculateWPM() {
  const minutes = (Date.now() - startTime) / 60000;
  const wpm = Math.round((wordCount * 5) / minutes) || 0;
  return wpm;
}

function calculateAccuracy() {
  if (totalKeys === 0) return 100;
  return Math.round((correctKeys / totalKeys) * 100);
}

function showFeedback(text, color) {
  feedbackEl.textContent = text;
  feedbackEl.style.color = color;
  feedbackEl.classList.add('show');
  setTimeout(() => {
    feedbackEl.classList.remove('show');
  }, 1000);
}

function showCombo() {
  if (combo >= 5) {
    comboDisplay.textContent = `${combo}x COMBO!`;
    comboDisplay.classList.remove('hidden');
    setTimeout(() => {
      comboDisplay.classList.add('hidden');
    }, 500);
  }
}

function showStreak() {
  if (streak >= 5) {
    streakDisplay.textContent = `🔥 ${streak} STREAK!`;
    streakDisplay.classList.remove('hidden');
    setTimeout(() => {
      streakDisplay.classList.add('hidden');
    }, 800);
  }
}

function activatePowerup(type) {
  powerupsCollected++;
  
  const messages = {
    slow: '⏰ SLOW MOTION!',
    double: '💰 DOUBLE POINTS!',
    shield: '🛡️ SHIELD ACTIVE!'
  };
  
  showFeedback(messages[type], '#00e676');
  
  if (type === 'slow') {
    slowMotion = true;
    setTimeout(() => { slowMotion = false; }, 5000);
  } else if (type === 'double') {
    doublePoints = true;
    setTimeout(() => { doublePoints = false; }, 8000);
  } else if (type === 'shield') {
    shield = true;
    setTimeout(() => { shield = false; }, 10000);
  }
}

function loseLife() {
  if (shield) {
    showFeedback('SHIELD BLOCKED!', '#00e676');
    shield = false;
    return;
  }
  
  lives--;
  combo = 0;
  streak = 0;
  updateUI();
  
  if (lives <= 0) {
    gameOverScreen();
  } else {
    showFeedback('LIFE LOST!', '#ff5252');
  }
}

function checkAchievements() {
  const unlocked = [];
  
  if (calculateWPM() > 60 && !achievements[0].unlocked) {
    achievements[0].unlocked = true;
    unlocked.push(achievements[0]);
  }
  if (maxCombo >= 20 && !achievements[1].unlocked) {
    achievements[1].unlocked = true;
    unlocked.push(achievements[1]);
  }
  if (level >= 10 && !achievements[2].unlocked) {
    achievements[2].unlocked = true;
    unlocked.push(achievements[2]);
  }
  if (calculateAccuracy() === 100 && wordCount >= 10 && !achievements[3].unlocked) {
    achievements[3].unlocked = true;
    unlocked.push(achievements[3]);
  }
  if (powerupsCollected >= 10 && !achievements[4].unlocked) {
    achievements[4].unlocked = true;
    unlocked.push(achievements[4]);
  }
  
  return unlocked;
}

document.addEventListener("keydown", (e) => {
  if (!active || !activeWord) return;
  
  const key = e.key.toLowerCase();
  let expected = activeWord.text[activeWord.typedIndex]?.toLowerCase();
  
  while (expected === " ") {
    activeWord.typedIndex++;
    expected = activeWord.text[activeWord.typedIndex]?.toLowerCase();
  }
  
  totalKeys++;
  
  if (key === expected) {
    correctKeys++;
    activeWord.typedIndex++;
    combo++;
    streak++;
    if (combo > maxCombo) maxCombo = combo;
    
    const rect = activeWord.element.getBoundingClientRect();
    createParticles(rect.left + rect.width / 2, rect.top + rect.height / 2, 5, '#ffd700');
    
    activeWord.render();
    updateProgress();
    
    while (activeWord.text[activeWord.typedIndex] === " ") {
      activeWord.typedIndex++;
    }
    
    if (activeWord.typedIndex >= activeWord.text.length) {
      const points = doublePoints ? 2 : 1;
      score += points;
      wordCount++;
      
      const bonusPoints = Math.floor(combo / 5) * points;
      score += bonusPoints;
      
      if (bonusPoints > 0) {
        showFeedback(`+${bonusPoints} BONUS!`, '#ffd700');
      }
      
      if (score % 5 === 0) {
        level++;
        showFeedback(`LEVEL ${level}!`, '#00e676');
      }
      
      showCombo();
      showStreak();
      
      const rect = activeWord.element.getBoundingClientRect();
      createParticles(rect.left + rect.width / 2, rect.top + rect.height / 2, 20, '#00e676');
      
      activeWord.complete();
      fallingWords = fallingWords.filter(w => w !== activeWord);
      selectNextWord();
    }
    
    updateUI();
  } else if (key === ' ') {
    // Check powerup collection
    for (let i = powerups.length - 1; i >= 0; i--) {
      const powerup = powerups[i];
      const wordRect = activeWord.element.getBoundingClientRect();
      const powerupRect = powerup.element.getBoundingClientRect();
      
      if (Math.abs(wordRect.top - powerupRect.top) < 50) {
        activatePowerup(powerup.type);
        powerup.collect();
        powerups.splice(i, 1);
        break;
      }
    }
  } else {
    combo = 0;
    streak = 0;
    showFeedback('MISS!', '#ff5252');
    
    if (activeWord) {
      const rect = activeWord.element.getBoundingClientRect();
      createParticles(rect.left + rect.width / 2, rect.top + rect.height / 2, 10, '#ff5252');
    }
  }
  
  updateUI();
});

function gameOverScreen() {
  cancelAnimationFrame(animationFrame);
  active = false;
  
  finalScoreEl.textContent = score;
  finalLevelEl.textContent = level;
  finalWpmEl.textContent = calculateWPM();
  finalAccuracyEl.textContent = calculateAccuracy() + '%';
  finalComboEl.textContent = maxCombo + 'x';
  finalPowerupsEl.textContent = powerupsCollected;
  finalWordsEl.textContent = wordCount;
  
  const unlockedAchievements = checkAchievements();
  if (unlockedAchievements.length > 0) {
    achievementsEl.innerHTML = '<h3>🎉 Achievements Unlocked!</h3>' +
      unlockedAchievements.map(a => `<div class="achievement">${a.icon} ${a.name}</div>`).join('');
  } else {
    achievementsEl.innerHTML = '';
  }
  
  if (score > highScore) {
    highScore = score;
    localStorage.setItem('speedTypeHighScore', highScore);
    newRecordEl.classList.remove('hidden');
  } else {
    newRecordEl.classList.add('hidden');
  }
  
  gameOver.classList.remove("hidden");
  gameScreen.classList.add("hidden");
}

startBtn.addEventListener("click", startGame);
restartBtn.addEventListener("click", startGame);
