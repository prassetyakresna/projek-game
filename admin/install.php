<?php
/**
 * Dashboard Installation Script
 * Run this file once to setup dashboard tables and sample data
 */

// Prevent direct access after installation
if (file_exists(__DIR__ . '/.installed')) {
    die('Dashboard already installed. Delete .installed file to reinstall.');
}

require_once 'includes/config.php';

$errors = [];
$success = [];

// Function to execute SQL file
function executeSQLFile($pdo, $filename) {
    global $errors, $success;
    
    if (!file_exists($filename)) {
        $errors[] = "File not found: $filename";
        return false;
    }
    
    $sql = file_get_contents($filename);
    
    try {
        // Split SQL by semicolon and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (empty($statement) || strpos($statement, '--') === 0) {
                continue;
            }
            
            $pdo->exec($statement);
        }
        
        $success[] = "Successfully executed: $filename";
        return true;
    } catch (PDOException $e) {
        $errors[] = "Error executing $filename: " . $e->getMessage();
        return false;
    }
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'install') {
        // Execute SQL file
        $sqlFile = __DIR__ . '/../database/dashboard_tables.sql';
        
        if (executeSQLFile($pdo, $sqlFile)) {
            // Create .installed file
            file_put_contents(__DIR__ . '/.installed', date('Y-m-d H:i:s'));
            $success[] = "Dashboard installed successfully!";
            $success[] = "You can now access the dashboard.";
        }
    }
}

// Check database connection
try {
    $pdo->query("SELECT 1");
    $dbConnected = true;
} catch (Exception $e) {
    $dbConnected = false;
    $errors[] = "Database connection failed: " . $e->getMessage();
}

// Check if tables exist
$tablesExist = false;
if ($dbConnected) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'games'");
        $tablesExist = $stmt->rowCount() > 0;
    } catch (Exception $e) {
        $tablesExist = false;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Installation</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a3a1a 0%, #2d5a2d 50%, #3d6a3d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .container {
            max-width: 600px;
            width: 100%;
            background: rgba(34, 60, 34, 0.95);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(139, 195, 74, 0.4);
        }
        
        h1 {
            color: #c5e1a5;
            margin-bottom: 1rem;
            text-align: center;
            font-size: 2rem;
        }
        
        .subtitle {
            color: #aed581;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .status {
            margin-bottom: 2rem;
        }
        
        .status-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(26, 58, 26, 0.5);
            border-radius: 8px;
            margin-bottom: 0.5rem;
            border: 1px solid rgba(139, 195, 74, 0.2);
        }
        
        .status-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .status-icon.success {
            background: rgba(124, 179, 66, 0.2);
            color: #7cb342;
        }
        
        .status-icon.error {
            background: rgba(211, 47, 47, 0.2);
            color: #d32f2f;
        }
        
        .status-text {
            flex: 1;
            color: #c5e1a5;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: rgba(124, 179, 66, 0.2);
            border: 1px solid #7cb342;
            color: #c5e1a5;
        }
        
        .alert-error {
            background: rgba(211, 47, 47, 0.2);
            border: 1px solid #d32f2f;
            color: #ffcdd2;
        }
        
        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #558b2f, #689f38);
            color: white;
            box-shadow: 0 4px 12px rgba(85, 139, 47, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(85, 139, 47, 0.6);
        }
        
        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .btn-secondary {
            background: rgba(139, 195, 74, 0.2);
            color: #c5e1a5;
            border: 1px solid rgba(139, 195, 74, 0.4);
            margin-top: 1rem;
        }
        
        .btn-secondary:hover {
            background: rgba(139, 195, 74, 0.3);
        }
        
        .info-box {
            background: rgba(2, 136, 209, 0.1);
            border: 1px solid rgba(2, 136, 209, 0.3);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 2rem;
            color: #aed581;
        }
        
        .info-box h3 {
            color: #c5e1a5;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        
        .info-box ul {
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }
        
        .info-box li {
            margin-bottom: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎮 Dashboard Installation</h1>
        <p class="subtitle">Game Edukasi Provinsi Indonesia</p>
        
        <?php if (!empty($success)): ?>
            <?php foreach ($success as $msg): ?>
                <div class="alert alert-success">✅ <?= htmlspecialchars($msg) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="status">
            <div class="status-item">
                <div class="status-icon <?= $dbConnected ? 'success' : 'error' ?>">
                    <?= $dbConnected ? '✓' : '✗' ?>
                </div>
                <div class="status-text">
                    <strong>Database Connection</strong><br>
                    <?= $dbConnected ? 'Connected successfully' : 'Connection failed' ?>
                </div>
            </div>
            
            <div class="status-item">
                <div class="status-icon <?= $tablesExist ? 'success' : 'error' ?>">
                    <?= $tablesExist ? '✓' : '✗' ?>
                </div>
                <div class="status-text">
                    <strong>Database Tables</strong><br>
                    <?= $tablesExist ? 'Tables already exist' : 'Tables need to be created' ?>
                </div>
            </div>
        </div>
        
        <?php if (!$tablesExist && $dbConnected): ?>
            <div class="info-box">
                <h3>📋 Installation will:</h3>
                <ul>
                    <li>Create all required database tables</li>
                    <li>Insert sample data for testing</li>
                    <li>Setup dashboard views</li>
                    <li>Configure initial settings</li>
                </ul>
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="install">
                <button type="submit" class="btn btn-primary">
                    🚀 Install Dashboard
                </button>
            </form>
        <?php elseif ($tablesExist): ?>
            <div class="alert alert-success">
                ✅ Dashboard is already installed!
            </div>
            <a href="index.php" class="btn btn-primary" style="display: block; text-align: center; text-decoration: none;">
                📊 Go to Dashboard
            </a>
        <?php else: ?>
            <div class="alert alert-error">
                ❌ Please fix database connection first.
            </div>
            <div class="info-box">
                <h3>🔧 Configuration:</h3>
                <p>Edit <code>includes/config.php</code> with your database credentials:</p>
                <ul>
                    <li>DB_HOST: <?= DB_HOST ?></li>
                    <li>DB_NAME: <?= DB_NAME ?></li>
                    <li>DB_USER: <?= DB_USER ?></li>
                </ul>
            </div>
        <?php endif; ?>
        
        <button onclick="location.reload()" class="btn btn-secondary">
            🔄 Refresh Status
        </button>
    </div>
</body>
</html>
