<?php
/**
 * Fix Video Thumbnails - Assign to all videos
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
    die("❌ Database connection failed: " . $e->getMessage());
}

echo "<h2>🎬 Fix Video Thumbnails</h2>";
echo "<hr>";

// Available images
$images = [
    '07021045a85cdbafde74ea9883f22d25.jpg',
    '575d7c098e0eff68a8d433d5bd8f8799.jpg',
    '656a2004b7e40a6f59bd3c059f828b89.jpg',
    '65a44bd9cd0000178c0f071b8e7513ea.jpg',
    '711eed3b4f40f4751d0f0d802fdaed52.jpg',
    '856f1258d5203f1fb52842711d33875f.jpg',
    '8ba9098464193c332afab546fb780031.jpg',
    'dea737354083129778947eeb07c3f18e.jpg',
    'eea13579a6227303aeee0479c7837188.jpg',
    'f83d74a8d51202151668514ad56f0feb.jpg',
    'fe169516d730230a20615d7fc8a6aca4.jpg',
];

// Check all videos
$videos = $conn->query("SELECT id, title, thumbnail FROM videos ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Found <strong>" . count($videos) . "</strong> videos in database</p>";
echo "<hr>";

$updated = 0;
foreach ($videos as $index => $v) {
    $currentThumb = $v['thumbnail'];
    
    // If already has a thumbnail starting with /uploads/thumbnails/, skip it
    if ($currentThumb && strpos($currentThumb, '/uploads/thumbnails/') === 0) {
        echo "✅ Video ID {$v['id']} - Already has custom thumbnail: $currentThumb<br>";
        continue;
    }
    
    // Otherwise, assign an image from /uploads/images/
    $image = $images[$index % count($images)];
    $thumbUrl = '/uploads/images/' . $image;
    
    $stmt = $conn->prepare("UPDATE videos SET thumbnail = ? WHERE id = ?");
    if ($stmt->execute([$thumbUrl, $v['id']])) {
        echo "✅ Video ID {$v['id']} ('{$v['title']}') → <strong>$image</strong><br>";
        $updated++;
    } else {
        echo "❌ Failed to update Video ID {$v['id']}<br>";
    }
}

echo "<hr>";
echo "<p style='color:green; font-weight:bold'>✓ Updated $updated videos!</p>";
echo "<p>The images are now available at:</p>";
echo "<ul>";
echo "<li>/uploads/images/ ← Music & most videos</li>";
echo "<li>/uploads/thumbnails/ ← Custom video uploads</li>";
echo "</ul>";
?>
