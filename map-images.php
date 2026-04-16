<?php
/**
 * Quick Artist Image Mapper - Preview & Assign
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'sound_platform');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('<div style="color:red;font-weight:bold">DB Error: ' . $e->getMessage() . '</div>');
}

$message = '';
$messageType = '';

// Handle assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['artist_id']) && isset($_POST['image'])) {
    $artistId = intval($_POST['artist_id']);
    $image = basename($_POST['image']);
    
    $imagesDir = __DIR__ . '/public/uploads/images/';
    if (file_exists($imagesDir . $image)) {
        $stmt = $pdo->prepare('UPDATE artists SET photo = ? WHERE id = ?');
        $stmt->execute([$image, $artistId]);
        if ($stmt->rowCount() > 0) {
            $message = "✓ Assigned successfully!";
            $messageType = 'success';
        }
    }
}

$artists = $pdo->query('SELECT id, name FROM artists ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$newImages = ['download (13).jpg', 'download (14).jpg', 'download (15).jpg', 'download (16).jpg', 'download (17).jpg'];
$imagesUrl = './public/uploads/images/';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Artist Images</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .content { padding: 40px; }
        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .message.success { background: #d4edda; color: #155724; }
        .message.error { background: #f8d7da; color: #721c24; }
        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .image-card {
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .image-card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.2);
            transform: translateY(-4px);
        }
        .image-preview {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
        }
        .image-info {
            padding: 15px;
        }
        .image-name {
            font-weight: 600;
            font-size: 12px;
            color: #333;
            margin-bottom: 10px;
            word-break: break-all;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            background: white;
        }
        button {
            padding: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }
        button:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        .artists-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .artists-table th {
            background: #f5f7fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #ddd;
        }
        .artists-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        .artists-table tr:hover {
            background: #f9fafb;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🎵 Map Your Artist Images</h1>
        <p>Assign downloaded images to artists</p>
    </div>

    <div class="content">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h2 style="margin-bottom: 20px; color: #333;">🖼️ New Artist Images (5)</h2>
        
        <div class="images-grid">
            <?php foreach ($newImages as $image): ?>
                <div class="image-card">
                    <img src="<?php echo htmlspecialchars($imagesUrl . $image); ?>" 
                         alt="<?php echo htmlspecialchars($image); ?>" 
                         class="image-preview">
                    <div class="image-info">
                        <div class="image-name"><?php echo htmlspecialchars($image); ?></div>
                        <form method="POST">
                            <select name="artist_id" required>
                                <option value="">Select Artist...</option>
                                <?php foreach ($artists as $artist): ?>
                                    <option value="<?php echo $artist['id']; ?>">
                                        <?php echo htmlspecialchars($artist['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="image" value="<?php echo htmlspecialchars($image); ?>">
                            <button type="submit">📌 Assign</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-top: 40px; margin-bottom: 20px; color: #333;">👥 Available Artists</h2>
        <table class="artists-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Artist Name</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($artists as $artist): ?>
                    <tr>
                        <td style="width: 50px;"><?php echo $artist['id']; ?></td>
                        <td><?php echo htmlspecialchars($artist['name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
