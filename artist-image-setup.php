<?php
/**
 * Artist Image Setup Script
 * Maps images from public/uploads/images to artists table
 * 
 * Usage:
 * 1. Place artist images in public/uploads/images/ 
 * 2. Name images as: artist-name.jpg (match artist database names with hyphens)
 * 3. Visit this page to set up mappings
 */

// ── Database Config ───────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'sound_platform');
define('DB_USER', 'root');
define('DB_PASS', '');

// ── Connect to Database ───────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('<div style="color:red;font-weight:bold">Database Error: ' . $e->getMessage() . '</div>');
}

$imagesDir = __DIR__ . '/public/uploads/images/';
$imagesUrl = './public/uploads/images/';

// ── Handle Form Submission ─────────────────────────────────
$message = '';
$messageType = '';

// Check if directory exists
if (!is_dir($imagesDir)) {
    $message = "⚠️ Directory not found: " . htmlspecialchars($imagesDir);
    $messageType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'auto_map') {
        // Auto-map images based on filename matching
        if (!is_dir($imagesDir)) {
            $message = "❌ Images directory not found.";
            $messageType = 'error';
        } else {
            $dirContents = scandir($imagesDir);
            if ($dirContents === false) {
                $message = "❌ Cannot read images directory.";
                $messageType = 'error';
            } else {
                $images = array_filter($dirContents, function($f) use ($imagesDir) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])
                        && is_file($imagesDir . $f);
                });

                $updated = 0;
                foreach ($images as $image) {
                    // Remove extension
                    $nameNoExt = pathinfo($image, PATHINFO_FILENAME);
                    
                    // Try to match with artist slug (hyphenated)
                    $stmt = $pdo->prepare('SELECT id, name FROM artists WHERE LOWER(slug) = LOWER(?) LIMIT 1');
                    $stmt->execute([$nameNoExt]);
                    $artist = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($artist) {
                        // Update artist photo
                        $updateStmt = $pdo->prepare('UPDATE artists SET photo = ? WHERE id = ?');
                        $updateStmt->execute([$image, $artist['id']]);
                        if ($updateStmt->rowCount() > 0) {
                            $updated++;
                        }
                    }
                }
                
                $message = "✓ Auto-mapped $updated artist(s) successfully!";
                $messageType = 'success';
            }
        }
    } elseif ($_POST['action'] === 'manual_map' && isset($_POST['artist_id']) && isset($_POST['image'])) {
        $artistId = intval($_POST['artist_id']);
        $image = basename($_POST['image']);
        
        // Validate image exists
        if (file_exists($imagesDir . $image)) {
            $stmt = $pdo->prepare('UPDATE artists SET photo = ? WHERE id = ?');
            $stmt->execute([$image, $artistId]);
            
            if ($stmt->rowCount() > 0) {
                $message = "✓ Artist image updated successfully!";
                $messageType = 'success';
            } else {
                $message = "⚠ No changes made.";
                $messageType = 'warning';
            }
        } else {
            $message = "✗ Image file not found.";
            $messageType = 'error';
        }
    }
}

// ── Get all artists and images ─────────────────────────────
$artists = $pdo->query('SELECT id, name, slug, photo FROM artists ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);

$images = [];
if (is_dir($imagesDir)) {
    $dirContents = @scandir($imagesDir);
    if ($dirContents !== false) {
        $images = array_filter($dirContents, function($f) use ($imagesDir) {
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])
                && is_file($imagesDir . $f);
        });
        sort($images);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artist Image Setup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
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
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        .content { padding: 40px; }
        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .message.warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .section {
            margin-bottom: 40px;
        }
        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        button {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
            transform: translateY(-4px);
        }
        .card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #ddd;
        }
        .card-content {
            padding: 15px;
        }
        .artist-name {
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .artist-status {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .status-mapped {
            background: #d4edda;
            color: #155724;
        }
        .status-unmapped {
            background: #f8d7da;
            color: #721c24;
        }
        .select-wrapper {
            position: relative;
            margin-bottom: 10px;
        }
        .select-wrapper select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
            background: white;
        }
        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }
        .btn-small {
            flex: 1;
            padding: 8px;
            font-size: 12px;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .image-preview {
            max-width: 100%;
            max-height: 300px;
            margin: 15px 0;
            border-radius: 8px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: #f0f4ff;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e0e6ff;
        }
        .stat-number {
            font-size: 28px;
            font-weight: 700;
            color: #667eea;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            text-transform: uppercase;
        }
        .table-responsive {
            overflow-x: auto;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f5f7fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        tr:hover { background: #f9fafb; }
        .artist-img-mini {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .no-image {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🎨 Artist Image Setup</h1>
        <p>Map artist images from public/uploads/images to artists in database</p>
    </div>

    <div class="content">
        <?php if ($message): ?>
            <div class="message <?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats">
            <div class="stat-box">
                <div class="stat-number"><?php echo count($artists); ?></div>
                <div class="stat-label">Total Artists</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo count($images); ?></div>
                <div class="stat-label">Available Images</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo count(array_filter($artists, fn($a) => !empty($a['photo']))); ?></div>
                <div class="stat-label">Mapped Artists</div>
            </div>
        </div>

        <!-- Auto-Map Section -->
        <div class="section">
            <div class="section-title">⚡ Quick Setup</div>
            <p style="color: #666; margin-bottom: 15px; font-size: 14px;">
                Images should be named after artist slugs (e.g., ali-sethi.jpg for Ali Sethi).
                Click below to automatically map matching images to artists.
            </p>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="auto_map">
                <button type="submit" class="btn-primary">🔄 Auto-Map Images to Artists</button>
            </form>
        </div>

        <!-- Manual Mapping Section -->
        <div class="section">
            <div class="section-title">🎯 Manual Artist Mapping</div>
            <p style="color: #666; margin-bottom: 15px; font-size: 14px;">
                Select an image and assign it to an artist manually.
            </p>

            <?php if (empty($images)): ?>
                <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; border: 1px solid #ffeeba;">
                    ⚠️ No images found in <code><?php echo htmlspecialchars($imagesDir); ?></code>
                </div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($images as $image): ?>
                        <div class="card">
                            <img src="<?php echo htmlspecialchars($imagesUrl . $image); ?>" alt="<?php echo htmlspecialchars($image); ?>" class="card-image" onerror="this.style.display='none'">
                            <div class="card-content">
                                <div class="artist-name" style="word-break: break-word; font-size: 12px;">
                                    📁 <?php echo htmlspecialchars($image); ?>
                                </div>
                                <div style="margin-bottom: 10px;">
                                    <form method="POST" style="display: inline;">
                                        <select name="artist_id" required style="width: 100%; padding: 6px; margin-bottom: 8px; font-size: 12px;">
                                            <option value="">Select Artist...</option>
                                            <?php foreach ($artists as $artist): ?>
                                                <option value="<?php echo $artist['id']; ?>">
                                                    <?php echo htmlspecialchars($artist['name']); ?>
                                                    <?php echo !empty($artist['photo']) ? ' ✓' : ''; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="image" value="<?php echo htmlspecialchars($image); ?>">
                                        <input type="hidden" name="action" value="manual_map">
                                        <button type="submit" class="btn-success btn-small">📌 Assign</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Current Mappings -->
        <div class="section">
            <div class="section-title">📊 Current Artist Mappings</div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Artist Name</th>
                            <th>Image</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($artists as $artist): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($artist['name']); ?></strong><br>
                                    <small style="color: #999;"><?php echo htmlspecialchars($artist['slug']); ?></small>
                                </td>
                                <td>
                                    <?php if (!empty($artist['photo'])): ?>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <img src="<?php echo htmlspecialchars($imagesUrl . $artist['photo']); ?>" 
                                                 alt="<?php echo htmlspecialchars($artist['photo']); ?>" 
                                                 class="artist-img-mini" 
                                                 onerror="this.style.display='none'">
                                            <span><?php echo htmlspecialchars($artist['photo']); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="no-image">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="artist-status <?php echo !empty($artist['photo']) ? 'status-mapped' : 'status-unmapped'; ?>">
                                        <?php echo !empty($artist['photo']) ? '✓ Mapped' : '✗ Not Mapped'; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Instructions -->
        <div class="section" style="background: #f5f7fa; padding: 20px; border-radius: 8px;">
            <div class="section-title" style="border: none; margin-bottom: 15px;">📋 Instructions</div>
            <ol style="color: #666; line-height: 1.8; font-size: 14px;">
                <li><strong>Upload Images:</strong> Place artist images in the <code>public/uploads/images/</code> directory.</li>
                <li><strong>Name Convention:</strong> Name files using the artist slug (with hyphens). Example: <code>ali-sethi.jpg</code></li>
                <li><strong>Auto-Map:</strong> Click the "Auto-Map" button to automatically match images to artists by filename.</li>
                <li><strong>Manual Setup:</strong> For images that don't match the slug naming, use the grid above to manually assign.</li>
                <li><strong>View in App:</strong> Once mapped, artist images will display as circular badges on music and video cards.</li>
            </ol>
        </div>
    </div>
</div>

</body>
</html>
