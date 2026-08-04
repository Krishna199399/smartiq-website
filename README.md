# SmartIQ Educational Products Website

## 📋 Project Overview
A dynamic PHP-based website showcasing educational technology products and solutions including Digital Library, Digital Classroom, LMS, Smart Bot, MDM (Mobile Device Management), and various DSERT/NCERT educational content.

---

## 🛠️ Tech Stack

### Backend
- **PHP** - Server-side scripting (7.0+ recommended)
- **MySQL** - Database (if used)

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Styling and animations
- **JavaScript** - Interactive features
- **Bootstrap** - Responsive framework
- **jQuery** - DOM manipulation
- **Font Awesome** - Icons

### Libraries & Frameworks
- **Custom CSS** - In `css/` folder
- **Custom JavaScript** - In `js/` folder
- **Web Fonts** - In `webfonts/` folder

---

## ✨ Key Features

### 🎓 Educational Products Pages
- **Digital Library (digital-library.php)** - Digital library solution
- **Digital Classroom (digital-classroom.php)** - Interactive classroom tech
- **Digital Content (digital-content.php, digitalcontent-2.php)** - Educational content platform
- **LMS (lms.php)** - Learning Management System
- **MDM (mdm.php)** - Mobile Device Management
- **Smart Bot (smart-bot.php)** - AI-powered educational bot
- **Smart Pro (smart-pro.php)** - Professional educational tools
- **Code STEM (code-stem.php)** - STEM education coding platform
- **SmartIQ Meet (smartiq-meet.php)** - Video conferencing solution

### 📚 Educational Content
- **DSERT English (dserteng/)** - Karnataka DSERT English content
- **DSERT Kannada (dsertkan/)** - Karnataka DSERT Kannada content
- **DSERT Urdu (dserturdu/)** - Karnataka DSERT Urdu content
- **NCERT (ncert/)** - National NCERT content
- **Prajalp (prajalp.php)** - Project Prajalp information

### 🌐 General Pages
- **Home (index.php)** - Landing page
- **About (about.php)** - Company information
- **Contact (contact.php)** - Contact form
- **Gallery (gallery.php)** - Image gallery
- **Resources (resources.php)** - Educational resources
- **Pricing (price.php)** - Product pricing
- **Demo (demo.php)** - Product demonstrations
- **Downloads (downloads_iscribe.php)** - iScribe downloads

### 📱 Mobile Apps
- **SmartanApp/** - Mobile application related content

---

## 💻 System Requirements

### Required Software
- **PHP:** 7.0+ (Recommended: 7.4 or 8.0)
- **Web Server:** Apache or Nginx
- **MySQL:** 5.7+ (if database is used)
- **Web Browser:** Modern browser (Chrome, Firefox, Edge, Safari)

### Optional Tools
- **XAMPP/WAMP** - Local development environment
- **Composer** - PHP dependency manager (if used)
- **phpMyAdmin** - Database management

### PHP Extensions
- mysqli (if using MySQL)
- mbstring
- openssl
- curl
- gd (for image processing)
- json

---

## 🚀 Installation & Setup

### Method 1: Using XAMPP (Recommended)

#### Step 1: Install XAMPP
- Download from: https://www.apachefriends.org/
- Install XAMPP

#### Step 2: Copy Project
```bash
# Copy project to XAMPP htdocs
Copy to: C:\xampp\htdocs\smartiq\

# Or keep in current location and create virtual host
```

#### Step 3: Configure Virtual Host (Optional)

**Edit: C:\xampp\apache\conf\extra\httpd-vhosts.conf**
```apache
<VirtualHost *:80>
    DocumentRoot "d:/smart/projects/5-SmartIQ-Website-PHP"
    ServerName smartiq.local
    <Directory "d:/smart/projects/5-SmartIQ-Website-PHP">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**Edit: C:\Windows\System32\drivers\etc\hosts**
```
127.0.0.1 smartiq.local
```

#### Step 4: Start Apache & MySQL
- Open XAMPP Control Panel
- Start Apache
- Start MySQL (if database is required)

#### Step 5: Database Setup (If Required)
```sql
-- Create database
CREATE DATABASE smartiq_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Import SQL file if available
-- Use phpMyAdmin or MySQL command line
```

#### Step 6: Configure Database Connection

**Look for database config file (common names):**
- `config.php`
- `db_config.php`
- `inc/config.php`
- `includes/config.php`

**Edit database credentials:**
```php
<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'smartiq_db';

$conn = mysqli_connect($host, $username, $password, $database);
?>
```

#### Step 7: Access Website
- **Via XAMPP:** http://localhost/smartiq/
- **Via Virtual Host:** http://smartiq.local/

---

### Method 2: Using PHP Built-in Server

#### Step 1: Navigate to Project
```bash
cd d:\smart\projects\5-SmartIQ-Website-PHP
```

#### Step 2: Start PHP Server
```bash
php -S localhost:8080
```

#### Step 3: Access Website
- Visit: **http://localhost:8080**

**Note:** This method is for development only. Not recommended for production.

---

### Method 3: Using WAMP

#### Step 1: Install WAMP
- Download from: http://www.wampserver.com/

#### Step 2: Copy Project
```bash
Copy to: C:\wamp64\www\smartiq\
```

#### Step 3: Start WAMP Services

#### Step 4: Access Website
- Visit: **http://localhost/smartiq/**

---

## 📁 Project Structure

```
5-SmartIQ-Website-PHP/
├── css/                     # Stylesheets
│   ├── style.css
│   ├── bootstrap.css
│   └── custom.css
│
├── js/                      # JavaScript files
│   ├── main.js
│   ├── jquery.min.js
│   └── bootstrap.min.js
│
├── images/                  # Image assets
│   ├── logo.png
│   ├── products/
│   └── gallery/
│
├── webfonts/               # Font files
│   ├── fontawesome/
│   └── custom-fonts/
│
├── inc/                    # Include files (likely)
│   ├── header.php
│   ├── footer.php
│   ├── config.php
│   └── functions.php
│
├── dserteng/               # DSERT English content
├── dsertkan/               # DSERT Kannada content
├── dserturdu/              # DSERT Urdu content
├── ncert/                  # NCERT content
├── SmartanApp/             # Mobile app resources
├── smartiq/                # SmartIQ specific files
├── rar/                    # Compressed files/downloads
│
├── index.php               # Homepage
├── about.php               # About page
├── contact.php             # Contact form
├── digital-library.php     # Digital Library product
├── digital-classroom.php   # Digital Classroom product
├── digital-content.php     # Digital Content product
├── digitalcontent-2.php    # Digital Content variant
├── lms.php                 # LMS product
├── mdm.php                 # MDM product
├── smart-bot.php           # Smart Bot product
├── smart-pro.php           # Smart Pro product
├── code-stem.php           # Code STEM product
├── smartiq-meet.php        # SmartIQ Meet product
├── prajalp.php             # Prajalp project
├── downloads_iscribe.php   # iScribe downloads
├── gallery.php             # Image gallery
├── resources.php           # Resources page
├── price.php               # Pricing page
├── demo.php                # Demo page
├── demo.php.save           # Backup file
│
└── README.md               # This file
```

---

## 🔧 Configuration

### 1. Update Site Information

**Edit common include files:**
```php
// inc/config.php
<?php
define('SITE_NAME', 'SmartIQ');
define('SITE_URL', 'http://localhost/smartiq/');
define('CONTACT_EMAIL', 'info@smartiq.com');
define('CONTACT_PHONE', '+91 1234567890');
?>
```

### 2. Configure Contact Form

**Edit contact.php:**
```php
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
    // Email configuration
    $to = 'info@smartiq.com';
    $subject = 'Contact Form Submission';
    
    // Send email
    mail($to, $subject, $message);
}
?>
```

### 3. Database Configuration

**Check for database connection file:**
```php
// inc/db_config.php or config.php
<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'smartiq_db';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

### 4. Update Navigation

**Edit header.php or navigation in each PHP file:**
```php
<nav class="navbar navbar-expand-lg">
    <ul class="navbar-nav">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About</a></li>
        <li class="dropdown">
            <a href="#">Products</a>
            <ul class="dropdown-menu">
                <li><a href="digital-library.php">Digital Library</a></li>
                <li><a href="digital-classroom.php">Digital Classroom</a></li>
                <li><a href="lms.php">LMS</a></li>
                <!-- More products -->
            </ul>
        </li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>
```

---

## 🎨 Customization

### Change Styling

**Edit css/style.css:**
```css
/* Primary colors */
:root {
    --primary-color: #007bff;
    --secondary-color: #6c757d;
}

/* Update company branding */
.logo {
    width: 200px;
}

.header {
    background-color: var(--primary-color);
}
```

### Add New Product Page

1. Copy existing product page (e.g., lms.php)
2. Rename to new product name
3. Update content
4. Add to navigation menu

### Update Educational Content

**DSERT/NCERT Folders:**
- Add new PDF files to respective folders
- Update links in PHP pages
- Ensure proper file permissions

---

## 📱 Responsive Design

Website includes responsive design for:
- ✅ Desktop (1920px+)
- ✅ Laptop (1366px+)
- ✅ Tablet (768px+)
- ✅ Mobile (320px+)

**Test responsiveness:**
```bash
# Browser DevTools
F12 → Toggle Device Toolbar → Test different devices
```

---

## 🐛 Troubleshooting

### Common Issues

**1. PHP Files Download Instead of Execute**
- Ensure PHP is installed and enabled
- Check Apache configuration
- Verify .htaccess allows PHP execution

**2. Database Connection Failed**
```php
// Check credentials in config file
// Verify MySQL service is running
// Test connection:
<?php
$conn = mysqli_connect('localhost', 'root', '', 'smartiq_db');
if (!$conn) {
    die("Failed: " . mysqli_connect_error());
}
echo "Connected successfully!";
?>
```

**3. Contact Form Not Sending Emails**
```php
// Configure PHP mail settings in php.ini
// Or use PHPMailer for better email handling
// Alternative: Use third-party email services (SendGrid, Mailgun)
```

**4. Images Not Loading**
```php
// Check file paths
<img src="images/logo.png" alt="Logo">

// Use absolute path
<img src="<?php echo SITE_URL; ?>images/logo.png" alt="Logo">
```

**5. Permission Errors**
```bash
# Set proper permissions (Linux)
chmod 755 dserteng dsertkan dserturdu ncert
chmod 644 *.php

# Windows: Ensure read permissions for IIS_IUSRS
```

**6. .htaccess Not Working**
```apache
# Verify mod_rewrite is enabled in Apache
# httpd.conf: LoadModule rewrite_module modules/mod_rewrite.so

# Basic .htaccess
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /smartiq/
</IfModule>
```

---

## 🔒 Security Best Practices

### Essential Security Measures

**1. Sanitize User Inputs**
```php
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
```

**2. Validate Data**
```php
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email");
}
```

**3. Protect Against SQL Injection**
```php
// Use prepared statements
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
```

**4. Prevent XSS Attacks**
```php
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');
```

**5. Secure File Uploads**
```php
$allowed_types = array('pdf', 'doc', 'docx');
$file_ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
if (!in_array($file_ext, $allowed_types)) {
    die("Invalid file type");
}
```

**6. Protect Sensitive Files**
```apache
# .htaccess - Protect config files
<FilesMatch "^(config|db_config)\.php$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

**7. Use HTTPS**
- Install SSL certificate
- Force HTTPS redirect

---

## 📊 Performance Optimization

### Optimization Techniques

**1. Enable PHP OpCache**
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=128
```

**2. Enable Gzip Compression**
```apache
# .htaccess
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript
</IfModule>
```

**3. Browser Caching**
```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType text/javascript "access plus 1 month"
</IfModule>
```

**4. Optimize Images**
- Compress images before upload
- Use appropriate formats (WebP, JPEG, PNG)
- Lazy load images

**5. Minify CSS/JS**
```bash
# Use minification tools
# Online: cssminifier.com, javascript-minifier.com
```

**6. Database Optimization**
```sql
-- Add indexes for faster queries
CREATE INDEX idx_product_name ON products(name);

-- Optimize tables regularly
OPTIMIZE TABLE products;
```

---

## 🌐 Deployment

### Deploy to Production Server

**1. Via FTP/SFTP:**
```bash
# Upload all files via FileZilla or similar
# Set proper permissions
# Import database
# Update config file with production credentials
```

**2. Via cPanel:**
- Login to cPanel
- Use File Manager
- Upload ZIP and extract
- Import database via phpMyAdmin
- Update configuration

**3. Configuration for Production:**
```php
// config.php
define('ENVIRONMENT', 'production');
define('DB_HOST', 'your-production-host');
define('DB_USER', 'your-production-user');
define('DB_PASS', 'your-production-password');
define('SITE_URL', 'https://www.smartiq.com/');

// Disable error display
ini_set('display_errors', 0);
error_reporting(0);
```

---

## 📚 Additional Resources
- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Bootstrap Documentation](https://getbootstrap.com/docs/)
- [jQuery Documentation](https://api.jquery.com/)

---

## 📦 Educational Content

### DSERT Content
- **English:** dserteng/ folder
- **Kannada:** dsertkan/ folder  
- **Urdu:** dserturdu/ folder

### NCERT Content
- **Location:** ncert/ folder
- **Subjects:** Multiple subjects and standards

### Downloads
- Check downloads_iscribe.php for iScribe app downloads
- RAR archives in rar/ folder

---

## 🆘 Support
For technical support:
- Check PHP error logs
- Review Apache error logs
- Contact development team

---

## 📄 License
Proprietary - All rights reserved

---

**Last Updated:** August 2026
**Version:** 1.0.0
**Type:** Dynamic PHP Website
**Purpose:** Educational Technology Products & Solutions
