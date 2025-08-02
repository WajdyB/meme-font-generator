<?php
session_start();

// Include configuration
require_once 'config.php';

// Set JSON content type
header('Content-Type: application/json');

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Check if ImageMagick extension is available
if (!extension_loaded('imagick')) {
    echo json_encode(['success' => false, 'error' => 'ImageMagick extension is not installed. Please contact your server administrator.']);
    exit;
}

// Function to sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Function to validate text input
function validateText($text, $maxLength = MAX_TEXT_LENGTH) {
    $text = sanitizeInput($text);
    if (strlen($text) > $maxLength) {
        return false;
    }
    return $text;
}

// Function to create text with outline using ImageMagick
function createTextWithOutline($imagick, $text, $fontSize, $fontPath, $textColor, $outlineColor, $x, $y) {
    try {
        // Create text annotation
        $draw = new ImagickDraw();
        $draw->setFont($fontPath);
        $draw->setFontSize($fontSize);
        $draw->setFillColor($textColor);
        
        // Add outline if specified
        if ($outlineColor !== 'none') {
            $draw->setStrokeColor($outlineColor);
            $draw->setStrokeWidth(3);
        }
        
        // Add text to image
        $imagick->annotateImage($draw, $x, $y, 0, $text);
        
        return true;
    } catch (Exception $e) {
        error_log("Error creating text: " . $e->getMessage());
        return false;
    }
}

// Handle meme generation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate session
        if (!isset($_SESSION['uploaded_image']) || !file_exists($_SESSION['uploaded_image'])) {
            echo json_encode(['success' => false, 'error' => 'No uploaded image found. Please upload an image first.']);
            exit;
        }
        
        // Get and validate input parameters
        $topText = isset($_POST['topText']) ? validateText($_POST['topText']) : '';
        $bottomText = isset($_POST['bottomText']) ? validateText($_POST['bottomText']) : '';
        $fontFamily = isset($_POST['fontFamily']) ? sanitizeInput($_POST['fontFamily']) : 'Impact';
        $fontSize = isset($_POST['fontSize']) ? intval($_POST['fontSize']) : DEFAULT_FONT_SIZE;
        $textColor = isset($_POST['textColor']) ? sanitizeInput($_POST['textColor']) : 'white';
        $outlineColor = isset($_POST['outlineColor']) ? sanitizeInput($_POST['outlineColor']) : 'black';
        
        // Validate font size
        if ($fontSize < MIN_FONT_SIZE || $fontSize > MAX_FONT_SIZE) {
            $fontSize = DEFAULT_FONT_SIZE;
        }
        
        // Validate colors
        $validColors = ['white', 'black'];
        if (!in_array($textColor, $validColors)) {
            $textColor = 'white';
        }
        
        $validOutlineColors = ['white', 'black', 'none'];
        if (!in_array($outlineColor, $validOutlineColors)) {
            $outlineColor = 'black';
        }
        
        // Load the uploaded image
        $sourceImage = $_SESSION['uploaded_image'];
        $imagick = new Imagick($sourceImage);
        
        // Get image dimensions
        $imageWidth = $imagick->getImageWidth();
        $imageHeight = $imagick->getImageHeight();
        
        // Get font path
        $fontPath = getFontPath($fontFamily);
        
        // Convert color names to ImageMagick colors
        $textColorImagick = $textColor === 'white' ? 'white' : 'black';
        $outlineColorImagick = $outlineColor === 'white' ? 'white' : 'black';
        
        // Calculate text positions (center horizontally)
        $topY = $fontSize + 20; // 20px from top
        $bottomY = $imageHeight - 20; // 20px from bottom
        
        // Add top text if provided
        if (!empty($topText)) {
            // Calculate text width for centering
            $draw = new ImagickDraw();
            $draw->setFont($fontPath);
            $draw->setFontSize($fontSize);
            $metrics = $imagick->queryFontMetrics($draw, $topText);
            $textWidth = $metrics['textWidth'];
            $topX = ($imageWidth - $textWidth) / 2;
            
            createTextWithOutline($imagick, $topText, $fontSize, $fontPath, $textColorImagick, $outlineColorImagick, $topX, $topY);
        }
        
        // Add bottom text if provided
        if (!empty($bottomText)) {
            // Calculate text width for centering
            $draw = new ImagickDraw();
            $draw->setFont($fontPath);
            $draw->setFontSize($fontSize);
            $metrics = $imagick->queryFontMetrics($draw, $bottomText);
            $textWidth = $metrics['textWidth'];
            $bottomX = ($imageWidth - $textWidth) / 2;
            
            createTextWithOutline($imagick, $bottomText, $fontSize, $fontPath, $textColorImagick, $outlineColorImagick, $bottomX, $bottomY);
        }
        
        // Generate unique filename for the meme
        $uniqueId = generateUniqueId();
        $outputFilename = $uniqueId . '.png';
        $outputPath = GENERATED_DIR . $outputFilename;
        
        // Set image format to PNG for transparency support
        $imagick->setImageFormat('png');
        
        // Write the final image
        $imagick->writeImage($outputPath);
        $imagick->destroy();
        
        // Set proper permissions
        chmod($outputPath, 0644);
        
        // Return success response
        echo json_encode([
            'success' => true,
            'image' => $outputPath,
            'message' => 'Meme generated successfully!'
        ]);
        
    } catch (Exception $e) {
        error_log("Error generating meme: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Error generating meme: ' . $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
}
?> 