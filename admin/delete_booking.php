<?php
session_start();
require_once("../include/db_connection.php");

// Check if user is logged in and is an admin
// if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
//     $_SESSION['error_message'] = "You must be logged in as admin to perform this action.";
//     header("Location: login.php");
//     exit();
// }

// Get booking ID from URL
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id <= 0) {
    $_SESSION['error_message'] = "Invalid booking ID.";
    header("Location: room_book.php");
    exit();
}

// Get database connection
$con = getDBConnection();

try {
    // Prepare delete statement
    $query = "DELETE FROM room_bookings WHERE id = ?";
    $stmt = $con->prepare($query);
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $con->error);
    }

    // Bind parameters and execute
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['success_message'] = "Booking #$booking_id deleted successfully!";
    } else {
        $_SESSION['error_message'] = "No booking found with ID: $booking_id";
    }

    $stmt->close();
    header("Location: room_book.php");
    exit();

} catch (Exception $e) {
    $_SESSION['error_message'] = "Error: " . $e->getMessage();
    error_log("Delete Booking Error: " . $e->getMessage());
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    header("Location: room_book.php");
    exit();
}
?>