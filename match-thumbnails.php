<?php
/**
 * Fix Newly Uploaded Videos - Match files to database records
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

echo "<h2>🔧 Fix: Match Uploaded Thumbnails to Videos</h2>";
echo "<hr>";

// Get all videos
$videos = $conn->query("SELECT id, title, thumbnail FROM videos ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$thumbDir = __DIR__ . '/public/uploads/thumbnails';
$thumbFiles = array_diff(scandir($thumbDir), ['.', '..']);

$imageDir = __DIR__ . '/public/uploads/images';
$imageFiles = array_diff(scandir($imageDir), ['.', '..']);

echo "<p>Found " . count($thumbFiles) . " thumbnail files and " . count($imageFiles) . " images</p>";
echo "<hr>";

$updated = 0;

foreach ($videos as $v) {
    if (empty($v['thumbnail'])) {
        // Video has no thumbnail - assign one
        if (!empty($thumbFiles)) {
            // Use next unused thumbnail
            $thumb = array_shift($thumbFiles);
            $thumbUrl = '/uploads/thumbnails/' . $thumb;
            
            $stmt = $conn->prepare("UPDATE videos SET thumbnail = ? WHERE id = ?");
            if ($stmt->execute([$thumbUrl, $v['id']])) {
                echo "✅ Video {$v['id']}: Assigned $thumb<br>";
                $updated++;
            }
        } else if (!empty($imageFiles)) {
            // Use images if no more thumbnails
            $img = array_shift($imageFiles);
            $imgUrl = '/uploads/images/' . $img;
            
            $stmt = $conn->prepare("UPDATE videos SET thumbnail = ? WHERE id = ?");
            if ($stmt->execute([$imgUrl, $v['id']])) {
                echo "✅ Video {$v['id']}: Assigned image $img<br>";
                $updated++;
            }
        }
    } else {
        echo "✓ Video {$v['id']}: Already has thumbnail<br>";
    }
}

echo "<hr>";
echo "<p style='color:green;font-weight:bold'>✓ Updated $updated videos</p>";
echo "<p><strong>Next:</strong> Refresh your browser with Ctrl+Shift+R and go to Videos page</p>";

?>
