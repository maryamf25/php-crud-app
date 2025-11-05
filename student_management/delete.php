<?php
/**
 * DELETE.PHP - Delete Student (DELETE Operation)
 * This page handles the deletion of student records
 * 
 * IMPORTANT: This is a dangerous operation and should always have:
 * 1. Confirmation dialog (handled in index.php with JavaScript)
 * 2. Proper validation
 * 3. Error handling
 */

require_once 'config.php';

/**
 * Get student ID from URL
 * We use GET for delete because it's accessed via a link
 * 
 * Security Note: In production apps, use POST with CSRF tokens
 * to prevent unauthorized deletions via malicious links
 */
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $student_id = $_GET['id'];
    
    try {
        /**
         * Two-step process:
         * 1. First check if student exists
         * 2. Then delete if found
         */
        
        // Step 1: Verify student exists
        $stmt = $pdo->prepare("SELECT name FROM students WHERE id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        
        if ($student) {
            // Step 2: Delete the student
            $delete_stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $delete_stmt->execute([$student_id]);
            
            // Redirect with success message
            $message = "Student '{$student['name']}' deleted successfully!";
            header("Location: index.php?message=" . urlencode($message));
            exit();
            
        } else {
            // Student not found
            header("Location: index.php?message=Student not found");
            exit();
        }
        
    } catch (PDOException $e) {
        // If error occurs during deletion
        $message = "Error deleting student: " . $e->getMessage();
        header("Location: index.php?message=" . urlencode($message));
        exit();
    }
    
} else {
    // If no valid ID provided
    header("Location: index.php?message=Invalid student ID");
    exit();
}

/**
 * Understanding DELETE operation:
 * 
 * 1. DELETE FROM table_name WHERE condition
 *    - Permanently removes rows from database
 *    - ALWAYS use WHERE clause to specify which row(s)
 *    - Without WHERE, ALL rows will be deleted!
 * 
 * 2. Best Practices:
 *    - Always verify the record exists before deleting
 *    - Confirm action with user (JavaScript confirm dialog)
 *    - Log deletions for audit trail
 *    - Consider "soft delete" (marking as deleted instead of removing)
 * 
 * 3. Soft Delete Alternative:
 *    Instead of: DELETE FROM students WHERE id = ?
 *    Use: UPDATE students SET is_deleted = 1 WHERE id = ?
 *    This keeps the data but marks it as deleted
 * 
 * 4. CASCADE DELETE:
 *    If a student has related records (grades, attendance):
 *    - Define ON DELETE CASCADE in foreign key constraints
 *    - Or manually delete related records first
 */
?>