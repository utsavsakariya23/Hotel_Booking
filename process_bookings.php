<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

// Include configuration and dependencies
require_once 'include/config.php';
require_once 'vendor/autoload.php';
require_once 'include/db_connection.php';

// Allow CORS for AJAX requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

// Set content type to JSON for all responses
header('Content-Type: application/json');

try {
    $con = getDBConnection();
    
    if (!$con) {
        throw new Exception('Database connection failed: ' . mysqli_connect_error());
    }

    // Set MySQL mode to be less strict
    $con->query("SET sql_mode = ''");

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
        throw new Exception('Please login to continue');
    }

    // Handle coupon validation
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['validate_coupon'])) {
        error_log("Processing coupon validation request");
        
        $couponCode = trim($_GET['coupon_code'] ?? '');
        $venueId = intval($_GET['venue_id'] ?? 0);

        if (empty($couponCode)) {
            throw new Exception('Coupon code is required');
        }

        // Fetch venue price
        $venueQuery = $con->prepare("SELECT price FROM wedding_venues WHERE id = ?");
        if (!$venueQuery) {
            throw new Exception("Database error: " . $con->error);
        }
        
        $venueQuery->bind_param("i", $venueId);
        if (!$venueQuery->execute()) {
            throw new Exception("Error fetching venue: " . $venueQuery->error);
        }
        
        $venueResult = $venueQuery->get_result();
        if ($venueResult->num_rows === 0) {
            throw new Exception('Invalid venue selection');
        }

        $venuePrice = $venueResult->fetch_assoc()['price'];
        $subtotal = $venuePrice;

        // Validate coupon
        $couponQuery = $con->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 
                                     AND start_date <= NOW() AND end_date >= NOW()");
        if (!$couponQuery) {
            throw new Exception("Database error: " . $con->error);
        }
        
        $couponQuery->bind_param("s", $couponCode);
        if (!$couponQuery->execute()) {
            throw new Exception("Error validating coupon: " . $couponQuery->error);
        }
        
        $couponResult = $couponQuery->get_result();
        
        if ($couponResult->num_rows === 0) {
            throw new Exception('Invalid or expired coupon code');
        }

        $coupon = $couponResult->fetch_assoc();
        
        // Check usage limits
        if ($coupon['usage_limit'] !== null) {
            $usageQuery = $con->prepare("SELECT COUNT(*) as usage_count FROM coupon_usage WHERE coupon_id = ?");
            if (!$usageQuery) {
                throw new Exception("Database error: " . $con->error);
            }
            
            $usageQuery->bind_param("i", $coupon['id']);
            if (!$usageQuery->execute()) {
                throw new Exception("Error checking usage limit: " . $usageQuery->error);
            }
            
            $usageResult = $usageQuery->get_result();
            $usageCount = $usageResult->fetch_assoc()['usage_count'];
            
            if ($usageCount >= $coupon['usage_limit']) {
                throw new Exception('This coupon has reached its usage limit');
            }
        }
        
        // Check user usage limit
        if ($user_id && $coupon['user_usage_limit'] > 0) {
            $userUsageQuery = $con->prepare("SELECT COUNT(*) as user_usage FROM coupon_usage 
                                           WHERE coupon_id = ? AND user_id = ?");
            if (!$userUsageQuery) {
                throw new Exception("Database error: " . $con->error);
            }
            
            $userUsageQuery->bind_param("ii", $coupon['id'], $user_id);
            if (!$userUsageQuery->execute()) {
                throw new Exception("Error checking user usage: " . $userUsageQuery->error);
            }
            
            $userUsageResult = $userUsageQuery->get_result();
            $userUsageCount = $userUsageResult->fetch_assoc()['user_usage'];
            
            if ($userUsageCount >= $coupon['user_usage_limit']) {
                throw new Exception('You have reached your usage limit for this coupon');
            }
        }
        
        // Check minimum subtotal
        if ($coupon['min_subtotal'] !== null && $subtotal < $coupon['min_subtotal']) {
            throw new Exception('This coupon requires a minimum booking amount of ₹' . number_format($coupon['min_subtotal'], 2));
        }
        
        // Calculate discount
        if ($coupon['discount_type'] == 'percentage') {
            $discount = $subtotal * ($coupon['discount_value'] / 100);
            if ($coupon['max_discount'] !== null && $discount > $coupon['max_discount']) {
                $discount = $coupon['max_discount'];
            }
        } else {
            $discount = $coupon['discount_value'];
            // Ensure discount doesn't exceed subtotal
            if ($discount > $subtotal) {
                $discount = $subtotal;
            }
        }

        $total = $subtotal - $discount;

        // Log the discount calculation
        error_log("Coupon discount calculation: " . json_encode([
            'subtotal' => $subtotal,
            'discount_type' => $coupon['discount_type'],
            'discount_value' => $coupon['discount_value'],
            'max_discount' => $coupon['max_discount'],
            'calculated_discount' => $discount,
            'final_total' => $total
        ]));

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
            $stmt = $con->prepare("UPDATE event_bookings SET status = 'confirmed', payment_id = ?, payment_status = 'completed' WHERE id = ?");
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
        error_log("Processing booking submission");
        error_log("Raw POST data: " . file_get_contents("php://input"));
        error_log("POST array: " . print_r($_POST, true));
        
        // Get and validate input data
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phoneNumber'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $purpose = trim($_POST['purpose'] ?? '');
        $guests = intval($_POST['guests'] ?? 0);
        $eventDate = date('Y-m-d', strtotime($_POST['eventDate'] ?? ''));
        $checkInDate = date('Y-m-d', strtotime($_POST['checkInDate'] ?? ''));
        $checkOutDate = date('Y-m-d', strtotime($_POST['checkOutDate'] ?? ''));
        $venueId = intval($_POST['venueId'] ?? 0);
        $additionalInfo = trim($_POST['additionalInfo'] ?? '');
        $paymentMethod = 'razorpay'; // Always set to razorpay
        $couponCode = trim($_POST['couponCode'] ?? '');
        $subtotal = floatval($_POST['subtotal'] ?? 0);
        $discount = floatval($_POST['discount'] ?? 0);
        $total = floatval($_POST['total'] ?? 0);

        error_log("Received POST data: " . print_r($_POST, true));
        error_log("Processed form data: " . print_r([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'purpose' => $purpose,
            'guests' => $guests,
            'eventDate' => $eventDate,
            'checkInDate' => $checkInDate,
            'checkOutDate' => $checkOutDate,
            'venueId' => $venueId,
            'additionalInfo' => $additionalInfo,
            'paymentMethod' => $paymentMethod,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total
        ], true));

        // Validate required fields
        if (empty($name) || strlen($name) < 3) {
            throw new Exception('Name must be at least 3 characters long');
        }
        if (!preg_match('/^[0-9]{10}$/', $phone)) {
            throw new Exception('Invalid phone number');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email address');
        }
        if (empty($purpose)) {
            throw new Exception('Purpose of event is required');
        }
        if ($guests <= 0) {
            throw new Exception('Number of guests must be greater than 0');
        }
        if (empty($eventDate)) {
            throw new Exception('Event date is required');
        }
        if (empty($checkInDate) || empty($checkOutDate)) {
            throw new Exception('Check-in and check-out dates are required');
        }
        if (strtotime($checkInDate) >= strtotime($checkOutDate)) {
            throw new Exception('Check-out date must be after check-in date');
        }
        if ($venueId <= 0) {
            throw new Exception('Invalid venue selection');
        }
        if ($total <= 0) {
            throw new Exception('Invalid total amount');
        }

        // Start transaction
        $con->begin_transaction();

        try {
            // First insert into room_bookings to satisfy the foreign key constr

            // Now insert into event_bookings
            $query = "INSERT INTO event_bookings 
                (name, phone, email, purpose, guests, event_date, check_in_date, check_out_date, 
                 venue_id, additional_info, subtotal, discount, total, payment_method, created_at, user_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

            $stmt = $con->prepare($query);
            if (!$stmt) {
                throw new Exception("Database error: " . $con->error);
            }

            $stmt->bind_param(
                "ssssisssisdddsi",
                $name,
                $phone,
                $email,
                $purpose,
                $guests,
                $eventDate,
                $checkInDate,
                $checkOutDate,
                $venueId,
                $additionalInfo,
                $subtotal,
                $discount,
                $total,
                $paymentMethod,
                $user_id
            );

            if (!$stmt->execute()) {
                throw new Exception("Error saving booking: " . $stmt->error);
            }

            $event_booking_id = $con->insert_id;

            // Record coupon usage if applicable
            if (!empty($couponCode)) {
                $couponQuery = $con->prepare("SELECT id FROM coupons WHERE code = ? AND is_active = 1");
                $couponQuery->bind_param("s", $couponCode);
                $couponQuery->execute();
                $couponResult = $couponQuery->get_result();
                
                if ($couponResult->num_rows > 0) {
                    $coupon = $couponResult->fetch_assoc();
                    $coupon_id = $coupon['id'];

                    $couponUsageStmt = $con->prepare("INSERT INTO coupon_usage 
                        (coupon_id, booking_id, user_id, discount_amount, subtotal, used_at) 
                        VALUES (?, ?, ?, ?, ?, NOW())");
                    
                    if (!$couponUsageStmt) {
                        throw new Exception("Error recording coupon usage: " . $con->error);
                    }

                    $couponUsageStmt->bind_param(
                        "iiidd",
                        $coupon_id,
                        $room_booking_id, // Use room_booking_id instead of event_booking_id
                        $user_id,
                        $discount,
                        $subtotal
                    );

                    if (!$couponUsageStmt->execute()) {
                        throw new Exception("Error saving coupon usage: " . $couponUsageStmt->error);
                    }
                }
            }

            $con->commit();

            // Create Razorpay Order
            $api = new Razorpay\Api\Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
            
            $orderData = [
                'receipt'         => 'booking_' . $event_booking_id,
                'amount'          => $total * 100, // Convert to paisa
                'currency'        => 'INR',
                'notes'          => [
                    'booking_id' => $event_booking_id
                ]
            ];

            $razorpayOrder = $api->order->create($orderData);

            echo json_encode([
                'status' => 'success',
                'message' => 'Booking submitted successfully!',
                'booking_id' => $event_booking_id,
                'payment_method' => $paymentMethod,
                'total' => $total,
                'razorpay_key' => RAZORPAY_KEY_ID,
                'razorpay_order_id' => $razorpayOrder->id
            ]);
            exit;
        } catch (Exception $e) {
            $con->rollback();
            throw $e;
        }
    }

} catch (Exception $e) {
    error_log("Error in process_bookings.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'debug_info' => 'Check php_errors.log for details'
    ]);
    exit;
}

// If not an AJAX request, redirect to booking form
header('Location: Bookings.php');
exit; 