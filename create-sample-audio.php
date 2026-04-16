<?php
/**
 * Create sample audio files for testing
 * Generates simple WAV files with different tones
 */

$uploadsDir = __DIR__ . '/public/uploads/music';
if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

// Simple WAV file generator - creates a 3-second audio file
function createWavFile($filename, $frequency = 440, $duration = 3) {
    $samplingRate = 44100;
    $numSamples = $samplingRate * $duration;
    
    // WAV file header
    $bytesPerSample = 2;
    $audioLength = $numSamples * $bytesPerSample;
    $fileSize = 36 + $audioLength;
    
    $wavHeader = "RIFF";
    $wavHeader .= pack("V", $fileSize);
    $wavHeader .= "WAVE";
    $wavHeader .= "fmt ";
    $wavHeader .= pack("V", 16); // Subchunk1Size
    $wavHeader .= pack("v", 1);  // AudioFormat (1 = PCM)
    $wavHeader .= pack("v", 1);  // NumChannels
    $wavHeader .= pack("V", $samplingRate); // SampleRate
    $wavHeader .= pack("V", $samplingRate * $bytesPerSample); // ByteRate
    $wavHeader .= pack("v", $bytesPerSample); // BlockAlign
    $wavHeader .= pack("v", 16); // BitsPerSample
    $wavHeader .= "data";
    $wavHeader .= pack("V", $audioLength);
    
    // Generate audio data (sine wave)
    $audioData = '';
    for ($i = 0; $i < $numSamples; $i++) {
        $t = $i / $samplingRate;
        $sample = sin(2 * M_PI * $frequency * $t) * 0.3 * 32767; // 30% volume
        $audioData .= pack("s", (int)$sample);
    }
    
    file_put_contents($filename, $wavHeader . $audioData);
}

// Create sample audio files with different frequencies
$samples = [
    'placeholder.mp3' => 440, // A4
    'pasoori.mp3' => 528,     // Love frequency
    'year-ko-maine.mp3' => 396, // UT
    'afreen-afreen.mp3' => 432, // Healing frequency
];

foreach ($samples as $filename => $freq) {
    $filepath = $uploadsDir . '/' . $filename;
    createWavFile($filepath, $freq, 3);
    echo "✓ Created: $filename ({$freq}Hz, 3 sec)\n";
}

echo "\n✅ Sample audio files created in /public/uploads/music/\n";
echo "⏱  Each file is 3 seconds, safe for testing\n";
?>
