<?php
/**
 * CREATE.PHP - Add New Student (CREATE Operation)
 * This page handles the form to add new students to the database
 */

require_once 'config.php';

// Initialize variables for form fields and errors
$name = $email = $course = $age = '';
$errors = [];

/**
 * Check if form was submitted
 * $_SERVER['REQUEST_METHOD'] tells us if it's a GET or POST request
 * POST means form was submitted
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Fetch and sanitize input data from the form
    // $_POST is a superglobal array containing form data
    // trim() removes whitespace from beginning and end
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $age = trim($_POST['age']);
    
    // VALIDATION - Check if data is correct
    
    // Check if name is empty
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    // Check if email is empty
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check if email format is valid
        $errors[] = "Invalid email format";
    }
    
    // Check if course is empty
    if (empty($course)) {
        $errors[] = "Course is required";
    }
    
    // Check if age is valid
    if (empty($age)) {
        $errors[] = "Age is required";
    } elseif (!is_numeric($age) || $age < 1 || $age > 150) {
        $errors[] = "Age must be a valid number between 1 and 150";
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        try {
            /**
             * PREPARED STATEMENT - Prevents SQL Injection
             * 
             * SQL Injection is when hackers insert malicious SQL code
             * Example: If user enters: "; DROP TABLE students; --
             * 
             * Prepared statements use placeholders (?) instead of direct values
             * PHP sends the SQL and data separately, preventing injection
             */
            $sql = "INSERT INTO students (name, email, course, age) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Execute with actual values
            // The values replace the ? placeholders in order
            $stmt->execute([$name, $email, $course, $age]);
            
            // Redirect to main page with success message
            header("Location: index.php?message=Student added successfully!");
            exit();
            
        } catch (PDOException $e) {
            // If email already exists (UNIQUE constraint) or other error
            if ($e->getCode() == 23000) {
                $errors[] = "This email is already registered";
            } else {
                $errors[] = "Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .error-box ul {
            margin-left: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-weight: bold;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Add New Student</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo ($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <!-- 
            HTML FORM
            method="POST" - sends data securely (not visible in URL)
            action="" - submits to the same page
        -->
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       placeholder="Enter student name"
                       value="<?php echo ($name); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       placeholder="student@example.com"
                       value="<?php echo ($email); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="course">Course *</label>
                <input type="text" 
                       id="course" 
                       name="course" 
                       placeholder="e.g., Computer Science"
                       value="<?php echo ($course); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="age">Age *</label>
                <input type="number" 
                       id="age" 
                       name="age" 
                       placeholder="Enter age"
                       min="1" 
                       max="150"
                       value="<?php echo ($age); ?>"
                       required>
            </div>
            
            <div class="button-group">
                <button type="submit" class="btn btn-primary">💾 Save Student</button>
                <a href="index.php" class="btn btn-secondary">❌ Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>