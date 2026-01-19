<?php
require_once 'include/db_connection.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_GET['token']) && isset($_GET['email'])) {
    $token = $_GET['token'];
    $email = $_GET['email'];
    
    try {
        $dbh = getDBConnection();
        
        // Check valid token
        $stmt = $dbh->prepare("
            SELECT * FROM tbluser_verification 
            WHERE email = ? 
            AND token = ? 
            AND expires_at > NOW()
        ");
        $stmt->bind_param("ss", $email, $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows > 0) {
            // Verify user
            $updateStmt = $dbh->prepare("UPDATE tblusers SET is_verified = 1 WHERE EmailId = ?");
            $updateStmt->bind_param("s", $email);
            $updateStmt->execute();
            
            // Delete verification token
            $deleteStmt = $dbh->prepare("DELETE FROM tbluser_verification WHERE email = ?");
            $deleteStmt->bind_param("s", $email);
            $deleteStmt->execute();
            
            $_SESSION['login_message'] = "Email verified successfully! You can now login.";
            header("Location: login.php");
        } else {
            $_SESSION['error'] = "Invalid or expired verification link.";
            header("Location: register.php");
        }
        exit();
        
    } catch(Exception $e) {
        $_SESSION['error'] = "Verification failed. Please try again.";
        header("Location: register.php");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}

?>