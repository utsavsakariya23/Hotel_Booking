<?php
require_once '../include/db_connection.php';
$con = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Invalid request method";
    header("Location: user_enquiry.php");
    exit();
}

// Validate and sanitize inputs
$enquiry_id = isset($_POST['enquiry_id']) ? intval($_POST['enquiry_id']) : 0;
$reply_message = isset($_POST['reply_message']) ? trim($_POST['reply_message']) : '';

if ($enquiry_id <= 0 || strlen($reply_message) < 10) {
    $_SESSION['error_message'] = "Invalid input data. Reply must be at least 10 characters.";
    header("Location: reply_user_enquiry.php?id=$enquiry_id");
    exit();
}

try {
    // Update the enquiry with reply
    $query = "UPDATE user_enquiries 
              SET reply_message = ?, status = 'replied', replied_at = NOW() 
              WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("si", $reply_message, $enquiry_id);
    
    if ($stmt->execute()) {
        // Send email notification to user (implementation depends on your mail setup)
        // $enquiry = getEnquiryById($enquiry_id);
        // sendEmailNotification($enquiry['email'], "Re: ".$enquiry['subject'], $reply_message);
        
        $_SESSION['success_message'] = "Reply sent successfully!";
        header("Location: user_enquiry.php");
        exit();
    } else {
        throw new Exception("Database error: " . $stmt->error);
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = "Error processing your reply: " . $e->getMessage();
    header("Location: reply_user_enquiry.php?id=$enquiry_id");
    exit();
}