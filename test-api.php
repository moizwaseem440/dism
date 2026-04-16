<?php
/**
 * Test API Response - See what videos API returns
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

echo "<h2>🔍 API Response Test - Videos</h2>";
echo "<hr>";

// Simulate what the API returns
$sql = "SELECT v.id, v.title, v.slug, v.duration, v.view_count, v.type,
               v.is_featured, v.file_path, v.thumbnail, v.created_at, v.release_year,
               ar.name AS artist, ar.id AS artist_id,
               g.name AS genre, g.id AS genre_id,
               lang.name AS language, lang.id AS language_id,
               ROUND(AVG(r.score),1) AS avg_rating,
               IF(DATEDIFF(NOW(), v.created_at) <= 7, 1, 0) AS is_new
        FROM videos v
        JOIN artists ar ON ar.id = v.artist_id
        JOIN genres g ON g.id = v.genre_id
        JOIN languages lang ON lang.id = v.language_id
        LEFT JOIN ratings r ON r.rateable_id = v.id AND r.rateable_type = 'video'
        WHERE v.is_published = 1
        GROUP BY v.id
        ORDER BY v.created_at DESC
        LIMIT 10";

$videos = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

echo "<p>API would return <strong>" . count($videos) . "</strong> videos</p>";
echo "<hr>";
echo "<pre>";
echo json_encode(['items' => $videos], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
echo "</pre>";

echo "<hr>";
echo "<h3>File Existence Check:</h3>";

$basePath = __DIR__ . '/public';

foreach ($videos as $v) {
    $thumb = $v['thumbnail'];
    echo "<strong>Video ID {$v['id']}: {$v['title']}</strong><br>";
    echo "  Thumbnail in DB: <code>" . ($thumb ?: 'NULL') . "</code><br>";
    
    if ($thumb) {
        // Convert path to file system path and check
        $filePath = str_replace('/uploads/', $basePath . '/uploads/', $thumb);
        $exists = file_exists($filePath) ? '✅ YES' : '❌ NO';
        echo "  File check ($filePath): $exists<br>";
    } else {
        echo "  ⚠️  No thumbnail in database!<br>";
    }
    echo "<br>";
}

?>
