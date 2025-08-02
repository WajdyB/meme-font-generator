# 🎭 Meme Font Generator

A complete and secure web tool for creating hilarious memes with custom text overlays. Built with PHP, ImageMagick, and vanilla JavaScript.

![Meme Font Generator](https://via.placeholder.com/800x400/667eea/ffffff?text=Meme+Font+Generator)

## ✨ Features

- **Secure Image Upload**: Accepts JPG, JPEG, PNG files up to 5MB
- **Drag & Drop Interface**: Modern, responsive design with drag-and-drop functionality
- **Text Customization**: 
  - Top and bottom text overlays
  - Multiple font options (Impact, Arial, Comic Sans MS)
  - Adjustable font size (20-80px)
  - Text color options (white/black)
  - Outline/stroke effects
- **Real-time Preview**: See your changes instantly
- **Drag & Drop Text Positioning**: Reposition text with mouse or touch
- **ImageMagick Integration**: Professional-grade image processing
- **Mobile Responsive**: Works perfectly on all devices
- **Security Features**: Input validation, file type checking, and secure uploads

## 🚀 Quick Start

### Prerequisites

- PHP 7.4 or higher
- ImageMagick extension for PHP
- Web server (Apache/Nginx) or PHP built-in server

### Installation

1. **Clone or download the project**
   ```bash
   git clone https://github.com/yourusername/meme-font-generator.git
   cd meme-font-generator
   ```

2. **Set up directories**
   ```bash
   mkdir uploads generated fonts
   chmod 755 uploads generated fonts
   ```

3. **Install fonts (optional)**
   - Place your font files in the `fonts/` directory:
     - `fonts/impact.ttf` (Impact font)
     - `fonts/arial.ttf` (Arial font)
     - `fonts/comic.ttf` (Comic Sans MS font)
   - If fonts are not available, the system will use system fonts

4. **Start the development server**
   ```bash
   php -S localhost:8000
   ```

5. **Open your browser**
   Navigate to `http://localhost:8000`

## 📁 Project Structure

```
meme-font-generator/
│
├── index.php              # Main application file
├── upload.php             # File upload handler
├── generate.php           # Meme generation with ImageMagick
├── README.md              # This file
│
├── uploads/               # Uploaded images (auto-created)
├── generated/             # Generated memes (auto-created)
├── fonts/                 # Font files (optional)
│
└── assets/
    ├── css/
    │   └── style.css      # Main stylesheet
    └── js/
        └── drag.js        # Drag & drop functionality
```

## 🔧 Configuration

### PHP Requirements

Ensure your PHP installation has the following extensions enabled:

```ini
extension=imagick
extension=fileinfo
extension=gd
```

### Server Configuration

For production deployment, ensure:

1. **File upload limits** in `php.ini`:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 10M
   max_execution_time = 300
   memory_limit = 256M
   ```

2. **Directory permissions**:
   ```bash
   chmod 755 uploads generated fonts
   chmod 644 *.php
   chmod 644 assets/css/* assets/js/*
   ```

## 🎨 How to Use

1. **Upload an Image**
   - Drag and drop an image or click to browse
   - Supported formats: JPG, JPEG, PNG
   - Maximum size: 5MB

2. **Add Text**
   - Enter top and/or bottom text
   - Choose font, size, and colors
   - Use the preview to see changes in real-time

3. **Position Text**
   - Drag the text overlays to desired positions
   - Works on both desktop and mobile devices

4. **Generate Meme**
   - Click "Generate Meme" to create the final image
   - Download your meme or create a new one

## 🔒 Security Features

- **File Upload Security**:
  - MIME type validation
  - File extension checking
  - Image dimension limits
  - Secure filename generation
  - Upload directory isolation

- **Input Validation**:
  - Text length limits
  - HTML entity encoding
  - XSS protection
  - CSRF protection via sessions

- **Server Security**:
  - Security headers
  - Error handling
  - File permission management

## 🐛 Troubleshooting

### Common Issues

**1. ImageMagick not found**
```
Error: ImageMagick extension is not installed
```
**Solution**: Install the ImageMagick extension for PHP:
```bash
# Ubuntu/Debian
sudo apt-get install php-imagick

# CentOS/RHEL
sudo yum install php-imagick

# macOS with Homebrew
brew install imagemagick
pecl install imagick
```

**2. Upload directory not writable**
```
Error: Failed to save the uploaded file
```
**Solution**: Check directory permissions:
```bash
chmod 755 uploads generated
chown www-data:www-data uploads generated  # For Apache
```

**3. Font files not found**
```
Error: Font file not found
```
**Solution**: Either install the fonts or the system will use fallback fonts.

**4. Large images not processing**
```
Error: Memory limit exceeded
```
**Solution**: Increase PHP memory limit in `php.ini`:
```ini
memory_limit = 512M
max_execution_time = 600
```

### Debug Mode

To enable debug mode, edit `upload.php` and `generate.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 🎯 Advanced Features

### Custom Fonts

To add custom fonts:

1. Place font files in the `fonts/` directory
2. Update the font mapping in `generate.php`:
   ```php
   $fontMap = [
       'Impact' => 'fonts/impact.ttf',
       'Arial' => 'fonts/arial.ttf',
       'Comic Sans MS' => 'fonts/comic.ttf',
       'Your Font' => 'fonts/your-font.ttf'
   ];
   ```

### API Integration

The application can be extended to provide API endpoints:

```php
// Example API endpoint
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'image_url' => $generatedImagePath
]);
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🙏 Acknowledgments

- ImageMagick for powerful image processing
- Google Fonts for web fonts
- Modern CSS Grid and Flexbox for responsive design
- Vanilla JavaScript for lightweight, dependency-free functionality

## 📞 Support

If you encounter any issues or have questions:

1. Check the troubleshooting section above
2. Review the error logs
3. Open an issue on GitHub
4. Contact the development team

---

**Happy Meme Making! 🎭✨** 