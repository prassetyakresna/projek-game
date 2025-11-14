// Bank soal dengan berbagai jenis dan kategori
const questionBank = {
  multipleChoice: [
    // Ibukota - Easy (8)
    { question: "Ibukota provinsi Bali adalah?", options: ["A. Mataram", "B. Denpasar", "C. Singaraja", "D. Gianyar"], answer: "B", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Jawa Tengah adalah?", options: ["A. Yogyakarta", "B. Semarang", "C. Surakarta", "D. Salatiga"], answer: "B", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Aceh adalah?", options: ["A. Medan", "B. Banda Aceh", "C. Lhokseumawe", "D. Sabang"], answer: "B", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Jawa Barat adalah?", options: ["A. Bandung", "B. Bogor", "C. Bekasi", "D. Cirebon"], answer: "A", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Sumatera Utara adalah?", options: ["A. Padang", "B. Medan", "C. Pekanbaru", "D. Palembang"], answer: "B", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Jawa Timur adalah?", options: ["A. Malang", "B. Surabaya", "C. Kediri", "D. Madiun"], answer: "B", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Sulawesi Selatan adalah?", options: ["A. Manado", "B. Palu", "C. Makassar", "D. Kendari"], answer: "C", category: "ibukota", difficulty: "easy" },
    { question: "Ibukota provinsi Kalimantan Timur adalah?", options: ["A. Balikpapan", "B. Samarinda", "C. Pontianak", "D. Banjarmasin"], answer: "B", category: "ibukota", difficulty: "easy" },
    
    // Ibukota - Medium (4)
    { question: "Ibukota provinsi Nusa Tenggara Timur adalah?", options: ["A. Mataram", "B. Kupang", "C. Ende", "D. Maumere"], answer: "B", category: "ibukota", difficulty: "medium" },
    { question: "Ibukota provinsi Sulawesi Tengah adalah?", options: ["A. Palu", "B. Gorontalo", "C. Kendari", "D. Mamuju"], answer: "A", category: "ibukota", difficulty: "medium" },
    { question: "Ibukota provinsi Maluku adalah?", options: ["A. Ternate", "B. Ambon", "C. Sofifi", "D. Tual"], answer: "B", category: "ibukota", difficulty: "medium" },
    { question: "Ibukota provinsi Bengkulu adalah?", options: ["A. Bengkulu", "B. Curup", "C. Manna", "D. Argamakmur"], answer: "A", category: "ibukota", difficulty: "medium" },
    
    // Ibukota - Hard (4)
    { question: "Ibukota provinsi Papua Barat adalah?", options: ["A. Jayapura", "B. Manokwari", "C. Sorong", "D. Merauke"], answer: "B", category: "ibukota", difficulty: "hard" },
    { question: "Ibukota provinsi Kalimantan Utara adalah?", options: ["A. Samarinda", "B. Balikpapan", "C. Tanjung Selor", "D. Tarakan"], answer: "C", category: "ibukota", difficulty: "hard" },
    { question: "Ibukota provinsi Sulawesi Barat adalah?", options: ["A. Makassar", "B. Mamuju", "C. Palu", "D. Manado"], answer: "B", category: "ibukota", difficulty: "hard" },
    { question: "Ibukota provinsi Gorontalo adalah?", options: ["A. Gorontalo", "B. Limboto", "C. Marisa", "D. Kwandang"], answer: "A", category: "ibukota", difficulty: "hard" },
    
    // Geografis - Easy (4)
    { question: "Provinsi yang terletak di ujung timur Indonesia adalah?", options: ["A. Papua", "B. Maluku", "C. Nusa Tenggara Timur", "D. Sulawesi Tenggara"], answer: "A", category: "geografis", difficulty: "easy" },
    { question: "Pulau terbesar di Indonesia adalah?", options: ["A. Jawa", "B. Sumatera", "C. Kalimantan", "D. Papua"], answer: "C", category: "geografis", difficulty: "easy" },
    { question: "Selat yang memisahkan Jawa dan Sumatera adalah?", options: ["A. Selat Bali", "B. Selat Sunda", "C. Selat Madura", "D. Selat Malaka"], answer: "B", category: "geografis", difficulty: "easy" },
    { question: "Provinsi yang berbatasan langsung dengan Malaysia adalah?", options: ["A. Riau", "B. Jambi", "C. Bengkulu", "D. Lampung"], answer: "A", category: "geografis", difficulty: "easy" },
    
    // Geografis - Medium (4)
    { question: "Gunung tertinggi di Indonesia (Puncak Jaya) berada di provinsi?", options: ["A. Papua", "B. Papua Barat", "C. Maluku", "D. Sulawesi Utara"], answer: "A", category: "geografis", difficulty: "medium" },
    { question: "Danau Toba terletak di kabupaten?", options: ["A. Tapanuli Utara", "B. Toba Samosir", "C. Samosir", "D. Semua benar"], answer: "D", category: "geografis", difficulty: "medium" },
    { question: "Provinsi yang memiliki pulau terluar Indonesia (Pulau Rote) adalah?", options: ["A. Nusa Tenggara Barat", "B. Nusa Tenggara Timur", "C. Maluku", "D. Papua"], answer: "B", category: "geografis", difficulty: "medium" },
    { question: "Sungai terpanjang di Indonesia adalah?", options: ["A. Sungai Musi", "B. Sungai Mahakam", "C. Sungai Kapuas", "D. Sungai Barito"], answer: "C", category: "geografis", difficulty: "medium" },
    
    // Wisata - Easy (4)
    { question: "Provinsi yang terkenal dengan Danau Toba adalah?", options: ["A. Sumatera Barat", "B. Sumatera Utara", "C. Riau", "D. Jambi"], answer: "B", category: "wisata", difficulty: "easy" },
    { question: "Candi Borobudur terletak di provinsi?", options: ["A. Jawa Timur", "B. Jawa Tengah", "C. Yogyakarta", "D. Jawa Barat"], answer: "B", category: "wisata", difficulty: "easy" },
    { question: "Taman Nasional Komodo terletak di provinsi?", options: ["A. Nusa Tenggara Barat", "B. Nusa Tenggara Timur", "C. Bali", "D. Jawa Timur"], answer: "B", category: "wisata", difficulty: "easy" },
    { question: "Candi Prambanan terletak di provinsi?", options: ["A. Jawa Barat", "B. Jawa Tengah", "C. Yogyakarta", "D. Jawa Timur"], answer: "C", category: "wisata", difficulty: "easy" },
    
    // Wisata - Medium (4)
    { question: "Provinsi yang memiliki Pulau Derawan adalah?", options: ["A. Kalimantan Timur", "B. Kalimantan Utara", "C. Sulawesi Utara", "D. Maluku Utara"], answer: "A", category: "wisata", difficulty: "medium" },
    { question: "Raja Ampat terletak di provinsi?", options: ["A. Papua", "B. Papua Barat", "C. Maluku", "D. Maluku Utara"], answer: "B", category: "wisata", difficulty: "medium" },
    { question: "Taman Nasional Bunaken terletak di provinsi?", options: ["A. Sulawesi Tengah", "B. Sulawesi Utara", "C. Sulawesi Selatan", "D. Gorontalo"], answer: "B", category: "wisata", difficulty: "medium" },
    { question: "Kawah Ijen terletak di provinsi?", options: ["A. Jawa Tengah", "B. Jawa Timur", "C. Bali", "D. Yogyakarta"], answer: "B", category: "wisata", difficulty: "medium" },
    
    // Budaya - Easy (4)
    { question: "Provinsi yang terkenal dengan Tari Pendet adalah?", options: ["A. Jawa Tengah", "B. Bali", "C. Nusa Tenggara Barat", "D. Yogyakarta"], answer: "B", category: "budaya", difficulty: "easy" },
    { question: "Provinsi yang memiliki Rumah Gadang sebagai rumah adat adalah?", options: ["A. Sumatera Utara", "B. Sumatera Barat", "C. Riau", "D. Jambi"], answer: "B", category: "budaya", difficulty: "easy" },
    { question: "Provinsi yang terkenal dengan Tari Saman adalah?", options: ["A. Aceh", "B. Sumatera Utara", "C. Sumatera Barat", "D. Riau"], answer: "A", category: "budaya", difficulty: "easy" },
    { question: "Wayang Kulit berasal dari provinsi?", options: ["A. Jawa Barat", "B. Jawa Tengah", "C. Jawa Timur", "D. Yogyakarta"], answer: "B", category: "budaya", difficulty: "easy" },
    
    // Budaya - Medium (4)
    { question: "Rumah adat Tongkonan berasal dari?", options: ["A. Sulawesi Utara", "B. Sulawesi Tengah", "C. Sulawesi Selatan", "D. Sulawesi Tenggara"], answer: "C", category: "budaya", difficulty: "medium" },
    { question: "Tari Jaipong berasal dari provinsi?", options: ["A. Jawa Barat", "B. Jawa Tengah", "C. Banten", "D. DKI Jakarta"], answer: "A", category: "budaya", difficulty: "medium" },
    { question: "Angklung adalah alat musik tradisional dari?", options: ["A. Jawa Tengah", "B. Jawa Barat", "C. Banten", "D. Yogyakarta"], answer: "B", category: "budaya", difficulty: "medium" },
    { question: "Tari Kecak berasal dari provinsi?", options: ["A. Jawa Timur", "B. Bali", "C. Nusa Tenggara Barat", "D. Yogyakarta"], answer: "B", category: "budaya", difficulty: "medium" },
    
    // Ekonomi - Easy (2)
    { question: "Provinsi penghasil minyak sawit terbesar di Indonesia adalah?", options: ["A. Riau", "B. Kalimantan Tengah", "C. Sumatera Utara", "D. Jambi"], answer: "A", category: "ekonomi", difficulty: "easy" },
    { question: "Provinsi penghasil kopi terbesar adalah?", options: ["A. Aceh", "B. Sumatera Utara", "C. Sumatera Selatan", "D. Lampung"], answer: "C", category: "ekonomi", difficulty: "easy" },
    
    // Ekonomi - Medium (2)
    { question: "Provinsi penghasil batubara terbesar adalah?", options: ["A. Kalimantan Timur", "B. Kalimantan Selatan", "C. Sumatera Selatan", "D. Riau"], answer: "A", category: "ekonomi", difficulty: "medium" },
    { question: "Provinsi penghasil teh terbesar adalah?", options: ["A. Jawa Barat", "B. Jawa Tengah", "C. Jawa Timur", "D. Sumatera Utara"], answer: "A", category: "ekonomi", difficulty: "medium" },
    
    // Sejarah - Easy (2)
    { question: "Provinsi yang memiliki julukan 'Bumi Sriwijaya' adalah?", options: ["A. Lampung", "B. Bengkulu", "C. Sumatera Selatan", "D. Jambi"], answer: "C", category: "sejarah", difficulty: "easy" },
    { question: "Maluku dikenal sebagai?", options: ["A. Kepulauan Seribu", "B. Kepulauan Rempah", "C. Kepulauan Dewata", "D. Kepulauan Sunda"], answer: "B", category: "sejarah", difficulty: "easy" },
    
    // Sejarah - Medium (2)
    { question: "Kerajaan Majapahit berpusat di provinsi?", options: ["A. Jawa Tengah", "B. Jawa Timur", "C. Yogyakarta", "D. Bali"], answer: "B", category: "sejarah", difficulty: "medium" },
    { question: "Kerajaan Mataram Islam berpusat di?", options: ["A. Jawa Barat", "B. Jawa Tengah", "C. Yogyakarta", "D. Jawa Timur"], answer: "B", category: "sejarah", difficulty: "medium" }
  ],
  
  trueFalse: [
    // Easy
    { question: "Jakarta adalah ibukota Indonesia", answer: true, category: "ibukota", difficulty: "easy" },
    { question: "Bali terletak di Pulau Jawa", answer: false, category: "geografis", difficulty: "easy" },
    { question: "Tari Kecak berasal dari Jawa Tengah", answer: false, category: "budaya", difficulty: "easy" },
    { question: "Batik telah diakui UNESCO sebagai warisan budaya", answer: true, category: "budaya", difficulty: "easy" },
    { question: "Maluku dikenal sebagai Kepulauan Rempah", answer: true, category: "sejarah", difficulty: "easy" },
    { question: "Sumatera adalah pulau terbesar di Indonesia", answer: false, category: "geografis", difficulty: "easy" },
    { question: "Candi Borobudur adalah candi Hindu", answer: false, category: "wisata", difficulty: "easy" },
    { question: "Danau Toba adalah danau vulkanik terbesar di dunia", answer: true, category: "geografis", difficulty: "easy" },
    
    // Medium
    { question: "Sumatera Utara berbatasan dengan Malaysia", answer: true, category: "geografis", difficulty: "medium" },
    { question: "Provinsi Gorontalo terletak di Pulau Sulawesi", answer: true, category: "geografis", difficulty: "medium" },
    { question: "Candi Prambanan adalah candi Buddha", answer: false, category: "wisata", difficulty: "medium" },
    { question: "Kalimantan adalah pulau terbesar di Indonesia", answer: true, category: "geografis", difficulty: "medium" },
    { question: "Komodo hanya ada di Indonesia", answer: true, category: "geografis", difficulty: "medium" },
    { question: "Angklung berasal dari Jawa Tengah", answer: false, category: "budaya", difficulty: "medium" },
    
    // Hard
    { question: "Papua memiliki 2 provinsi", answer: false, category: "geografis", difficulty: "hard" },
    { question: "Indonesia memiliki 34 provinsi", answer: true, category: "geografis", difficulty: "hard" },
    { question: "Puncak Jaya lebih tinggi dari Gunung Kerinci", answer: true, category: "geografis", difficulty: "hard" },
    { question: "Sungai Kapuas adalah sungai terpanjang di Indonesia", answer: true, category: "geografis", difficulty: "hard" }
  ],
  
  fillBlank: [
    // Easy
    { question: "Ibukota provinsi Jawa Barat adalah ___", answer: "bandung", category: "ibukota", difficulty: "easy" },
    { question: "Provinsi yang memiliki Candi Borobudur adalah ___", answer: "jawa tengah", category: "wisata", difficulty: "easy" },
    { question: "Danau terbesar di Indonesia adalah Danau ___", answer: "toba", category: "geografis", difficulty: "easy" },
    { question: "Ibukota Indonesia adalah ___", answer: "jakarta", category: "ibukota", difficulty: "easy" },
    { question: "Pulau terbesar di Indonesia adalah ___", answer: "kalimantan", category: "geografis", difficulty: "easy" },
    
    // Medium
    { question: "Rumah adat Tongkonan berasal dari ___", answer: "sulawesi selatan", category: "budaya", difficulty: "medium" },
    { question: "Ibukota provinsi Nusa Tenggara Timur adalah ___", answer: "kupang", category: "ibukota", difficulty: "medium" },
    { question: "Tari Jaipong berasal dari provinsi ___", answer: "jawa barat", category: "budaya", difficulty: "medium" },
    { question: "Sungai terpanjang di Indonesia adalah Sungai ___", answer: "kapuas", category: "geografis", difficulty: "medium" },
    { question: "Gunung tertinggi di Indonesia adalah Puncak ___", answer: "jaya", category: "geografis", difficulty: "medium" },
    
    // Hard
    { question: "Ibukota provinsi Kalimantan Utara adalah ___", answer: "tanjung selor", category: "ibukota", difficulty: "hard" },
    { question: "Ibukota provinsi Papua Barat adalah ___", answer: "manokwari", category: "ibukota", difficulty: "hard" },
    { question: "Kerajaan Majapahit berpusat di provinsi ___", answer: "jawa timur", category: "sejarah", difficulty: "hard" }
  ]
};

let gameMode = 'classic';
let selectedCategory = 'all';
let selectedDifficulty = 'all';
let currentQuestions = [];
let currentQuestion = 0;
let score = 0;
let lives = 3;
let combo = 1;
let maxCombo = 1;
let timeLeft = 30;
let timer;
let userAnswers = [];
let powerups = { freeze: 2, fifty: 2, skip: 1 };
let usedFifty = false;
let totalPoints = 0;

function selectMode(mode) {
  gameMode = mode;
  document.querySelectorAll('.mode-card').forEach(card => card.classList.remove('selected'));
  event.target.closest('.mode-card').classList.add('selected');
}

async function startQuiz() {
  selectedCategory = document.getElementById('categorySelect').value;
  selectedDifficulty = document.getElementById('difficultySelect').value;
  
  if (gameMode === 'speed') {
    timeLeft = 15;
    lives = 5;
  } else if (gameMode === 'survival') {
    lives = 1;
    timeLeft = 45;
  } else if (gameMode === 'challenge') {
    timeLeft = 20;
    lives = 2;
    selectedDifficulty = 'hard';
  }
  
  document.getElementById('menuSelection').style.display = 'none';
  document.getElementById('quiz').style.display = 'block';
  
  await generateQuestions();
  loadQuestion();
}

function backToMenu() {
  clearInterval(timer);
  document.getElementById('quiz').style.display = 'none';
  document.getElementById('menuSelection').style.display = 'block';
  resetGame();
}

function resetGame() {
  currentQuestion = 0;
  score = 0;
  lives = 3;
  combo = 1;
  maxCombo = 1;
  totalPoints = 0;
  powerups = { freeze: 2, fifty: 2, skip: 1 };
}

async function generateQuestions() {
  try {
    const diff = selectedDifficulty === 'all' ? 'all' : selectedDifficulty === 'easy' ? 'mudah' : selectedDifficulty === 'medium' ? 'sedang' : 'sulit';
    const response = await fetch(`../../api/kuis/get-questions.php?difficulty=${diff}&limit=15`);
    
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    
    const result = await response.json();
    console.log('API Response:', result);
    
    if (result.success && result.data && result.data.length > 0) {
      currentQuestions = result.data.map(q => {
        try {
          if (!q.options || q.options.length === 0) {
            console.warn('Question has no options:', q);
            return null;
          }
          
          if (q.question_type === 'multiple_choice') {
            const correctIndex = q.options.findIndex(o => o.is_correct);
            if (correctIndex === -1) {
              console.warn('No correct answer found:', q);
              return null;
            }
            return {
              question: q.question_text,
              options: q.options.map((opt, idx) => String.fromCharCode(65 + idx) + '. ' + opt.text),
              answer: String.fromCharCode(65 + correctIndex),
              type: 'multipleChoice',
              difficulty: q.difficulty
            };
          } else if (q.question_type === 'true_false') {
            const correctAnswer = q.options.find(o => o.is_correct);
            if (!correctAnswer) {
              console.warn('No correct answer found:', q);
              return null;
            }
            return {
              question: q.question_text,
              answer: correctAnswer.text === 'Benar',
              type: 'trueFalse',
              difficulty: q.difficulty
            };
          } else if (q.question_type === 'fill_blank') {
            if (!q.options[0] || !q.options[0].text) {
              console.warn('Fill blank has no answer:', q);
              return null;
            }
            return {
              question: q.question_text,
              answer: q.options[0].text.toLowerCase(),
              type: 'fillBlank',
              difficulty: q.difficulty
            };
          }
          return null;
        } catch (err) {
          console.error('Error processing question:', q, err);
          return null;
        }
      }).filter(q => q !== null);
      
      if (currentQuestions.length > 0) {
        userAnswers = Array(currentQuestions.length).fill(null);
        return;
      }
    }
    
    throw new Error('No questions available');
  } catch (error) {
    console.error('Error loading questions:', error);
    alert('Gagal memuat soal dari database. Pastikan database sudah terisi data quiz.\n\nError: ' + error.message);
    window.location.href = '../../index.html';
  }
}

function shuffleArray(array) {
  const newArray = [...array];
  for (let i = newArray.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [newArray[i], newArray[j]] = [newArray[j], newArray[i]];
  }
  return newArray;
}

function showCustomConfirm(message, onConfirm) {
  const modal = document.createElement('div');
  modal.className = 'custom-confirm-modal';
  modal.innerHTML = `
    <div class="custom-confirm-content">
      <div class="confirm-icon">⚠️</div>
      <h3>Konfirmasi</h3>
      <p>${message}</p>
      <div class="confirm-buttons">
        <button class="confirm-btn cancel-btn" onclick="this.closest('.custom-confirm-modal').remove()"><i class="fas fa-times"></i> Batal</button>
        <button class="confirm-btn ok-btn" onclick="this.closest('.custom-confirm-modal').remove(); (${onConfirm})()"><i class="fas fa-check"></i> Ya, Keluar</button>
      </div>
    </div>
  `;
  document.body.appendChild(modal);
  setTimeout(() => modal.classList.add('show'), 10);
}

function returnToHome() {
  showCustomConfirm('Apakah Anda yakin ingin kembali ke beranda? Progress kuis akan hilang.', function() {
    window.location.href = '../../index.html';
  });
}

function startTimer() {
  clearInterval(timer);
  const baseTime = gameMode === 'speed' ? 15 : gameMode === 'survival' ? 45 : gameMode === 'challenge' ? 20 : 30;
  timeLeft = baseTime;
  updateTimerDisplay();
  
  timer = setInterval(() => {
    timeLeft--;
    updateTimerDisplay();
    
    if (timeLeft <= 0) {
      clearInterval(timer);
      loseLife();
      showResultMessage("⏰ Waktu Habis!", false);
      setTimeout(nextQuestion, 1500);
    }
  }, 1000);
}

function updateTimerDisplay() {
  const timeEl = document.getElementById('time');
  const timerBar = document.getElementById('timerBar');
  timeEl.textContent = timeLeft;
  
  if (timeLeft <= 5) {
    timerBar.classList.add('timer-warning');
  } else {
    timerBar.classList.remove('timer-warning');
  }
}

function loseLife() {
  lives--;
  combo = 1;
  updateStats();
  
  if (lives <= 0) {
    clearInterval(timer);
    setTimeout(() => showFinalResult(), 500);
  }
}

function updateStats() {
  document.getElementById('scoreDisplay').textContent = totalPoints;
  document.getElementById('comboDisplay').textContent = 'x' + combo;
  
  const maxLives = gameMode === 'speed' ? 5 : gameMode === 'survival' ? 1 : gameMode === 'challenge' ? 2 : 3;
  const hearts = '❤️'.repeat(lives) + '🖤'.repeat(maxLives - lives);
  document.getElementById('livesDisplay').textContent = hearts;
  
  if (combo > 1) {
    document.getElementById('comboDisplay').classList.add('combo-active');
  } else {
    document.getElementById('comboDisplay').classList.remove('combo-active');
  }
}

function usePowerup(type) {
  if (powerups[type] <= 0) return;
  
  powerups[type]--;
  document.getElementById(type + 'Count').textContent = powerups[type];
  
  if (powerups[type] === 0) {
    document.getElementById(type + 'Btn').classList.add('disabled');
  }
  
  if (type === 'freeze') {
    timeLeft += 10;
    updateTimerDisplay();
    showAchievement('⏸️ Time Freeze +10s!');
  } else if (type === 'fifty') {
    useFiftyFifty();
  } else if (type === 'skip') {
    showAchievement('⏭️ Question Skipped!');
    clearInterval(timer);
    currentQuestion++;
    setTimeout(loadQuestion, 500);
  }
}

function useFiftyFifty() {
  const q = currentQuestions[currentQuestion];
  if (q.type === 'multipleChoice') {
    const options = document.querySelectorAll('.options label');
    const correctAnswer = q.answer[0];
    let removed = 0;
    
    options.forEach(opt => {
      const input = opt.querySelector('input');
      if (input.value !== correctAnswer && removed < 2) {
        opt.style.opacity = '0.3';
        opt.style.pointerEvents = 'none';
        removed++;
      }
    });
    
    usedFifty = true;
    showAchievement('🎯 50:50 Activated!');
  }
}

function showAchievement(text) {
  const popup = document.getElementById('achievementPopup');
  document.getElementById('achievementText').textContent = text;
  popup.classList.add('show');
  
  setTimeout(() => {
    popup.classList.remove('show');
  }, 2000);
}

function updateProgressBar() {
  const progress = ((currentQuestion) / currentQuestions.length) * 100;
  document.getElementById('progressBar').style.width = `${progress}%`;
}

function loadQuestion() {
  if (lives <= 0 || currentQuestion >= currentQuestions.length) {
    showFinalResult();
    return;
  }
  
  usedFifty = false;
  const q = currentQuestions[currentQuestion];
  document.getElementById('question').textContent = `${currentQuestion + 1}. ${q.question}`;
  document.getElementById('levelDisplay').textContent = currentQuestion + 1;
  
  const optionsContainer = document.getElementById('options');
  
  if (q.type === 'multipleChoice') {
    optionsContainer.innerHTML = q.options.map((opt, index) => {
      return `<label class="option-label"><input type="radio" name="answer" value="${opt[0]}"> ${opt}</label>`;
    }).join('');
  } else if (q.type === 'trueFalse') {
    optionsContainer.innerHTML = `
      <label class="option-label"><input type="radio" name="answer" value="true"> ✅ Benar</label>
      <label class="option-label"><input type="radio" name="answer" value="false"> ❌ Salah</label>
    `;
  } else if (q.type === 'fillBlank') {
    optionsContainer.innerHTML = `
      <input type="text" id="fillAnswer" class="fill-input" placeholder="Ketik jawaban Anda...">
    `;
  }
  
  document.getElementById('result').textContent = '';
  document.getElementById('result').className = '';
  
  startTimer();
  updateProgressBar();
  updateStats();
}

function showResultMessage(message, isCorrect) {
  const resultEl = document.getElementById('result');
  resultEl.textContent = message;
  resultEl.className = isCorrect ? 'correct' : 'wrong';
}

function checkAnswer() {
  const q = currentQuestions[currentQuestion];
  let userAnswer = null;
  let isCorrect = false;
  
  if (q.type === 'multipleChoice') {
    const selected = document.querySelector('input[name="answer"]:checked');
    if (!selected) return null;
    userAnswer = selected.value;
    isCorrect = userAnswer === q.answer[0];
  } else if (q.type === 'trueFalse') {
    const selected = document.querySelector('input[name="answer"]:checked');
    if (!selected) return null;
    userAnswer = selected.value === 'true';
    isCorrect = userAnswer === q.answer;
  } else if (q.type === 'fillBlank') {
    const input = document.getElementById('fillAnswer');
    if (!input || !input.value.trim()) return null;
    userAnswer = input.value.trim().toLowerCase();
    isCorrect = userAnswer === q.answer.toLowerCase();
  }
  
  return { userAnswer, isCorrect };
}

function nextQuestion() {
  const result = checkAnswer();
  
  if (!result) {
    loseLife();
    showResultMessage("❌ Tidak ada jawaban!", false);
  } else {
    userAnswers[currentQuestion] = result.userAnswer;
    
    if (result.isCorrect) {
      score++;
      const basePoints = gameMode === 'challenge' ? 200 : 100;
      const points = basePoints * combo + (timeLeft * 2);
      totalPoints += points;
      combo++;
      if (combo > maxCombo) maxCombo = combo;
      
      showResultMessage(`✅ Benar! +${points} pts`, true);
      
      if (combo === 3) showAchievement('🔥 Combo x3!');
      if (combo === 5) showAchievement('⚡ Combo x5! Amazing!');
      if (combo === 10) showAchievement('💥 Combo x10! Legendary!');
    } else {
      loseLife();
      const q = currentQuestions[currentQuestion];
      const correctAns = q.type === 'trueFalse' ? (q.answer ? 'Benar' : 'Salah') : q.answer;
      showResultMessage(`❌ Salah! Jawaban: ${correctAns}`, false);
    }
  }
  
  clearInterval(timer);
  currentQuestion++;
  
  setTimeout(() => {
    if (lives > 0 && currentQuestion < currentQuestions.length) {
      loadQuestion();
    } else {
      showFinalResult();
    }
  }, 1500);
}

async function showFinalResult() {
  const percentage = Math.round((score / currentQuestions.length) * 100);
  let rank = "";
  let rankIcon = "";
  
  if (totalPoints >= 3000) { rank = "LEGEND"; rankIcon = "👑"; }
  else if (totalPoints >= 2000) { rank = "MASTER"; rankIcon = "💎"; }
  else if (totalPoints >= 1500) { rank = "EXPERT"; rankIcon = "⭐"; }
  else if (totalPoints >= 1000) { rank = "PRO"; rankIcon = "🎯"; }
  else { rank = "ROOKIE"; rankIcon = "🎮"; }
  
  try {
    await fetch('../../api/game/save-score.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ game_id: 3, score: totalPoints, time_taken: 0, completed: true })
    });
  } catch (error) {
    console.log('Score not saved');
  }
  
  document.getElementById('quiz').innerHTML = `
    <div class="quiz-complete">
      <h2><i class="fas fa-trophy"></i> GAME OVER</h2>
      <div class="rank-badge">${rankIcon} ${rank}</div>
      <div class="final-score">${totalPoints} <span>POINTS</span></div>
      
      <div class="stats-grid">
        <div class="stat-box">
          <div class="stat-icon">✅</div>
          <div class="stat-number">${score}</div>
          <div class="stat-name">Correct</div>
        </div>
        <div class="stat-box">
          <div class="stat-icon">❌</div>
          <div class="stat-number">${currentQuestions.length - score}</div>
          <div class="stat-name">Wrong</div>
        </div>
        <div class="stat-box">
          <div class="stat-icon">🔥</div>
          <div class="stat-number">x${maxCombo}</div>
          <div class="stat-name">Max Combo</div>
        </div>
        <div class="stat-box">
          <div class="stat-icon">📊</div>
          <div class="stat-number">${percentage}%</div>
          <div class="stat-name">Accuracy</div>
        </div>
      </div>
      
      <div class="achievements">
        <h3>🏆 Achievements</h3>
        <div class="achievement-list">
          ${score >= 10 ? '<span class="badge earned">🎯 Sharpshooter</span>' : '<span class="badge locked">🔒 Sharpshooter</span>'}
          ${maxCombo >= 5 ? '<span class="badge earned">🔥 Combo Master</span>' : '<span class="badge locked">🔒 Combo Master</span>'}
          ${percentage === 100 ? '<span class="badge earned">💯 Perfect Score</span>' : '<span class="badge locked">🔒 Perfect Score</span>'}
          ${lives > 0 ? '<span class="badge earned">❤️ Survivor</span>' : '<span class="badge locked">🔒 Survivor</span>'}
        </div>
      </div>
      
      <div class="button-group">
        <button class="home-btn" onclick="returnToHome()"><i class="fas fa-home"></i> Home</button>
        <button class="next-btn" onclick="location.reload()"><i class="fas fa-redo"></i> Play Again</button>
      </div>
    </div>
  `;
}
