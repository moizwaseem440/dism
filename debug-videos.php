<?php
/**
 * Debug Video Thumbnails
 * Check what's stored in the database and file system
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

echo "<h2>🔍 Debug: Video Thumbnails</h2>";
echo "<hr>";

// Check what's in the database
$videos = $conn->query("SELECT id, title, thumbnail FROM videos ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Videos in Database:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Title</th><th>Thumbnail (DB)</th><th>File Exists?</th></tr>";

$basePath = __DIR__ . '/public';

foreach ($videos as $v) {
    $thumb = $v['thumbnail'];
    $exists = 'N/A';
    $fileCheck = '';
    
    if ($thumb) {
        // Check both with and without leading slash
        $checkPaths = [
            $basePath . $thumb,
            $basePath . '/' . $thumb,
            str_replace('/uploads/thumbnails/', $basePath . '/uploads/thumbnails/', $thumb),
            str_replace('/uploads/images/', $basePath . '/uploads/images/', $thumb),
        ];
        
        foreach ($checkPaths as $p) {
            if (file_exists($p)) {
                $exists = '✅ YES: ' . $p;
                break;
            }
        }
        if ($exists === 'N/A') $exists = '❌ NOT FOUND';
    }
    
    echo "<tr>";
    echo "<td>{$v['id']}</td>";
    echo "<td>" . substr($v['title'], 0, 30) . "...</td>";
    echo "<td><code>" . ($thumb ?: '(NULL)') . "</code></td>";
    echo "<td>$exists</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>📁 Files in Upload Directories:</h3>";

$dirs = [
    '/uploads/images/' => 'Images',
    '/uploads/thumbnails/' => 'Thumbnails',
];

foreach ($dirs as $dir => $label) {
    $path = $basePath . $dir;
    echo "<strong>$label ($dir):</strong><br>";
    if (is_dir($path)) {
        $files = array_diff(scandir($path), ['.', '..']);
        if (!empty($files)) {
            echo "Found " . count($files) . " files:<br>";
            foreach (array_slice($files, 0, 10) as $f) {
                echo "  ✓ $f<br>";
            }
            if (count($files) > 10) echo "  ... and " . (count($files) - 10) . " more<br>";
        } else {
            echo "❌ Directory is empty<br>";
        }
    } else {
        echo "❌ Directory does not exist<br>";
    }
    echo "<br>";
}

?>
