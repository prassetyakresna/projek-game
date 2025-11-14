// Game Tracker untuk save score otomatis
class GameTracker {
  constructor(gameId, gameName) {
    this.gameId = gameId;
    this.gameName = gameName;
    this.startTime = Date.now();
    this.saved = false;
  }

  async saveScore(score, completed = true) {
    if (this.saved) return null;
    this.saved = true;
    
    const timeTaken = Math.floor((Date.now() - this.startTime) / 1000);
    
    try {
      const response = await fetch('../../api/game/save-score.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          game_id: this.gameId,
          score: score,
          time_taken: timeTaken,
          completed: completed
        })
      });
      
      const result = await response.json();
      
      if (result.success) {
        console.log('Score saved:', result.data);
        return result.data;
      } else {
        console.log('Score not saved:', result.message);
        return null;
      }
    } catch (error) {
      console.log('Error saving score:', error);
      return null;
    }
  }
}

const GAME_IDS = {
  'memory-match': 1,
  'province-puzzle': 2,
  'quick-quiz': 3,
  'speed-match': 4,
  'speed-type': 5,
  'word-scramble': 6
};
