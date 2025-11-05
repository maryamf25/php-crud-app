<?php
/**
 * Database Configuration File
 * This file contains database connection settings
 */

// Database credentials
define('DB_HOST', 'localhost');      // Database server (usually localhost)
define('DB_NAME', 'student_management');  // Database name
define('DB_USER', 'root');           // Database username
define('DB_PASS', '');               // Database password (empty for local XAMPP/WAMP)

/**
 * Create PDO database connection
 * PDO (PHP Data Objects) is a database access layer providing a uniform method
 * of access to multiple databases
 */
try {
    // DSN (Data Source Name) - tells PHP how to connect
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    // Create PDO instance
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    
    // Set PDO attributes for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Optional: Uncomment to test connection
    // echo "Database connected successfully!";
    
} catch (PDOException $e) {
    // If connection fails, show error message
    die("Connection failed: " . $e->getMessage());
}

/**
 * Understanding this file:
 * 
 * 1. define() - Creates constants that can't be changed
 * 2. try-catch - Error handling block
 * 3. new PDO() - Creates database connection object
 * 4. setAttribute() - Configures PDO behavior
 * 5. PDO::ATTR_ERRMODE - Sets error reporting mode
 * 6. PDO::ERRMODE_EXCEPTION - Throws exceptions on errors
 * 7. PDO::FETCH_ASSOC - Returns results as associative arrays
 */
?>