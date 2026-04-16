<?php
/**
 * FINAL FIX - Update ALL thumbnails in database
 * This script will ensure every video and music has a thumbnail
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

echo "<h2>🎬 FINAL FIX: Update All Thumbnails</h2>";
echo "<hr>";

// Available images
$images = [
    '/uploads/images/07021045a85cdbafde74ea9883f22d25.jpg',
    '/uploads/images/575d7c098e0eff68a8d433d5bd8f8799.jpg',
    '/uploads/images/656a2004b7e40a6f59bd3c059f828b89.jpg',
    '/uploads/images/65a44bd9cd0000178c0f071b8e7513ea.jpg',
    '/uploads/images/711eed3b4f40f4751d0f0d802fdaed52.jpg',
    '/uploads/images/856f1258d5203f1fb52842711d33875f.jpg',
    '/uploads/images/8ba9098464193c332afab546fb780031.jpg',
    '/uploads/images/dea737354083129778947eeb07c3f18e.jpg',
    '/uploads/images/eea13579a6227303aeee0479c7837188.jpg',
    '/uploads/images/f83d74a8d51202151668514ad56f0feb.jpg',
    '/uploads/images/fe169516d730230a20615d7fc8a6aca4.jpg',
];

echo "<h3>🎵 MUSIC Thumbnails</h3>";

// Get all music
$music = $conn->query("SELECT id, title, thumbnail FROM music ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$musicUpdated = 0;

foreach ($music as $index => $m) {
    // Only update if NULL or empty
    if (empty($m['thumbnail'])) {
        $img = $images[$index % count($images)];
        $stmt = $conn->prepare("UPDATE music SET thumbnail = ? WHERE id = ?");
        if ($stmt->execute([$img, $m['id']])) {
            echo "✅ Music ID {$m['id']}: {$img}<br>";
            $musicUpdated++;
        }
    }
}
echo "<strong>Updated $musicUpdated music records</strong><br><br>";

echo "<h3>🎬 VIDEO Thumbnails</h3>";

// Get all videos
$videos = $conn->query("SELECT id, title, thumbnail FROM videos ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$videoUpdated = 0;

foreach ($videos as $index => $v) {
    // Only update if NULL or empty
    if (empty($v['thumbnail'])) {
        $img = $images[$index % count($images)];
        $stmt = $conn->prepare("UPDATE videos SET thumbnail = ? WHERE id = ?");
        if ($stmt->execute([$img, $v['id']])) {
            echo "✅ Video ID {$v['id']}: {$img}<br>";
            $videoUpdated++;
        }
    }
}
echo "<strong>Updated $videoUpdated video records</strong><br><br>";

echo "<hr>";
echo "<h3>✅ Fix Complete!</h3>";
echo "<p><strong style='color:green'>Total Updated: " . ($musicUpdated + $videoUpdated) . " items</strong></p>";
echo "<p>All music and videos now have thumbnail paths in the database.</p>";
echo "<p><strong>📌 Next Step:</strong> Go to Videos page and refresh (Ctrl+Shift+R to clear cache)</p>";

?>
