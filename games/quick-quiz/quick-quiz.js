const quizData = [
  { q: "Ibukota Aceh?", opts: ["Banda Aceh", "Medan", "Padang", "Pekanbaru"], ans: 0 },
  { q: "Provinsi dengan Danau Toba?", opts: ["Riau", "Sumatera Utara", "Jambi", "Bengkulu"], ans: 1 },
  { q: "Ibukota Jawa Barat?", opts: ["Jakarta", "Bandung", "Semarang", "Surabaya"], ans: 1 },
  { q: "Provinsi Pulau Dewata?", opts: ["Bali", "Lombok", "NTT", "NTB"], ans: 0 },
  { q: "Ibukota DKI Jakarta?", opts: ["Bandung", "Bogor", "Jakarta", "Bekasi"], ans: 2 },
  { q: "Provinsi dengan Candi Borobudur?", opts: ["Jawa Timur", "Jawa Tengah", "Yogyakarta", "Bali"], ans: 1 },
  { q: "Ibukota Sumatera Barat?", opts: ["Padang", "Medan", "Palembang", "Pekanbaru"], ans: 0 },
  { q: "Provinsi dengan Tugu Pahlawan?", opts: ["Jawa Barat", "Jawa Tengah", "Jawa Timur", "Banten"], ans: 2 },
  { q: "Ibukota Lampung?", opts: ["Lampung", "Bandar Lampung", "Bengkulu", "Jambi"], ans: 1 },
  { q: "Provinsi paling timur Indonesia?", opts: ["Maluku", "Papua", "NTT", "Sulawesi"], ans: 1 },
  { q: "Ibukota Kalimantan Timur?", opts: ["Samarinda", "Balikpapan", "Pontianak", "Palangkaraya"], ans: 0 },
  { q: "Provinsi dengan Gunung Bromo?", opts: ["Jawa Tengah", "Jawa Timur", "Bali", "Yogyakarta"], ans: 1 },
  { q: "Ibukota Sulawesi Selatan?", opts: ["Manado", "Makassar", "Palu", "Kendari"], ans: 1 },
  { q: "Provinsi dengan Danau Maninjau?", opts: ["Sumatera Barat", "Sumatera Utara", "Riau", "Jambi"], ans: 0 },
  { q: "Ibukota Nusa Tenggara Barat?", opts: ["Denpasar", "Mataram", "Kupang", "Bima"], ans: 1 }
];

let current = 0, score = 0, timeLeft = 15, timer, combo = 0, maxCombo = 0;
let hintsLeft = 1, freezeLeft = 1, skipLeft = 1, timeFrozen = false;
let startTime = Date.now();
const maxTime = 15;

// Particle System
const canvas = document.getElementById('particles');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const particles = [];
for (let i = 0; i < 50; i++) {
  particles.push({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    radius: Math.random() * 2 + 1,
    speedX: (Math.random() - 0.5) * 0.5,
    speedY: (Math.random() - 0.5) * 0.5,
    opacity: Math.random() * 0.5 + 0.2
  });
}

function animateParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  particles.forEach(p => {
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(139, 195, 74, ${p.opacity})`;
    ctx.fill();
    p.x += p.speedX;
    p.y += p.speedY;
    if (p.x < 0 || p.x > canvas.width) p.speedX *= -1;
    if (p.y < 0 || p.y > canvas.height) p.speedY *= -1;
  });
  requestAnimationFrame(animateParticles);
}
animateParticles();

window.addEventListener('resize', () => {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
});

// Sound Effects
const sounds = {
  correct: () => playTone(523.25, 0.1, 'sine'),
  wrong: () => playTone(200, 0.2, 'sawtooth'),
  combo: () => playTone(659.25, 0.15, 'triangle'),
  tick: () => playTone(440, 0.05, 'square')
};

function playTone(freq, duration, type = 'sine') {
  const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
  const osc = audioCtx.createOscillator();
  const gain = audioCtx.createGain();
  osc.connect(gain);
  gain.connect(audioCtx.destination);
  osc.frequency.value = freq;
  osc.type = type;
  gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
  gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + duration);
  osc.start(audioCtx.currentTime);
  osc.stop(audioCtx.currentTime + duration);
}

function updateProgress() {
  const progress = ((current) / quizData.length) * 100;
  document.getElementById('progress-bar').style.width = progress + '%';
}

function updateTimerBar() {
  const percentage = (timeLeft / maxTime) * 100;
  const bar = document.getElementById('timer-bar');
  bar.style.width = percentage + '%';
  bar.classList.remove('warning', 'danger');
  if (timeLeft <= 5) bar.classList.add('danger');
  else if (timeLeft <= 10) bar.classList.add('warning');
}

function showPopup(element, text) {
  element.textContent = text;
  element.classList.add('show');
  setTimeout(() => element.classList.remove('show'), 800);
}

function loadQuestion() {
  if (current === 0) startTime = Date.now();
  
  if (current >= quizData.length) {
    endGame();
    return;
  }
  
  clearInterval(timer);
  timeLeft = maxTime;
  timeFrozen = false;
  
  const q = quizData[current];
  document.getElementById('question').textContent = q.q;
  document.getElementById('question-num').textContent = `${current + 1}/${quizData.length}`;
  
  const opts = document.getElementById('options');
  opts.innerHTML = q.opts.map((opt, i) => 
    `<div class="quiz-option" onclick="checkAnswer(${i})">${opt}</div>`
  ).join('');
  
  updateProgress();
  updateTimerBar();
  
  timer = setInterval(() => {
    if (!timeFrozen) {
      timeLeft--;
      document.getElementById('timer').textContent = timeLeft;
      updateTimerBar();
      if (timeLeft <= 5 && timeLeft > 0) sounds.tick();
      if (timeLeft <= 0) {
        clearInterval(timer);
        combo = 0;
        updateCombo();
        current++;
        setTimeout(loadQuestion, 1000);
      }
    }
  }, 1000);
}

function checkAnswer(selected) {
  clearInterval(timer);
  const q = quizData[current];
  const opts = document.querySelectorAll('.quiz-option');
  
  opts.forEach((opt, i) => {
    opt.style.pointerEvents = 'none';
    opt.classList.add('disabled');
    if (i === q.ans) opt.classList.add('correct');
    else if (i === selected) opt.classList.add('wrong');
  });
  
  if (selected === q.ans) {
    sounds.correct();
    combo++;
    if (combo > maxCombo) maxCombo = combo;
    
    let points = 10;
    if (timeLeft > 10) points += 5; // Speed bonus
    if (combo >= 3) {
      points += combo * 2; // Combo bonus
      sounds.combo();
      showPopup(document.getElementById('combo-popup'), `🔥 COMBO x${combo}!`);
    }
    
    score += points;
    document.getElementById('score').textContent = score;
    updateCombo();
    
    if (points > 10) {
      showPopup(document.getElementById('score-popup'), `+${points}`);
    }
  } else {
    sounds.wrong();
    combo = 0;
    updateCombo();
  }
  
  current++;
  setTimeout(loadQuestion, 1500);
}

function updateCombo() {
  const comboEl = document.getElementById('combo');
  comboEl.textContent = combo + 'x';
  if (combo >= 3) {
    comboEl.style.transform = 'scale(1.2)';
    setTimeout(() => comboEl.style.transform = 'scale(1)', 300);
  }
}

function useHint() {
  if (hintsLeft <= 0) return;
  hintsLeft--;
  document.getElementById('hint-btn').disabled = true;
  
  const q = quizData[current];
  const opts = document.querySelectorAll('.quiz-option');
  let removed = 0;
  
  opts.forEach((opt, i) => {
    if (i !== q.ans && removed < 2) {
      opt.style.opacity = '0.3';
      opt.style.pointerEvents = 'none';
      removed++;
    } else if (i === q.ans) {
      opt.classList.add('hint-highlight');
      setTimeout(() => opt.classList.remove('hint-highlight'), 3000);
    }
  });
}

function freezeTime() {
  if (freezeLeft <= 0) return;
  freezeLeft--;
  timeFrozen = true;
  document.getElementById('freeze-time').disabled = true;
  
  setTimeout(() => {
    timeFrozen = false;
  }, 5000);
}

function skipQuestion() {
  if (skipLeft <= 0) return;
  skipLeft--;
  document.getElementById('skip-question').disabled = true;
  
  clearInterval(timer);
  current++;
  loadQuestion();
}

async function endGame() {
  clearInterval(timer);
  const percentage = Math.round((score / (quizData.length * 10)) * 100);
  let grade = 'C';
  if (percentage >= 90) grade = 'A';
  else if (percentage >= 75) grade = 'B';
  
  const timeTaken = Math.floor((Date.now() - startTime) / 1000);
  const completed = percentage >= 60;
  
  await saveScore(score, timeTaken, completed);
  
  const message = `
🎮 GAME SELESAI! 🎮

📊 Skor Akhir: ${score}
✅ Benar: ${Math.floor(score / 10)} / ${quizData.length}
🔥 Max Combo: ${maxCombo}x
⭐ Grade: ${grade}
📈 Persentase: ${percentage}%

${percentage >= 80 ? '🏆 Luar Biasa!' : percentage >= 60 ? '👍 Bagus!' : '💪 Terus Berlatih!'}
  `;
  
  alert(message);
  location.reload();
}

async function saveScore(score, timeTaken, completed) {
  try {
    const response = await fetch('/projek_game/api/game/save-score.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ game_id: 1, score, time_taken: timeTaken, completed })
    });
    const result = await response.json();
    if (result.success) {
      console.log('Skor tersimpan:', result.data);
    }
  } catch (error) {
    console.error('Gagal menyimpan skor:', error);
  }
}

// Event Listeners
document.getElementById('hint-btn').addEventListener('click', useHint);
document.getElementById('freeze-time').addEventListener('click', freezeTime);
document.getElementById('skip-question').addEventListener('click', skipQuestion);

loadQuestion();
