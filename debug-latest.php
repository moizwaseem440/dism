<?php
/**
 * Debug: Check newly uploaded video thumbnail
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

echo "<h2>🔍 Debug: Latest Videos + Thumbnails</h2>";
echo "<hr>";

// Get the latest videos (most recently created)
$videos = $conn->query(
    "SELECT id, title, thumbnail, created_at FROM videos ORDER BY created_at DESC LIMIT 10"
)->fetchAll(PDO::FETCH_ASSOC);

$basePath = __DIR__ . '/public';

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Title</th><th>Thumbnail in DB</th><th>File Path Check</th><th>Exists?</th></tr>";

foreach ($videos as $v) {
    $thumb = $v['thumbnail'];
    $filePath = $thumb ? str_replace('/uploads/', $basePath . '/uploads/', $thumb) : null;
    $exists = $filePath && file_exists($filePath) ? '✅ YES' : '❌ NO';
    
    echo "<tr>";
    echo "<td>{$v['id']}</td>";
    echo "<td>" . substr($v['title'], 0, 30) . "</td>";
    echo "<td><code>" . ($thumb ?: 'NULL') . "</code></td>";
    echo "<td><code>" . ($filePath ?: 'N/A') . "</code></td>";
    echo "<td>$exists</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>📁 Files in directories:</h3>";

$dirs = [
    $basePath . '/uploads/thumbnails/' => 'Thumbnails',
    $basePath . '/uploads/images/' => 'Images',
];

foreach ($dirs as $dir => $label) {
    echo "<strong>$label:</strong> ";
    if (is_dir($dir)) {
        $files = array_diff(scandir($dir), ['.', '..']);
        echo count($files) . " files<br>";
        foreach (array_slice($files, 0, 5) as $f) {
            echo "  ✓ $f<br>";
        }
        if (count($files) > 5) echo "  ... " . (count($files) - 5) . " more<br>";
    } else {
        echo "❌ Directory doesn't exist<br>";
    }
}

?>
