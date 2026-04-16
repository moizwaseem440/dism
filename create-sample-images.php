<?php
/**
 * Create sample song cover images for testing
 * Run via: php create-sample-images.php
 */

$uploadsDir = __DIR__ . '/public/uploads/images';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

// Create sample images with GD library
$songs = [
    ['name' => 'Pasoori', 'color' => [230, 126, 34], 'artist' => 'Ali Sethi'],
    ['name' => 'Tum Tum', 'color' => [142, 68, 173], 'artist' => 'Atif Aslam'],
    ['name' => 'Tera Ghata', 'color' => [41, 128, 185], 'artist' => 'Punjabi MC'],
    ['name' => 'Dil Dil Pakistan', 'color' => [46, 204, 113], 'artist' => 'Arjit Singh'],
    ['name' => 'Aashna', 'color' => [220, 20, 60], 'artist' => 'Vishal & Shekhar'],
];

foreach ($songs as $song) {
    // Create image 300x300
    $img = imagecreatetruecolor(300, 300);
    
    // Fill with color
    $bgColor = imagecolorallocate($img, $song['color'][0], $song['color'][1], $song['color'][2]);
    imagefill($img, 0, 0, $bgColor);
    
    // Add text
    $textColor = imagecolorallocate($img, 255, 255, 255);
    $fontPath = __DIR__ . '/public/fonts/arial.ttf';
    
    $filename = strtolower(preg_replace('/[^a-z0-9]/i', '-', $song['name'])) . '.png';
    
    // If we can't use TTF, use built-in font
    imagestring($img, 5, 20, 130, $song['name'], $textColor);
    imagestring($img, 3, 30, 160, $song['artist'], $textColor);
    
    // Save
    imagepng($img, $uploadsDir . '/' . $filename);
    imagedestroy($img);
    
    echo "✓ Created: $filename\n";
}

echo "\n✅ Sample images created in /public/uploads/images/\n";
?>
