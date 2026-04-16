<?php
/**
 * Create sample music thumbnails using SVG (no GD library needed)
 * Each thumbnail is a colorful SVG with song title and artist
 */

$uploadDir = __DIR__ . '/public/uploads/images/';
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

// Sample songs with colors
$songs = [
  ['id' => 1, 'title' => 'Pasoori', 'artist' => 'Ali Sethi & Shae', 'color' => '#FF6B6B'],
  ['id' => 2, 'title' => 'Tera Hona', 'artist' => 'Ali Haider', 'color' => '#4ECDC4'],
  ['id' => 5, 'title' => 'Mere Rashke Qamar', 'artist' => 'Nusrat Fateh', 'color' => '#FFD93D'],
];

foreach ($songs as $song) {
  $filename = $uploadDir . "song-{$song['id']}.svg";
  
  // Create SVG thumbnail
  $svg = <<<SVG
<svg width="300" height="300" xmlns="http://www.w3.org/2000/svg">
  <!-- Background gradient -->
  <defs>
    <linearGradient id="bg-{$song['id']}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:{$song['color']};stop-opacity:1" />
      <stop offset="100%" style="stop-color:#000;stop-opacity:0.8" />
    </linearGradient>
  </defs>
  
  <!-- Background -->
  <rect width="300" height="300" fill="url(#bg-{$song['id']})" />
  
  <!-- Music notes decoration -->
  <g opacity="0.3">
    <text x="30" y="80" font-size="60" fill="white" font-weight="bold">♪</text>
    <text x="200" y="250" font-size="50" fill="white" font-weight="bold">♫</text>
  </g>
  
  <!-- Title -->
  <text x="150" y="140" font-size="32" font-weight="bold" fill="white" text-anchor="middle" font-family="Arial, sans-serif">
    {$song['title']}
  </text>
  
  <!-- Artist -->
  <text x="150" y="180" font-size="18" fill="rgba(255,255,255,0.8)" text-anchor="middle" font-family="Arial, sans-serif">
    {$song['artist']}
  </text>
</svg>
SVG;
  
  file_put_contents($filename, $svg);
  echo "✓ Created: song-{$song['id']}.svg\n";
}

echo "\n✅ Sample thumbnail SVG files created!\n";
echo "   Location: {$uploadDir}\n";
?>
