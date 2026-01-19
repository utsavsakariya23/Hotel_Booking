<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

// Include configuration
require_once 'include/config.php';

// Set MySQL mode to be less strict
if (isset($con)) {
    $con->query("SET sql_mode = ''");
}

// Only process API requests if it's AJAX or coupon validation
if (isset($_GET['validate_coupon']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')) {
    // Ensure no output has been sent yet
    if (ob_get_length()) ob_clean();
    
    header('Content-Type: application/json');
    
    try {
        session_start();
        include "include/db_connection.php";
        $con = getDBConnection();

        if (!$con) {
            throw new Exception('Database connection failed');
        }

        // Check if user is logged in
        $is_logged_in = false;
        $user_id = null;
        if (isset($_SESSION['user_id'])) {
            $is_logged_in = true;
            $user_id = $_SESSION['user_id'];
        } elseif (isset($_SESSION['user_email'])) {
            $email = $_SESSION['user_email'];
            $stmt = $con->prepare("SELECT id FROM tblusers WHERE EmailId = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $_SESSION['user_id'] = $row['id'];
                $user_id = $row['id'];
                $is_logged_in = true;
            }
        }

        if (!$is_logged_in) {
            throw new Exception('Please login to book a room');
        }

        // Fetch room prices
        $roomPrices = [];
        $roomQuery = $con->query("SELECT id, title, price FROM rooms");
        if ($roomQuery) {
            while ($row = $roomQuery->fetch_assoc()) {
                $roomPrices[$row['title']] = [
                    'price' => $row['price'],
                    'id' => $row['id']
                ];
            }
        } else {
            throw new Exception('Failed to fetch room prices');
        }

        // Handle coupon validation
        if (isset($_GET['validate_coupon'])) {
            $couponCode = trim($_GET['coupon_code'] ?? '');
            $roomType = trim($_GET['room_type'] ?? '');
            $numRooms = intval($_GET['num_rooms'] ?? 1);
            $checkInDate = $_GET['check_in_date'] ?? '';
            $checkOutDate = $_GET['check_out_date'] ?? '';
            $user_id = $_SESSION['user_id'] ?? null;

            if (empty($couponCode)) {
                throw new Exception('Coupon code is required.');
            }

            if (empty($roomType) || !array_key_exists($roomType, $roomPrices)) {
                throw new Exception('Invalid room type.');
            }

            $checkIn = new DateTime($checkInDate);
            $checkOut = new DateTime($checkOutDate);
            $nights = $checkIn->diff($checkOut)->days;
            $subtotal = $roomPrices[$roomType]['price'] * $numRooms * $nights;

            // Validate coupon
            $couponQuery = $con->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 
                                        AND start_date <= NOW() AND end_date >= NOW()");
            if (!$couponQuery) {
                throw new Exception('Database error while validating coupon');
            }

            $couponQuery->bind_param("s", $couponCode);
            $couponQuery->execute();
            $couponResult = $couponQuery->get_result();
            
            if ($couponResult->num_rows === 0) {
                throw new Exception('Invalid or expired coupon code.');
            }

            $coupon = $couponResult->fetch_assoc();
            
            // Check usage limits
            if ($coupon['usage_limit'] !== null) {
                $usageQuery = $con->prepare("SELECT COUNT(*) as usage_count FROM coupon_usage WHERE coupon_id = ?");
                $usageQuery->bind_param("i", $coupon['id']);
                $usageQuery->execute();
                $usageResult = $usageQuery->get_result();
                $usageCount = $usageResult->fetch_assoc()['usage_count'];
                
                if ($usageCount >= $coupon['usage_limit']) {
                    throw new Exception('This coupon has reached its usage limit.');
                }
            }
            
            // Check user usage limit
            if ($user_id && $coupon['user_usage_limit'] > 0) {
                $userUsageQuery = $con->prepare("SELECT COUNT(*) as user_usage FROM coupon_usage 
                                            WHERE coupon_id = ? AND user_id = ?");
                $userUsageQuery->bind_param("ii", $coupon['id'], $user_id);
                $userUsageQuery->execute();
                $userUsageResult = $userUsageQuery->get_result();
                $userUsageCount = $userUsageResult->fetch_assoc()['user_usage'];
                
                if ($userUsageCount >= $coupon['user_usage_limit']) {
                    throw new Exception('You have reached your usage limit for this coupon.');
                }
            }
            
            // Check minimum subtotal
            if ($coupon['min_subtotal'] !== null && $subtotal < $coupon['min_subtotal']) {
                throw new Exception('This coupon requires a minimum booking amount of ₹' . $coupon['min_subtotal']);
            }
            
            // Calculate discount
            if ($coupon['discount_type'] == 'percentage') {
                $discount = $subtotal * ($coupon['discount_value'] / 100);
                if ($coupon['max_discount'] !== null && $discount > $coupon['max_discount']) {
                    $discount = $coupon['max_discount'];
                }
            } else {
                $discount = $coupon['discount_value'];
            }

            $total = $subtotal - $discount;

            echo json_encode([
                'status' => 'success',
                'coupon_id' => $coupon['id'],
                'discount_type' => $coupon['discount_type'],
                'discount_value' => $coupon['discount_value'],
                'max_discount' => $coupon['max_discount'],
                'min_subtotal' => $coupon['min_subtotal'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'message' => 'Coupon applied successfully!'
            ]);
            exit;
        }

        // Handle payment verification
        if (isset($_POST['verify_payment'])) {
            $booking_id = $_POST['booking_id'];
            $razorpay_payment_id = $_POST['razorpay_payment_id'];
            $razorpay_order_id = $_POST['razorpay_order_id'];
            $razorpay_signature = $_POST['razorpay_signature'];

            // Log the received data
            error_log("Payment verification data: " . json_encode($_POST));

            // Verify the payment signature
            $api = new Razorpay\Api\Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
            
            $attributes = array(
                'razorpay_order_id' => $razorpay_order_id,
                'razorpay_payment_id' => $razorpay_payment_id,
                'razorpay_signature' => $razorpay_signature
            );

            try {
                // Log the attributes being verified
                error_log("Verifying attributes: " . json_encode($attributes));

                $api->utility->verifyPaymentSignature($attributes);
                
                // Update booking status
                $stmt = $con->prepare("UPDATE room_bookings SET status = 'confirmed', payment_id = ?, payment_status = 'completed' WHERE id = ?");
                if (!$stmt) {
                    throw new Exception("Database error: " . $con->error);
                }

                $stmt->bind_param("si", $razorpay_payment_id, $booking_id);
                
                if (!$stmt->execute()) {
                    throw new Exception("Error updating booking status: " . $stmt->error);
                }

                echo json_encode([
                    'status' => 'success',
                    'message' => 'Payment verified successfully',
                    'booking_id' => $booking_id
                ]);
            } catch (Exception $e) {
                error_log("Payment verification error: " . $e->getMessage());
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Payment verification failed: ' . $e->getMessage()
                ]);
            }
            exit;
        }

        // Handle booking submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate and sanitize input data
            $input = [
                'name' => trim($_POST['name'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'numPersons' => intval($_POST['numPersons'] ?? 1),
                'numRooms' => intval($_POST['numRooms'] ?? 1),
                'checkInDate' => trim($_POST['checkInDate'] ?? ''),
                'checkOutDate' => trim($_POST['checkOutDate'] ?? ''),
                'roomType' => trim($_POST['roomType'] ?? ''),
                'subtotal' => intval($_POST['subtotal'] ?? 0),
                'discount' => intval($_POST['discount'] ?? 0),
                'total' => intval($_POST['total'] ?? 0),
                'user_id' => $user_id
            ];

            // Validate date format
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $input['checkInDate']) || 
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $input['checkOutDate'])) {
                throw new Exception('Invalid date format. Dates must be in YYYY-MM-DD format.');
            }

            // Create DateTime objects to verify the dates are valid
            try {
                $checkIn = new DateTime($input['checkInDate']);
                $checkOut = new DateTime($input['checkOutDate']);
                
                // Ensure check-out is after check-in
                if ($checkOut <= $checkIn) {
                    throw new Exception('Check-out date must be after check-in date.');
                }
            } catch (Exception $e) {
                throw new Exception('Invalid date: ' . $e->getMessage());
            }

            // Set status to 'pending'
            $status = 'Confirmed';

            // Insert booking
            $query = "INSERT INTO room_bookings 
                (name, phone, email, num_persons, num_rooms, check_in_date, check_out_date, 
                 room_type, payment_method, status, subtotal, discount, total, user_id, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Razorpay', ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";

            $stmt = $con->prepare($query);
            if (!$stmt) {
                error_log("Database prepare error: " . $con->error);
                throw new Exception("Database error: " . $con->error);
            }

            $stmt->bind_param(
                "sssiissssiiii",
                $input['name'],
                $input['phone'],
                $input['email'],
                $input['numPersons'],
                $input['numRooms'],
                $input['checkInDate'],
                $input['checkOutDate'],
                $input['roomType'],
                $status,
                $input['subtotal'],
                $input['discount'],
                $input['total'],
                $input['user_id']
            );

            if (!$stmt->execute()) {
                error_log("Database execute error: " . $stmt->error);
                throw new Exception("Error executing query: " . $stmt->error);
            }

            $booking_id = $con->insert_id;
            error_log("Booking created successfully with ID: " . $booking_id);

            $invoice_no = 'INV-' . strtoupper(uniqid());

            // Create Razorpay order
            require_once 'vendor/autoload.php';
            $api = new Razorpay\Api\Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);

            $orderData = [
                'receipt'         => $invoice_no,
                'amount'          => $input['total'] * 100, // amount in paise
                'currency'        => 'INR',
                'payment_capture' => 1,
                'notes'           => [
                    'booking_id' => $booking_id
                ]
            ];

            $razorpayOrder = $api->order->create($orderData);

            echo json_encode([
                'status' => 'success',
                'message' => 'Booking created successfully!',
                'booking_id' => $booking_id,
                'invoice_no' => $invoice_no,
                'razorpay_key' => RAZORPAY_KEY_ID,
                'razorpay_order_id' => $razorpayOrder['id'],
                'total' => $input['total']
            ]);
            exit;
        }
    } catch (Exception $e) {
        error_log("Booking error: " . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
        exit;
    }
    exit;
}

// If not an AJAX request, redirect to booking form
header('Location: roombook.php');
exit();