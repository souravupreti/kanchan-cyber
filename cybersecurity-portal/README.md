# CyberGuard - Cybersecurity Awareness Portal

A comprehensive, dark-themed cybersecurity awareness portal built with PHP, MySQL, HTML, CSS, and JavaScript. Designed as a college project to educate users about cyber threats, best practices, and security awareness.

## 🎯 Features

- **Hero Section**: Matrix-style animated binary rain background using HTML5 Canvas
- **Cyber Threats Database**: Displays common threats (Phishing, Ransomware, DDoS, etc.) with severity levels
- **Safety Tips**: Interactive, expandable cybersecurity best practices
- **Quiz System**: 5-question multiple-choice quiz with instant scoring and feedback
- **Incident Reporting**: Form to report cyber incidents to the database
- **Contact Form**: General inquiries and support messaging
- **Responsive Design**: Fully responsive with hamburger menu for mobile
- **Dark Hacker Theme**: Neon green & cyan accents on black background with glowing effects
- **Form Validation**: Client-side and server-side validation on all forms

## 🛠️ Tech Stack

- **Backend**: PHP with MySQLi prepared statements
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (vanilla)
- **Animations**: Canvas API for matrix effect, CSS transitions & animations
- **Security**: Input sanitization, parameterized queries, XSS prevention

## 📁 Folder Structure

```
cybersecurity-portal/
├── config.php              # Database configuration
├── index.php              # Home page with matrix animation
├── threats.php            # Cyber threats listing
├── tips.php               # Safety tips (expandable)
├── quiz.php               # Interactive quiz
├── report.php             # Incident reporting form
├── contact.php            # Contact & About page
├── database.sql           # Database schema & sample data
├── css/
│   └── style.css          # Dark theme styling
├── js/
│   ├── main.js            # Navigation & form validation
│   ├── matrix.js          # Matrix rain animation
│   └── quiz.js            # Quiz functionality
└── images/                # Image assets (optional)
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Web server (Apache, Nginx, etc.)
- Modern web browser

### Step 1: Setup Database

1. Open your MySQL client (phpMyAdmin, MySQL CLI, etc.)
2. Execute the SQL script:
   ```bash
   mysql -u root -p < database.sql
   ```
   Or copy-paste the contents of `database.sql` in phpMyAdmin

3. Database created: `cybersecurity_portal`
4. Tables created:
   - `threats` - Cyber threats database
   - `tips` - Safety tips
   - `quiz_questions` - Quiz questions
   - `quiz_options` - Quiz answer options
   - `incident_reports` - User incident reports
   - `contact_messages` - Contact form submissions

### Step 2: Configure Database Connection

Edit `config.php` and update database credentials:

```php
define('DB_HOST', 'localhost');     // Your host
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_NAME', 'cybersecurity_portal');
```

### Step 3: Deploy Files

1. Extract all files to your web root:
   - **Apache**: `/var/www/html/cybersecurity-portal/`
   - **Nginx**: `/var/www/cybersecurity-portal/`
   - **XAMPP**: `C:\xampp\htdocs\cybersecurity-portal\`

2. Ensure proper file permissions:
   ```bash
   chmod -R 755 cybersecurity-portal/
   ```

### Step 4: Access the Portal

Open your browser and navigate to:
```
http://localhost/cybersecurity-portal/
# or
http://localhost/cybersecurity-portal/index.php
```

## 📖 Usage Guide

### Home Page
- Matrix-style animated background
- Feature highlights with links to main sections
- Quick statistics about portal content

### Threats Page
- View all cyber threats from database
- Each threat shows:
  - Icon emoji
  - Category badge
  - Description
  - Severity level (High/Medium/Low) with color coding

### Tips Page
- Expandable/collapsible security tips
- Organized by category
- Click any tip to expand details
- Implementation suggestions provided

### Quiz Page
- 5 randomized questions from database
- Multiple choice format with radio buttons
- Answer validation before submission
- Instant score calculation
- Performance feedback and recommendations

### Report Incident Page
- Form to report cyber incidents
- Fields:
  - Name (required)
  - Email (validated)
  - Attack type dropdown (9 types available)
  - Description (minimum 20 characters)
- Confirmation message with report ID
- Data saved to database

### Contact Page
- About CyberGuard information
- Contact form for inquiries
- FAQ section with expandable items
- Multiple contact methods

## 🎨 Design Highlights

### Color Scheme
- **Primary Dark**: `#0a0e27` - Background
- **Accent Green**: `#00ff41` - Primary highlights
- **Accent Cyan**: `#00ffff` - Secondary highlights
- **Accent Purple**: `#ff006e` - Warning elements

### Typography
- Monospace font: `'Courier New', 'Courier'` - Terminal aesthetic
- Glowing text shadows for neon effect
- Responsive font sizes

### Animations
- **Matrix Rain**: Infinite scrolling binary characters
- **Glitch Effect**: Text glitch animation on headings
- **Pulse**: Subtle pulsing glow effects
- **Expand/Collapse**: Smooth expandable item animations
- **Transitions**: 0.3s cubic-bezier transitions

## 🔒 Security Features

1. **SQL Injection Prevention**
   - Prepared statements with parameterized queries
   - MySQLi parameter binding

2. **XSS Prevention**
   - HTML special characters escaped
   - Input sanitization with `sanitize_input()`
   - htmlspecialchars() on output

3. **Input Validation**
   - Client-side validation (JavaScript)
   - Server-side validation (PHP)
   - Email format validation
   - Required field checking
   - Minimum length requirements

4. **Database Security**
   - UTF8MB4 charset for Unicode support
   - Proper error handling
   - Connection validation

## 📱 Responsive Design

- **Mobile First**: Hamburger menu for screens < 768px
- **Tablet**: Optimized grid layouts
- **Desktop**: Full-width experience with maximum width container
- **Touch Friendly**: Larger tap targets on mobile

## 🧪 Database Sample Data

The `database.sql` file includes:
- 10 pre-populated threats
- 10 pre-populated tips
- 5 quiz questions with 4 options each
- Sample categories and difficulty levels

## 📝 Form Validation

### Contact Form
- Name: Required, minimum 1 character
- Email: Required, valid email format
- Subject: Required
- Message: Required, minimum 10 characters

### Incident Report
- Name: Required
- Email: Required, valid format
- Attack Type: Required, valid selection
- Description: Required, minimum 20 characters

### Quiz
- All questions must be answered before submission
- Visual feedback for unanswered questions

## 🔧 API Endpoints (Backend Routes)

- `index.php` - Home page
- `threats.php` - Threats listing
- `tips.php` - Tips listing
- `quiz.php` - Quiz form & results
- `report.php` - Incident reporting
- `contact.php` - Contact & About

All forms use `POST` method with `$_SERVER['REQUEST_METHOD']` checking.

## 🐛 Debugging

### Enable Error Reporting
In `config.php`:
```php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
```

### Check Database Connection
```php
if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}
```

### Verify Files
Ensure all files are in correct locations:
```bash
ls -la cybersecurity-portal/
```

## 📞 Support

For issues or questions:
1. Check database connection in `config.php`
2. Verify MySQL service is running
3. Check file permissions
4. Review browser console for JavaScript errors
5. Check PHP error logs

## 📄 License & Credits

**College Project** - Cybersecurity Awareness Educational Portal
- Theme Design: Dark hacker aesthetic
- Database: MySQL 5.7+
- Development: PHP, HTML, CSS, JavaScript

## 🎓 Learning Outcomes

This project demonstrates:
- Full-stack web development
- PHP backend development with MySQL
- Database design & queries
- HTML5 & CSS3 styling
- JavaScript interactivity
- Form validation & security
- Responsive web design
- Git version control

---

**Last Updated**: 2024
**Version**: 1.0
**Status**: Production Ready ✓
