<?php
/**
 * Update Music Thumbnails Script
 * Assigns thumbnail images to music records that don't have them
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

echo "<h2>🖼️  Update Music Thumbnails</h2>";
echo "<hr>";

// List of available thumbnail images
$thumbnails = [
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

// Get all music records without thumbnails
$music = $conn->query("SELECT id FROM music WHERE thumbnail IS NULL OR thumbnail = ''")->fetchAll(PDO::FETCH_ASSOC);

if (empty($music)) {
    echo "✅ All music records already have thumbnails!<br>";
} else {
    echo "Found <strong>" . count($music) . "</strong> music records without thumbnails.<br>";
    echo "Assigning thumbnails...<br><br>";
    
    $updated = 0;
    foreach ($music as $index => $m) {
        $thumbnail = $thumbnails[$index % count($thumbnails)];
        
        $stmt = $conn->prepare("UPDATE music SET thumbnail = ? WHERE id = ?");
        $result = $stmt->execute([$thumbnail, $m['id']]);
        
        if ($result) {
            echo "✅ Music ID {$m['id']} → <strong>$thumbnail</strong><br>";
            $updated++;
        } else {
            echo "❌ Failed to update Music ID {$m['id']}<br>";
        }
    }
    
    echo "<br><strong style='color:green'>✓ Updated $updated records!</strong><br>";
}

// Also update videos
echo "<hr>";
echo "<h3>📹 Update Video Thumbnails</h3>";

$videos = $conn->query("SELECT id FROM videos WHERE thumbnail IS NULL OR thumbnail = ''")->fetchAll(PDO::FETCH_ASSOC);

if (empty($videos)) {
    echo "✅ All video records already have thumbnails!<br>";
} else {
    echo "Found <strong>" . count($videos) . "</strong> video records without thumbnails.<br>";
    echo "Assigning thumbnails...<br><br>";
    
    $updated = 0;
    foreach ($videos as $index => $v) {
        $thumbnail = $thumbnails[$index % count($thumbnails)];
        
        $stmt = $conn->prepare("UPDATE videos SET thumbnail = ? WHERE id = ?");
        $result = $stmt->execute([$thumbnail, $v['id']]);
        
        if ($result) {
            echo "✅ Video ID {$v['id']} → <strong>$thumbnail</strong><br>";
            $updated++;
        } else {
            echo "❌ Failed to update Video ID {$v['id']}<br>";
        }
    }
    
    echo "<br><strong style='color:green'>✓ Updated $updated records!</strong><br>";
}

echo "<hr>";
echo "<p style='color:green; font-weight:bold'>✓ All thumbnails updated! Refresh your website to see the images.</p>";
?>
