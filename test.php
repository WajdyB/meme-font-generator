<?php
/**
 * Test file for Meme Font Generator
 * Checks system requirements and configuration
 */

echo "<h1>🎭 Meme Font Generator - System Test</h1>";

// Check PHP version
echo "<h2>PHP Version</h2>";
echo "Current PHP version: " . phpversion() . "<br>";
if (version_compare(PHP_VERSION, '7.4.0', '>=')) {
    echo "✅ PHP version is compatible<br>";
} else {
    echo "❌ PHP version must be 7.4 or higher<br>";
}

// Check required extensions
echo "<h2>Required Extensions</h2>";

$required_extensions = [
    'imagick' => 'ImageMagick (for image processing)',
    'fileinfo' => 'Fileinfo (for MIME type detection)',
    'gd' => 'GD (for image manipulation)',
    'session' => 'Session (for user sessions)'
];

foreach ($required_extensions as $ext => $description) {
    if (extension_loaded($ext)) {
        echo "✅ $ext: $description<br>";
    } else {
        echo "❌ $ext: $description (NOT FOUND)<br>";
    }
}

// Check directories
echo "<h2>Directory Permissions</h2>";
$directories = ['uploads', 'generated', 'fonts'];
foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✅ Created directory: $dir<br>";
        } else {
            echo "❌ Failed to create directory: $dir<br>";
        }
    } else {
        if (is_writable($dir)) {
            echo "✅ Directory writable: $dir<br>";
        } else {
            echo "❌ Directory not writable: $dir<br>";
        }
    }
}

// Check ImageMagick capabilities
echo "<h2>ImageMagick Test</h2>";
if (extension_loaded('imagick')) {
    try {
        $imagick = new Imagick();
        $version = $imagick->getVersion();
        echo "✅ ImageMagick version: " . $version['versionString'] . "<br>";
        
        // Test basic functionality
        $testImage = new Imagick();
        $testImage->newImage(100, 100, 'white');
        $testImage->setImageFormat('png');
        echo "✅ ImageMagick basic functionality working<br>";
        $testImage->destroy();
        
    } catch (Exception $e) {
        echo "❌ ImageMagick error: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ ImageMagick extension not available<br>";
}

// Check configuration
echo "<h2>Configuration Test</h2>";
if (file_exists('config.php')) {
    echo "✅ Configuration file exists<br>";
    include_once 'config.php';
    echo "✅ Configuration loaded successfully<br>";
} else {
    echo "❌ Configuration file not found<br>";
}

// Test file upload settings
echo "<h2>File Upload Settings</h2>";
$upload_settings = [
    'upload_max_filesize' => ini_get('upload_max_filesize'),
    'post_max_size' => ini_get('post_max_size'),
    'max_execution_time' => ini_get('max_execution_time'),
    'memory_limit' => ini_get('memory_limit')
];

foreach ($upload_settings as $setting => $value) {
    echo "$setting: $value<br>";
}

// Security test
echo "<h2>Security Test</h2>";
if (function_exists('getimagesize')) {
    echo "✅ getimagesize function available<br>";
} else {
    echo "❌ getimagesize function not available<br>";
}

if (function_exists('finfo_open')) {
    echo "✅ finfo_open function available<br>";
} else {
    echo "❌ finfo_open function not available<br>";
}

echo "<h2>Recommendations</h2>";
echo "<ul>";
echo "<li>Make sure all directories (uploads, generated, fonts) are writable</li>";
echo "<li>Install ImageMagick extension if not available</li>";
echo "<li>Consider increasing upload limits for larger images</li>";
echo "<li>Set proper file permissions for security</li>";
echo "</ul>";

echo "<h2>Next Steps</h2>";
echo "<p>If all tests pass, you can:</p>";
echo "<ol>";
echo "<li>Start the PHP development server: <code>php -S localhost:8000</code></li>";
echo "<li>Open your browser to <code>http://localhost:8000</code></li>";
echo "<li>Upload an image and start creating memes!</li>";
echo "</ol>";

echo "<p><strong>Happy Meme Making! 🎭</strong></p>";
?> 