<?php
require_once 'include/db_connection.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $booking_id = $_POST['booking_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'] ?? null;

    // Validate rating
    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = "Invalid rating value";
        header("Location: booking_history.php");
        exit;
    }

    $con = getDBConnection();

    // Check if review already exists
    $check_sql = "SELECT id FROM booking_reviews WHERE booking_id = ? AND user_id = ?";
    $check_stmt = $con->prepare($check_sql);
    $check_stmt->bind_param("ii", $booking_id, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Update existing review
        $update_sql = "UPDATE booking_reviews SET rating = ?, review = ? WHERE booking_id = ? AND user_id = ?";
        $stmt = $con->prepare($update_sql);
        $stmt->bind_param("isii", $rating, $review, $booking_id, $user_id);
    } else {
        // Insert new review
        $insert_sql = "INSERT INTO booking_reviews (booking_id, user_id, rating, review) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($insert_sql);
        $stmt->bind_param("iiis", $booking_id, $user_id, $rating, $review);
    }

    if ($stmt->execute()) {
        $_SESSION['success'] = "Thank you for your review!";
    } else {
        $_SESSION['error'] = "Error submitting review. Please try again.";
    }

    $stmt->close();
    $check_stmt->close();
    $con->close();
}

header("Location: booking_history.php");
exit;
?>