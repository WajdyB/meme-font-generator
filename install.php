<?php
/**
 * Installation script for Meme Font Generator
 * Automatically sets up directories and permissions
 */

echo "<h1>🎭 Meme Font Generator - Installation</h1>";

// Check if this is a fresh installation
if (file_exists('config.php') && !isset($_GET['force'])) {
    echo "<p>Application appears to be already installed. <a href='?force=1'>Force reinstall</a></p>";
    echo "<p><a href='index.php'>Go to application</a> | <a href='test.php'>Run system test</a></p>";
    exit;
}

echo "<h2>Step 1: Creating Directories</h2>";

$directories = ['uploads', 'generated', 'fonts'];
$created = 0;

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✅ Created directory: $dir<br>";
            $created++;
        } else {
            echo "❌ Failed to create directory: $dir<br>";
        }
    } else {
        echo "✅ Directory already exists: $dir<br>";
        $created++;
    }
}

echo "<h2>Step 2: Setting Permissions</h2>";

foreach ($directories as $dir) {
    if (is_dir($dir)) {
        if (chmod($dir, 0755)) {
            echo "✅ Set permissions for: $dir<br>";
        } else {
            echo "❌ Failed to set permissions for: $dir<br>";
        }
    }
}

echo "<h2>Step 3: Checking Requirements</h2>";

$requirements_met = true;

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    echo "❌ PHP version must be 7.4 or higher (current: " . PHP_VERSION . ")<br>";
    $requirements_met = false;
} else {
    echo "✅ PHP version: " . PHP_VERSION . "<br>";
}

// Check required extensions
$required_extensions = ['imagick', 'fileinfo', 'gd', 'session'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ Extension loaded: $ext<br>";
    } else {
        echo "❌ Extension missing: $ext<br>";
        $requirements_met = false;
    }
}

echo "<h2>Step 4: Installation Summary</h2>";

if ($requirements_met && $created > 0) {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px;'>";
    echo "<h3>✅ Installation Successful!</h3>";
    echo "<p>The Meme Font Generator has been installed successfully.</p>";
    echo "<ul>";
    echo "<li>Directories created: $created</li>";
    echo "<li>All requirements met</li>";
    echo "<li>Ready to use!</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li><a href='test.php'>Run system test</a> to verify everything works</li>";
    echo "<li><a href='index.php'>Start using the application</a></li>";
    echo "<li>Optional: Add custom fonts to the <code>fonts/</code> directory</li>";
    echo "</ol>";
    
    echo "<h3>Quick Start:</h3>";
    echo "<p>To start the development server:</p>";
    echo "<code>php -S localhost:8000</code><br>";
    echo "<p>Then open: <a href='http://localhost:8000'>http://localhost:8000</a></p>";
    
} else {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px;'>";
    echo "<h3>❌ Installation Issues Found</h3>";
    echo "<p>Please resolve the following issues:</p>";
    
    if (!$requirements_met) {
        echo "<h4>Missing Requirements:</h4>";
        echo "<ul>";
        if (version_compare(PHP_VERSION, '7.4.0', '<')) {
            echo "<li>Upgrade PHP to version 7.4 or higher</li>";
        }
        if (!extension_loaded('imagick')) {
            echo "<li>Install ImageMagick extension for PHP</li>";
        }
        if (!extension_loaded('fileinfo')) {
            echo "<li>Enable fileinfo extension in php.ini</li>";
        }
        if (!extension_loaded('gd')) {
            echo "<li>Enable GD extension in php.ini</li>";
        }
        echo "</ul>";
    }
    
    if ($created == 0) {
        echo "<h4>Directory Issues:</h4>";
        echo "<p>Unable to create required directories. Check file permissions.</p>";
    }
    
    echo "</div>";
    
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li><a href='test.php'>Run detailed system test</a></li>";
    echo "<li>Check your PHP configuration</li>";
    echo "<li>Ensure you have write permissions in the current directory</li>";
    echo "<li>Install missing PHP extensions</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p><strong>Need help?</strong> Check the <a href='README.md'>README.md</a> file for detailed instructions.</p>";
?> 