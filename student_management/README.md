# Student Management System - CRUD Application

A complete PHP CRUD (Create, Read, Update, Delete) application for managing student records with MySQL database integration.

## 📋 Table of Contents
- [Features](#features)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Understanding the Code](#understanding-the-code)
- [Security Features](#security-features)
- [Troubleshooting](#troubleshooting)

## ✨ Features

- ✅ **Create**: Add new student records with validation
- ✅ **Read**: Display all students in a formatted table
- ✅ **Update**: Edit existing student information
- ✅ **Delete**: Remove students with confirmation dialog
- ✅ **Input Validation**: Server-side validation for all fields
- ✅ **Security**: Protected against SQL injection using prepared statements
- ✅ **Responsive Design**: Modern, user-friendly interface
- ✅ **Error Handling**: Comprehensive error messages

## 🔧 Prerequisites

Before you begin, ensure you have the following installed:

1. **Web Server** (Choose one):
   - [XAMPP](https://www.apachefriends.org/) (Recommended for Windows)
   - [WAMP](https://www.wampserver.com/) (Windows)
   - [MAMP](https://www.mamp.info/) (Mac)
   - LAMP (Linux)

2. **Components Needed**:
   - Apache Web Server
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - phpMyAdmin (usually included)

## 📥 Installation

### Step 1: Install XAMPP (or your preferred stack)

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install with default settings
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Copy Project Files

1. Locate your `htdocs` folder:
   - **Windows**: `C:\xampp\htdocs\`
   - **Mac**: `/Applications/XAMPP/htdocs/`
   - **Linux**: `/opt/lampp/htdocs/`

2. Create project folder:
   ```
   htdocs/
   └── student_management/
       ├── config.php
       ├── index.php
       ├── create.php
       ├── update.php
       └── delete.php
   ```

3. Copy all PHP files into this folder

### Step 3: Configure Database Connection

Open `config.php` and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_management');
define('DB_USER', 'root');
define('DB_PASS', '');  // Empty for XAMPP, update if different
```

## 🗄️ Database Setup

### Method 1: Using phpMyAdmin (GUI)

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Database name: `student_management`
4. Collation: `utf8mb4_general_ci`
5. Click "Create"
6. Select the database
7. Go to "SQL" tab
8. Paste and execute this SQL:

```sql
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100),
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data (optional)
INSERT INTO students (name, email, course, age) VALUES
('Alice Johnson', 'alice@example.com', 'Computer Science', 20),
('Bob Smith', 'bob@example.com', 'Mathematics', 22),
('Charlie Brown', 'charlie@example.com', 'Physics', 19);
```

### Method 2: Using MySQL Command Line

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE student_management;

# Use the database
USE student_management;

# Create table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100),
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Verify Setup

1. Open browser
2. Navigate to: `http://localhost/student_management/index.php`
3. You should see the Student Management System homepage

## 🚀 Usage

### Adding a Student

1. Click "➕ Add New Student" button
2. Fill in all required fields:
   - Full Name
   - Email Address
   - Course
   - Age
3. Click "💾 Save Student"
4. You'll be redirected to the main page

### Viewing Students

- Main page (`index.php`) displays all students in a table
- Shows: ID, Name, Email, Course, Age, Created Date

### Editing a Student

1. Click "✏️ Edit" button next to any student
2. Form will be pre-filled with current data
3. Modify desired fields
4. Click "✅ Update Student"

### Deleting a Student

1. Click "🗑️ Delete" button next to any student
2. Confirm deletion in the popup dialog
3. Student will be removed permanently

## 📁 Project Structure

```
student_management/
│
├── config.php           # Database configuration & PDO connection
│   ├── Database credentials (host, name, user, password)
│   ├── PDO instance creation
│   └── Error handling
│
├── index.php            # Main page - READ operation
│   ├── Fetches all students from database
│   ├── Displays data in HTML table
│   └── Links to create/update/delete pages
│
├── create.php           # Add student - CREATE operation
│   ├── HTML form for new student
│   ├── Input validation (server-side)
│   ├── INSERT query with prepared statements
│   └── Error handling
│
├── update.php           # Edit student - UPDATE operation
│   ├── Fetches student data by ID
│   ├── Pre-fills form with current values
│   ├── UPDATE query with prepared statements
│   └── Validation & error handling
│
└── delete.php           # Remove student - DELETE operation
    ├── Retrieves student ID from URL
    ├── Verifies student exists
    ├── DELETE query with prepared statements
    └── Redirects with confirmation message
```

## 🧠 Understanding the Code

### Database Connection (config.php)

```php
// PDO (PHP Data Objects) provides:
// 1. Database abstraction layer
// 2. Prepared statements (security)
// 3. Exception handling

$pdo = new PDO($dsn, $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

**Why PDO?**
- ✅ Supports multiple databases (MySQL, PostgreSQL, SQLite)
- ✅ Prepared statements prevent SQL injection
- ✅ Object-oriented interface
- ✅ Better error handling

### Prepared Statements

**Unsafe (vulnerable to SQL injection):**
```php
// ❌ NEVER DO THIS!
$sql = "SELECT * FROM students WHERE id = $id";
```

**Safe (using prepared statements):**
```php
// ✅ SECURE
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
```

**How it works:**
1. SQL query sent to database with placeholders (`?`)
2. Database compiles and optimizes the query
3. Values sent separately
4. Database executes with values - no injection possible!

### Form Handling

```php
// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    // Validate
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // If no errors, process
    if (empty($errors)) {
        // Insert/Update database
    }
}
```

### CRUD Operations Explained

#### CREATE (Insert)
```php
$sql = "INSERT INTO students (name, email, course, age) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$name, $email, $course, $age]);
```

#### READ (Select)
```php
// Fetch all
$stmt = $pdo->prepare("SELECT * FROM students");
$stmt->execute();
$students = $stmt->fetchAll();

// Fetch one
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();
```

#### UPDATE (Modify)
```php
$sql = "UPDATE students SET name = ?, email = ?, course = ?, age = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$name, $email, $course, $age, $id]);
```

#### DELETE (Remove)
```php
$stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);
```

## 🔒 Security Features

### 1. SQL Injection Prevention
- ✅ All queries use prepared statements
- ✅ User input never directly in SQL
- ✅ Database validates data types

### 2. XSS Prevention
```php
// Escape output to prevent XSS attacks
echo htmlspecialchars($student['name']);
```

### 3. Input Validation
- Server-side validation for all fields
- Email format validation
- Age range validation
- Required field checks

### 4. Error Handling
```php
try {
    // Database operation
} catch (PDOException $e) {
    // Handle error gracefully
    $message = "Error: " . $e->getMessage();
}
```

## 🐛 Troubleshooting

### Error: "Connection failed"
**Solution:**
1. Check XAMPP Apache and MySQL are running
2. Verify database credentials in `config.php`
3. Ensure database exists in phpMyAdmin

### Error: "Table 'students' doesn't exist"
**Solution:**
1. Run the SQL script to create table
2. Refresh phpMyAdmin
3. Verify table exists in `student_management` database

### Error: "Call to undefined function mysql_connect()"
**Solution:**
- Using old MySQL extension (deprecated)
- Use PDO or MySQLi instead
- Code provided already uses PDO ✅

### Page shows blank/white screen
**Solution:**
1. Enable error reporting:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```
2. Check Apache error logs in XAMPP
3. Verify PHP syntax (use IDE like VS Code)

### CSS not loading
**Solution:**
- CSS is inline (in `<style>` tags)
- If external CSS, check file path
- Clear browser cache (Ctrl+F5)

### "Permission denied" errors
**Solution:**
1. Check file permissions (755 for folders, 644 for files)
2. Ensure Apache has read access
3. Run XAMPP as administrator (Windows)

## 📚 Additional Resources

### Learning PHP
- [PHP Official Documentation](https://www.php.net/manual/en/)
- [W3Schools PHP Tutorial](https://www.w3schools.com/php/)
- [PHP The Right Way](https://phptherightway.com/)

### PDO Documentation
- [PDO Official Guide](https://www.php.net/manual/en/book.pdo.php)
- [Prepared Statements](https://www.php.net/manual/en/pdo.prepared-statements.php)

### Security Best Practices
- [OWASP PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)
- [SQL Injection Prevention](https://www.php.net/manual/en/security.database.sql-injection.php)

## 🎯 Next Steps

After mastering this project, consider:

1. **Add Authentication**
   - User login/register system
   - Session management
   - Role-based access control

2. **Advanced Features**
   - Search functionality
   - Pagination for large datasets
   - Export to CSV/PDF
   - Image upload for student photos

3. **Learn Frameworks**
   - Laravel (most popular PHP framework)
   - CodeIgniter (lightweight)
   - Symfony (enterprise-level)

4. **API Development**
   - Build RESTful API
   - JSON responses
   - JWT authentication

5. **Front-end Integration**
   - AJAX for dynamic updates
   - Vue.js/React integration
   - Real-time features with WebSockets

## 📝 Notes for Presentation

### Demo Script (10-15 minutes)

**Minutes 0-2: Introduction**
- Show project overview
- Explain CRUD concept
- Show database structure in phpMyAdmin

**Minutes 2-4: CREATE**
- Navigate to create.php
- Fill form with sample data
- Show validation by submitting empty form
- Submit valid data

**Minutes 4-6: READ**
- Return to index.php
- Point out newly added student
- Explain table structure
- Show "Created At" timestamp

**Minutes 6-8: UPDATE**
- Click Edit on a student
- Show pre-filled form
- Change some values
- Submit and verify changes

**Minutes 8-10: DELETE**
- Click Delete on a student
- Show confirmation dialog
- Confirm deletion
- Verify student removed

**Minutes 10-12: Security Discussion**
- Open config.php in editor
- Explain prepared statements
- Show validation code
- Discuss why security matters

**Minutes 12-15: Q&A**
- Answer questions
- Show code highlights
- Discuss potential improvements

## ✅ Checklist Before Demo

- [ ] XAMPP running (Apache + MySQL)
- [ ] Database created and populated
- [ ] All files in htdocs/student_management/
- [ ] Test each operation works
- [ ] Browser bookmarks ready
- [ ] Code editor open with files
- [ ] phpMyAdmin open in browser tab
- [ ] Presentation slides ready
- [ ] Have sample data prepared

## 🤝 Contributing

This is an educational project. Feel free to:
- Add new features
- Improve security
- Enhance UI/UX
- Fix bugs
- Add documentation

## 📄 License

This project is created for educational purposes. Feel free to use and modify for learning.

---

**Created for PHP Fundamentals Assignment**  
*Complete CRUD Application with Database Integration*

---

## 📞 Support

If you encounter issues:
1. Check [Troubleshooting](#troubleshooting) section
2. Review error messages carefully
3. Verify all setup steps completed
4. Check XAMPP logs for errors

Good luck with your presentation! 🎉