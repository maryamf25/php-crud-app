<?php
/**
 * UPDATE.PHP - Edit Student (UPDATE Operation)
 * This page allows editing existing student records
 */

require_once 'config.php';

// Initialize variables
$name = $email = $course = $age = $student_id = '';
$errors = [];
$student = null;

/**
 * Step 1: Get student ID from URL
 * $_GET is a superglobal array containing URL parameters
 * Example: update.php?id=5 means $_GET['id'] = 5
 */
if (isset($_GET['id'])) {
    $student_id = $_GET['id'];
    
    try {
        // Fetch student data to pre-fill the form
        $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        
        // If student not found, redirect
        if (!$student) {
            header("Location: index.php?message=Student not found");
            exit();
        }
        
        // Pre-fill form with current values
        $name = $student['name'];
        $email = $student['email'];
        $course = $student['course'];
        $age = $student['age'];
        
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    // If no ID in URL, redirect to main page
    header("Location: index.php");
    exit();
}

/**
 * Step 2: Handle form submission (when user clicks "Update Student")
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get updated values from form
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $age = trim($_POST['age']);
    $student_id = $_POST['student_id'];  // Hidden field in form
    
    // VALIDATION (same as create.php)
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($course)) {
        $errors[] = "Course is required";
    }
    
    if (empty($age)) {
        $errors[] = "Age is required";
    } elseif (!is_numeric($age) || $age < 1 || $age > 150) {
        $errors[] = "Age must be a valid number between 1 and 150";
    }
    
    // If validation passes, update database
    if (empty($errors)) {
        try {
            /**
             * UPDATE SQL Query
             * SET - specifies which columns to update
             * WHERE - specifies which row to update (VERY IMPORTANT!)
             * Without WHERE, ALL rows would be updated!
             */
            $sql = "UPDATE students SET name = ?, email = ?, course = ?, age = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, $course, $age, $student_id]);
            
            // Redirect with success message
            header("Location: index.php?message=Student updated successfully!");
            exit();
            
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = "This email is already registered to another student";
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
    <title>Edit Student</title>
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
        
        .info-box {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #bee5eb;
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
        
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus {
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
            background: #28a745;
            color: white;
        }
        
        .btn-primary:hover {
            background: #218838;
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
        <h1>✏️ Edit Student</h1>
        
        <div class="info-box">
            📝 Editing student ID: <?php echo htmlspecialchars($student_id); ?>
        </div>
        
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <!-- Hidden field to pass student ID -->
            <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>">
            
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="<?php echo htmlspecialchars($name); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="<?php echo htmlspecialchars($email); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="course">Course *</label>
                <input type="text" 
                       id="course" 
                       name="course" 
                       value="<?php echo htmlspecialchars($course); ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="age">Age *</label>
                <input type="number" 
                       id="age" 
                       name="age" 
                       min="1" 
                       max="150"
                       value="<?php echo htmlspecialchars($age); ?>"
                       required>
            </div>
            
            <div class="button-group">
                <button type="submit" class="btn btn-primary">✅ Update Student</button>
                <a href="index.php" class="btn btn-secondary">❌ Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>