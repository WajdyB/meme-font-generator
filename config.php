<?php
/**
 * Configuration file for Meme Font Generator
 * Centralized settings for easy maintenance
 */

// Application settings
define('APP_NAME', 'Meme Font Generator');
define('APP_VERSION', '1.0.0');
define('APP_DEBUG', false); // Set to true for development

// File upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png']);
define('ALLOWED_MIME_TYPES', ['image/jpeg', 'image/jpg', 'image/png']);
define('MAX_IMAGE_DIMENSIONS', 4000); // Maximum width/height

// Directory settings
define('UPLOAD_DIR', 'uploads/');
define('GENERATED_DIR', 'generated/');
define('FONTS_DIR', 'fonts/');

// Font settings
$FONT_MAP = [
    'Impact' => 'fonts/impact.ttf',
    'Arial' => 'fonts/arial.ttf',
    'Comic Sans MS' => 'fonts/comic.ttf'
];

// Fallback fonts (system fonts)
$FALLBACK_FONTS = [
    'Impact' => 'Impact, Arial Black, sans-serif',
    'Arial' => 'Arial, Helvetica, sans-serif',
    'Comic Sans MS' => 'Comic Sans MS, cursive, sans-serif'
];

// Text settings
define('MAX_TEXT_LENGTH', 50);
define('DEFAULT_FONT_SIZE', 40);
define('MIN_FONT_SIZE', 10);
define('MAX_FONT_SIZE', 100);

// Security settings
define('SECURE_FILENAME_LENGTH', 32);
define('SESSION_TIMEOUT', 3600); // 1 hour

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Helper functions
function getFontPath($fontFamily) {
    global $FONT_MAP;
    return isset($FONT_MAP[$fontFamily]) ? $FONT_MAP[$fontFamily] : $FONT_MAP['Impact'];
}

function getFallbackFont($fontFamily) {
    global $FALLBACK_FONTS;
    return isset($FALLBACK_FONTS[$fontFamily]) ? $FALLBACK_FONTS[$fontFamily] : $FALLBACK_FONTS['Impact'];
}

function sanitizeFilename($filename) {
    $filename = basename($filename);
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    return empty($filename) ? 'image' : $filename;
}

function generateUniqueId() {
    return uniqid('meme_', true);
}

function validateImageFile($file) {
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['valid' => false, 'error' => 'No file was uploaded or upload failed.'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['valid' => false, 'error' => 'File size exceeds the maximum limit of 5MB.'];
    }
    
    // Check file type using MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_MIME_TYPES)) {
        return ['valid' => false, 'error' => 'Invalid file type. Only JPG, JPEG, and PNG files are allowed.'];
    }
    
    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['valid' => false, 'error' => 'Invalid file extension. Only .jpg, .jpeg, and .png files are allowed.'];
    }
    
    // Additional security check - verify it's actually an image
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        return ['valid' => false, 'error' => 'The uploaded file is not a valid image.'];
    }
    
    // Check image dimensions
    if ($imageInfo[0] > MAX_IMAGE_DIMENSIONS || $imageInfo[1] > MAX_IMAGE_DIMENSIONS) {
        return ['valid' => false, 'error' => 'Image dimensions are too large. Maximum size is ' . MAX_IMAGE_DIMENSIONS . 'x' . MAX_IMAGE_DIMENSIONS . ' pixels.'];
    }
    
    return ['valid' => true, 'mimeType' => $mimeType, 'extension' => $extension];
}

function createDirectories() {
    $directories = [UPLOAD_DIR, GENERATED_DIR, FONTS_DIR];
    
    foreach ($directories as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

// Initialize directories
createDirectories();
?> 