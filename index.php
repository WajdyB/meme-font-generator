<?php
session_start();

// Initialize variables
$uploadedImage = '';
$error = '';
$success = '';

// Check for uploaded image in session
if (isset($_SESSION['uploaded_image'])) {
    $uploadedImage = $_SESSION['uploaded_image'];
}

// Check for messages
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meme Font Generator</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Impact&family=Arial&family=Comic+Sans+MS&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎭 Meme Font Generator</h1>
            <p>Create hilarious memes with custom text overlays</p>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <span class="close-btn">&times;</span>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <span class="close-btn">&times;</span>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <main>
            <!-- Image Upload Section -->
            <section class="upload-section">
                <h2>📁 Upload Your Image</h2>
                <form action="upload.php" method="post" enctype="multipart/form-data" id="uploadForm">
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-content">
                            <div class="upload-icon">📷</div>
                            <p>Drag & drop your image here or click to browse</p>
                            <p class="upload-info">Supported formats: JPG, JPEG, PNG (Max: 5MB)</p>
                        </div>
                        <input type="file" name="image" id="imageInput" accept=".jpg,.jpeg,.png" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Image</button>
                </form>
            </section>

            <!-- Text Editor Section -->
            <section class="editor-section" id="editorSection" style="display: <?php echo $uploadedImage ? 'block' : 'none'; ?>">
                <h2>✏️ Add Your Text</h2>
                
                <div class="editor-container">
                    <div class="text-controls">
                        <div class="control-group">
                            <label for="topText">Top Text:</label>
                            <input type="text" id="topText" name="topText" placeholder="Enter top text..." maxlength="50">
                        </div>
                        
                        <div class="control-group">
                            <label for="bottomText">Bottom Text:</label>
                            <input type="text" id="bottomText" name="bottomText" placeholder="Enter bottom text..." maxlength="50">
                        </div>
                        
                        <div class="control-group">
                            <label for="fontFamily">Font:</label>
                            <select id="fontFamily" name="fontFamily">
                                <option value="Impact">Impact (Classic)</option>
                                <option value="Arial">Arial</option>
                                <option value="Comic Sans MS">Comic Sans MS</option>
                            </select>
                        </div>
                        
                        <div class="control-group">
                            <label for="fontSize">Font Size:</label>
                            <input type="range" id="fontSize" name="fontSize" min="20" max="80" value="40">
                            <span id="fontSizeValue">40px</span>
                        </div>
                        
                        <div class="control-group">
                            <label for="textColor">Text Color:</label>
                            <select id="textColor" name="textColor">
                                <option value="white">White</option>
                                <option value="black">Black</option>
                            </select>
                        </div>
                        
                        <div class="control-group">
                            <label for="outlineColor">Outline Color:</label>
                            <select id="outlineColor" name="outlineColor">
                                <option value="black">Black</option>
                                <option value="white">White</option>
                                <option value="none">None</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="preview-container">
                        <div class="image-preview" id="imagePreview">
                            <?php if ($uploadedImage): ?>
                                <img src="<?php echo htmlspecialchars($uploadedImage); ?>" alt="Uploaded image" id="previewImage">
                                <div class="text-overlay top-text" id="topTextOverlay" draggable="true">
                                    <span id="topTextDisplay">TOP TEXT</span>
                                </div>
                                <div class="text-overlay bottom-text" id="bottomTextOverlay" draggable="true">
                                    <span id="bottomTextDisplay">BOTTOM TEXT</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button type="button" class="btn btn-secondary" id="resetBtn">Reset Text</button>
                    <button type="button" class="btn btn-primary" id="generateBtn">Generate Meme</button>
                </div>
            </section>

            <!-- Generated Meme Section -->
            <section class="result-section" id="resultSection" style="display: none;">
                <h2>🎉 Your Meme is Ready!</h2>
                <div class="result-container">
                    <img id="generatedMeme" alt="Generated meme">
                    <div class="download-actions">
                        <button type="button" class="btn btn-success" id="downloadBtn">Download Meme</button>
                        <button type="button" class="btn btn-secondary" id="newMemeBtn">Create New Meme</button>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Meme Font Generator. Built with ❤️ and PHP + ImageMagick</p>
        </footer>
    </div>

    <script src="assets/js/drag.js"></script>
    <script>
        // File upload handling
        const uploadArea = document.getElementById('uploadArea');
        const imageInput = document.getElementById('imageInput');
        const uploadForm = document.getElementById('uploadForm');

        // Drag and drop functionality
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                imageInput.files = files;
                uploadForm.submit();
            }
        });

        uploadArea.addEventListener('click', () => {
            imageInput.click();
        });

        // Text controls
        const topText = document.getElementById('topText');
        const bottomText = document.getElementById('bottomText');
        const fontFamily = document.getElementById('fontFamily');
        const fontSize = document.getElementById('fontSize');
        const fontSizeValue = document.getElementById('fontSizeValue');
        const textColor = document.getElementById('textColor');
        const outlineColor = document.getElementById('outlineColor');
        const topTextDisplay = document.getElementById('topTextDisplay');
        const bottomTextDisplay = document.getElementById('bottomTextDisplay');
        const topTextOverlay = document.getElementById('topTextOverlay');
        const bottomTextOverlay = document.getElementById('bottomTextOverlay');

        // Update text display
        function updateTextDisplay() {
            topTextDisplay.textContent = topText.value || 'TOP TEXT';
            bottomTextDisplay.textContent = bottomText.value || 'BOTTOM TEXT';
            
            // Update font family
            topTextOverlay.style.fontFamily = fontFamily.value;
            bottomTextOverlay.style.fontFamily = fontFamily.value;
            
            // Update font size
            const size = fontSize.value + 'px';
            topTextOverlay.style.fontSize = size;
            bottomTextOverlay.style.fontSize = size;
            fontSizeValue.textContent = size;
            
            // Update colors
            topTextOverlay.style.color = textColor.value;
            bottomTextOverlay.style.color = textColor.value;
            
            // Update outline
            if (outlineColor.value !== 'none') {
                topTextOverlay.style.textShadow = `2px 2px 0 ${outlineColor.value}, -2px -2px 0 ${outlineColor.value}, 2px -2px 0 ${outlineColor.value}, -2px 2px 0 ${outlineColor.value}`;
                bottomTextOverlay.style.textShadow = `2px 2px 0 ${outlineColor.value}, -2px -2px 0 ${outlineColor.value}, 2px -2px 0 ${outlineColor.value}, -2px 2px 0 ${outlineColor.value}`;
            } else {
                topTextOverlay.style.textShadow = 'none';
                bottomTextOverlay.style.textShadow = 'none';
            }
        }

        // Event listeners for text controls
        topText.addEventListener('input', updateTextDisplay);
        bottomText.addEventListener('input', updateTextDisplay);
        fontFamily.addEventListener('change', updateTextDisplay);
        fontSize.addEventListener('input', updateTextDisplay);
        textColor.addEventListener('change', updateTextDisplay);
        outlineColor.addEventListener('change', updateTextDisplay);

        // Reset button
        document.getElementById('resetBtn').addEventListener('click', () => {
            topText.value = '';
            bottomText.value = '';
            fontFamily.value = 'Impact';
            fontSize.value = 40;
            textColor.value = 'white';
            outlineColor.value = 'black';
            updateTextDisplay();
        });

        // Generate meme
        document.getElementById('generateBtn').addEventListener('click', () => {
            const formData = new FormData();
            formData.append('topText', topText.value);
            formData.append('bottomText', bottomText.value);
            formData.append('fontFamily', fontFamily.value);
            formData.append('fontSize', fontSize.value);
            formData.append('textColor', textColor.value);
            formData.append('outlineColor', outlineColor.value);
            
            fetch('generate.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('generatedMeme').src = data.image;
                    document.getElementById('resultSection').style.display = 'block';
                    document.getElementById('editorSection').style.display = 'none';
                    
                    // Setup download button
                    document.getElementById('downloadBtn').onclick = () => {
                        const link = document.createElement('a');
                        link.href = data.image;
                        link.download = 'meme.png';
                        link.click();
                    };
                } else {
                    alert('Error generating meme: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error generating meme. Please try again.');
            });
        });

        // New meme button
        document.getElementById('newMemeBtn').addEventListener('click', () => {
            location.reload();
        });

        // Alert close buttons
        document.querySelectorAll('.close-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.target.parentElement.style.display = 'none';
            });
        });

        // Initialize text display
        if (topTextDisplay && bottomTextDisplay) {
            updateTextDisplay();
        }
    </script>
</body>
</html> 