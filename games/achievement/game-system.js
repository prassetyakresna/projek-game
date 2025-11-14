// Game System - Sistem manajemen game global
class GameSystem {
  constructor() {
    this.storage = window.localStorage;
    this.achievements = this.loadAchievements();
    this.stats = this.loadStats();
  }

  // Local Storage Management
  saveScore(gameName, score, level = 1) {
    const key = `highscore_${gameName}_${level}`;
    const current = this.storage.getItem(key) || 0;
    if (score > current) {
      this.storage.setItem(key, score);
      return true;
    }
    return false;
  }

  getHighScore(gameName, level = 1) {
    return parseInt(this.storage.getItem(`highscore_${gameName}_${level}`)) || 0;
  }

  // Stats Management
  loadStats() {
    const stats = this.storage.getItem('gameStats');
    return stats ? JSON.parse(stats) : {
      totalGamesPlayed: 0,
      totalScore: 0,
      totalTime: 0,
      gamesCompleted: 0
    };
  }

  saveStats() {
    this.storage.setItem('gameStats', JSON.stringify(this.stats));
  }

  updateStats(gameData) {
    this.stats.totalGamesPlayed++;
    this.stats.totalScore += gameData.score || 0;
    this.stats.totalTime += gameData.time || 0;
    if (gameData.completed) this.stats.gamesCompleted++;
    this.saveStats();
    this.checkAchievements();
  }

  // Achievement System
  loadAchievements() {
    const saved = this.storage.getItem('achievements');
    return saved ? JSON.parse(saved) : {
      firstWin: false,
      speedster: false,
      perfectScore: false,
      dedicated: false,
      master: false
    };
  }

  saveAchievements() {
    this.storage.setItem('achievements', JSON.stringify(this.achievements));
  }

  unlockAchievement(name) {
    if (!this.achievements[name]) {
      this.achievements[name] = true;
      this.saveAchievements();
      this.showAchievementNotification(name);
      return true;
    }
    return false;
  }

  checkAchievements() {
    if (this.stats.gamesCompleted >= 1) this.unlockAchievement('firstWin');
    if (this.stats.gamesCompleted >= 10) this.unlockAchievement('dedicated');
    if (this.stats.gamesCompleted >= 50) this.unlockAchievement('master');
  }

  showAchievementNotification(name) {
    const messages = {
      firstWin: '🏆 Kemenangan Pertama!',
      speedster: '⚡ Kilat! Selesai dalam waktu singkat!',
      perfectScore: '💯 Skor Sempurna!',
      dedicated: '🎯 Pemain Setia! 10 game selesai!',
      master: '👑 Master! 50 game selesai!'
    };
    
    this.showNotification(messages[name] || 'Achievement Unlocked!', 'achievement');
  }

  // Notification System
  showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `game-notification ${type}`;
    notification.innerHTML = `
      <div class="notification-content">
        <span class="notification-icon">${type === 'achievement' ? '🏆' : 'ℹ️'}</span>
        <span class="notification-text">${message}</span>
      </div>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.classList.add('show'), 100);
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => notification.remove(), 300);
    }, 3000);
  }

  // Sound System
  playSound(type) {
    const sounds = {
      click: () => this.beep(200, 100, 0.1),
      success: () => this.beep(400, 200, 0.15),
      error: () => this.beep(100, 300, 0.15),
      win: () => {
        this.beep(400, 100, 0.1);
        setTimeout(() => this.beep(500, 100, 0.1), 100);
        setTimeout(() => this.beep(600, 200, 0.15), 200);
      }
    };
    
    if (sounds[type]) sounds[type]();
  }

  beep(freq, duration, volume) {
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    oscillator.frequency.value = freq;
    oscillator.type = 'sine';
    gainNode.gain.value = volume;
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + duration / 1000);
  }
}

// Initialize global game system
const gameSystem = new GameSystem();
