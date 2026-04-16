<?php
/**
 * DEBUG SCRIPT - Test Download System
 */

// Database Configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sound_platform';

echo "<h2>🔍 SOUND Platform - Debug Report</h2>";
echo "<hr>";

// 1. Check Database Connection
echo "<h3>1️⃣ Database Connection</h3>";
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user, $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✅ Connected to: $db<br>";
} catch (Exception $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// 2. Check if downloads table exists
echo "<h3>2️⃣ Downloads Table Check</h3>";
try {
    $result = $pdo->query("SHOW TABLES LIKE 'downloads'")->fetch();
    if ($result) {
        echo "✅ Downloads table EXISTS<br>";
        
        // Show table structure
        $columns = $pdo->query("DESCRIBE downloads")->fetchAll();
        echo "<br><strong>Columns:</strong><pre>";
        foreach ($columns as $col) {
            echo "  - {$col['Field']} ({$col['Type']})\n";
        }
        echo "</pre>";
    } else {
        echo "❌ Downloads table DOES NOT EXIST - Creating it now...<br>";
        
        // Create the table
        $sql = "CREATE TABLE `downloads` (
          `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
          `user_id`         BIGINT UNSIGNED NOT NULL,
          `music_id`        BIGINT UNSIGNED NOT NULL,
          `payment_method`  ENUM('card','jazzcash','easypaisa','paypal') NOT NULL,
          `amount`          DECIMAL(10,2)   NOT NULL DEFAULT 99.00,
          `status`          ENUM('pending','completed','failed','refunded') NOT NULL DEFAULT 'completed',
          `transaction_id`  VARCHAR(255)    NULL,
          `downloaded_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `created_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_user` (`user_id`),
          KEY `idx_music` (`music_id`),
          KEY `idx_status` (`status`),
          CONSTRAINT `fk_downloads_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
          CONSTRAINT `fk_downloads_music` FOREIGN KEY (`music_id`) REFERENCES `music`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        echo "✅ Downloads table CREATED successfully!<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 3. Check users table
echo "<h3>3️⃣ Users Table Check</h3>";
try {
    $users = $pdo->query("SELECT COUNT(*) as cnt FROM users")->fetch();
    echo "✅ Users in database: " . $users['cnt'] . "<br>";
    
    // List users
    $userList = $pdo->query("SELECT id, email, role_id FROM users LIMIT 10")->fetchAll();
    foreach ($userList as $u) {
        echo "  - ID: {$u['id']}, Email: {$u['email']}, Role: {$u['role_id']}<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 4. Check music table
echo "<h3>4️⃣ Music Table Check</h3>";
try {
    $music = $pdo->query("SELECT COUNT(*) as cnt FROM music")->fetch();
    echo "✅ Music tracks in database: " . $music['cnt'] . "<br>";
    
    // List a few
    $musicList = $pdo->query("SELECT id, title, artist FROM music LIMIT 5")->fetchAll();
    foreach ($musicList as $m) {
        echo "  - ID: {$m['id']}, Title: {$m['title']}, Artist: {$m['artist']}<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 5. Check music files
echo "<h3>5️⃣ Music Files Check</h3>";
$uploadPath = __DIR__ . '/public/uploads/music';
if (is_dir($uploadPath)) {
    $files = array_diff(scandir($uploadPath), ['.', '..']);
    if (count($files) > 0) {
        echo "✅ Music files found: " . count($files) . "<br>";
        foreach (array_slice($files, 0, 10) as $f) {
            echo "  - $f<br>";
        }
    } else {
        echo "⚠️  No music files in uploads folder - users won't be able to download<br>";
    }
} else {
    echo "❌ Music upload folder doesn't exist<br>";
}

// 6. API Functions Check
echo "<h3>6️⃣ API Functions Check</h3>";
if (function_exists('downloadCreate')) {
    echo "✅ downloadCreate() function exists<br>";
} else {
    echo "❌ downloadCreate() function NOT found<br>";
}

if (function_exists('downloadList')) {
    echo "✅ downloadList() function exists<br>";
} else {
    echo "❌ downloadList() function NOT found<br>";
}

// 7. Test Download Record Insert
echo "<h3>7️⃣ Test Insert Download Record</h3>";
try {
    // Get a test user and music
    $testUser = $pdo->query("SELECT id FROM users LIMIT 1")->fetch();
    $testMusic = $pdo->query("SELECT id FROM music LIMIT 1")->fetch();
    
    if ($testUser && $testMusic) {
        $stmt = $pdo->prepare("INSERT INTO downloads (user_id, music_id, payment_method, amount, status) VALUES (?,?,?,?,?)");
        $stmt->execute([$testUser['id'], $testMusic['id'], 'card', 99.00, 'completed']);
        echo "✅ Test download record inserted successfully<br>";
        echo "  - User ID: {$testUser['id']}<br>";
        echo "  - Music ID: {$testMusic['id']}<br>";
    }
} catch (Exception $e) {
    echo "⚠️  Could not insert test record: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>✅ Debug Complete!</h3>";
echo "<p>If any ❌ items are shown above, that's the issue. Otherwise, the download system is ready to use.</p>";
echo "<p><a href='#music' onclick='location.href=\"/#music\"'>Go to Music Library</a></p>";
?>
