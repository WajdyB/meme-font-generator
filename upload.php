<?php
session_start();

// Include configuration
require_once 'config.php';

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    // Validate the uploaded file
    $validation = validateImageFile($file);
    
    if (!$validation['valid']) {
        $_SESSION['error'] = $validation['error'];
        header('Location: index.php');
        exit;
    }
    
    // Generate unique filename
    $originalName = sanitizeFilename($file['name']);
    $extension = $validation['extension'];
    $uniqueId = generateUniqueId();
    $newFilename = $uniqueId . '.' . $extension;
    $uploadPath = UPLOAD_DIR . $newFilename;
    
    // Move uploaded file to destination
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Set proper permissions
        chmod($uploadPath, 0644);
        
        // Store uploaded image path in session
        $_SESSION['uploaded_image'] = $uploadPath;
        $_SESSION['success'] = 'Image uploaded successfully! You can now add text to create your meme.';
        
        // Log successful upload (optional)
        error_log("File uploaded successfully: " . $uploadPath);
        
    } else {
        $_SESSION['error'] = 'Failed to save the uploaded file. Please try again.';
        error_log("Failed to move uploaded file: " . $file['tmp_name'] . " to " . $uploadPath);
    }
    
} else {
    $_SESSION['error'] = 'No file was uploaded.';
}

// Redirect back to index page
header('Location: index.php');
exit;
?> 