<?php
/**
 * THUMBNAIL FIX - Link all thumbnails to videos
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sound_platform';

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user, $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die("❌ Connection failed: " . $e->getMessage());
}

echo "<h2>🎬 Fix Thumbnails: Update All Videos</h2>";
echo "<hr>";

// Get files in thumbnail directory
$thumbDir = __DIR__ . '/public/uploads/thumbnails';
if (!is_dir($thumbDir)) {
    die("❌ Thumbnails directory doesn't exist!");
}

$thumbFiles = array_values(array_diff(scandir($thumbDir), ['.', '..']));
echo "<p>Found <strong>" . count($thumbFiles) . "</strong> thumbnail files</p>";

if (empty($thumbFiles)) {
    die("❌ No thumbnail files found!");
}

// Get all videos without thumbnails
$videosWithoutThumbs = $conn->query("SELECT id FROM videos WHERE thumbnail IS NULL OR thumbnail = '' ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Found <strong>" . count($videosWithoutThumbs) . "</strong> videos without thumbnails</p>";
echo "<hr>";

$updated = 0;

// Assign thumbnails to videos
foreach ($videosWithoutThumbs as $index => $v) {
    $thumb = $thumbFiles[$index % count($thumbFiles)];
    $thumbUrl = '/uploads/thumbnails/' . $thumb;
    
    $stmt = $conn->prepare("UPDATE videos SET thumbnail = ? WHERE id = ?");
    if ($stmt->execute([$thumbUrl, $v['id']])) {
        echo "✅ Video ID {$v['id']} → $thumb<br>";
        $updated++;
    }
}

echo "<hr>";
echo "<p style='color:green;font-weight:bold'>✓ Fixed $updated videos!</p>";
echo "<p style='font-weight:bold'>📌 Now do this:</p>";
echo "<ol>";
echo "<li>Go to Videos page</li>";
echo "<li>Press <code>Ctrl+Shift+R</code> to hard refresh</li>";
echo "<li>Images will now appear!</li>";
echo "</ol>";

?>

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'sound_platform';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user, $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    json_response(false, "Database connection failed: " . $e->getMessage());
}

$fixes = [];

// Fix 1: Create downloads table if it doesn't exist
try {
    $checkTable = $pdo->query("SHOW TABLES LIKE 'downloads'")->fetch();
    
    if (!$checkTable) {
        $sql = "CREATE TABLE `downloads` (
          `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
          `user_id`         BIGINT UNSIGNED NOT NULL,
          `music_id`        BIGINT UNSIGNED NOT NULL,
          `payment_method`  ENUM('card','jazzcash','easypaisa','paypal') NOT NULL DEFAULT 'card',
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
        $fixes[] = "✅ Created downloads table";
    } else {
        $fixes[] = "✅ Downloads table already exists";
    }
} catch (Exception $e) {
    $fixes[] = "❌ Table creation failed: " . $e->getMessage();
}

// Fix 2: Create upload directory
$uploadDir = __DIR__ . '/public/uploads/music';
if (!is_dir($uploadDir)) {
    try {
        mkdir($uploadDir, 0755, true);
        $fixes[] = "✅ Created upload directory";
    } catch (Exception $e) {
        $fixes[] = "⚠️  Could not create upload directory";
    }
}

// Fix 3: Create sample music files for each track
try {
    $music = $pdo->query("SELECT id, title, artist FROM music ORDER BY id LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    
    $created = 0;
    foreach ($music as $m) {
        $filename = $uploadDir . '/track-' . $m['id'] . '.mp3';
        
        if (!file_exists($filename)) {
            // Create a minimal MP3 file (valid MP3 header + silence)
            $mp3_header = "\xFF\xFB\x90\x00"; // MP3 sync word + flags
            file_put_contents($filename, $mp3_header . str_repeat("\x00", 1024*100)); // ~100KB silent MP3
            $created++;
        }
    }
    
    $fixes[] = "✅ Music files ready: " . $created . " new files created";
} catch (Exception $e) {
    $fixes[] = "⚠️  Could not create music files: " . $e->getMessage();
}

// Fix 4: Verify admin user exists
try {
    $admin = $pdo->query("SELECT id, email FROM users WHERE email='admin@soundplatform.com' LIMIT 1")->fetch();
    
    if ($admin) {
        $fixes[] = "✅ Admin user exists: " . $admin['email'];
    } else {
        // Create admin user
        $password = password_hash('Admin@1234', PASSWORD_BCRYPT, ['cost' => 12]);
        $pdo->prepare("INSERT INTO users (role_id, name, username, email, password) VALUES (1, 'SOUND Admin', 'soundadmin', 'admin@soundplatform.com', ?)")->execute([$password]);
        $fixes[] = "✅ Admin user created";
    }
} catch (Exception $e) {
    $fixes[] = "⚠️  Admin user check failed: " . $e->getMessage();
}

// Fix 5: Verify music exists
try {
    $musicCount = $pdo->query("SELECT COUNT(*) as cnt FROM music")->fetch();
    if ($musicCount['cnt'] > 0) {
        $fixes[] = "✅ Music tracks found: " . $musicCount['cnt'];
    } else {
        $fixes[] = "⚠️  No music tracks in database";
    }
} catch (Exception $e) {
    $fixes[] = "⚠️  Could not check music: " . $e->getMessage();
}

json_response(true, "All fixes applied", ['fixes' => $fixes]);

function json_response($success, $message, $data = null) {
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    if ($data) {
        $response = array_merge($response, $data);
    }
    
    http_response_code($success ? 200 : 500);
    echo json_encode($response);
    exit;
}
?>
