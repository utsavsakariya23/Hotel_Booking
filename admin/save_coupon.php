<?php
require_once '../include/db_connection.php';
$con = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code']);
    $description = trim($_POST['description']);
    $discount_type = $_POST['discount_type'];
    $discount_value = floatval($_POST['discount_value']);
    $min_subtotal = !empty($_POST['min_subtotal']) ? floatval($_POST['min_subtotal']) : NULL;
    $max_discount = ($discount_type === 'percentage' && !empty($_POST['max_discount'])) 
                    ? floatval($_POST['max_discount']) 
                    : NULL;
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $usage_limit = !empty($_POST['usage_limit']) ? intval($_POST['usage_limit']) : NULL;
    $user_usage_limit = intval($_POST['user_usage_limit']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Basic validation
    if ($discount_type === 'percentage' && ($discount_value <= 0 || $discount_value > 100)) {
        $_SESSION['error_message'] = "Percentage discount must be between 0 and 100";
        header("Location: coupon.php");
        exit();
    }

    if (strtotime($start_date) >= strtotime($end_date)) {
        $_SESSION['error_message'] = "End date must be after start date";
        header("Location: coupon.php");
        exit();
    }

    try {
        $stmt = $con->prepare("INSERT INTO coupons (
            code, description, discount_type, discount_value, min_subtotal, max_discount,
            start_date, end_date, usage_limit, user_usage_limit, is_active
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("ssssddsssii", 
            $code, $description, $discount_type, $discount_value, $min_subtotal, $max_discount,
            $start_date, $end_date, $usage_limit, $user_usage_limit, $is_active
        );
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Coupon created successfully!";
        } else {
            $_SESSION['error_message'] = "Error creating coupon: " . $stmt->error;
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
    }
    
    header("Location: coupon.php");
    exit();
}
?>