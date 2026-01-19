<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

session_start();
include "include/db_connection.php";
$con = getDBConnection();

// Check login status for form display
$is_logged_in = false;
if (isset($_SESSION['user_id'])) {
    $is_logged_in = true;
} elseif (isset($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
    $stmt = $con->prepare("SELECT id FROM tblusers WHERE EmailId = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $is_logged_in = true;
    }
}

// Redirect if not logged in
if (!$is_logged_in) {
    header('Location: login.php');
    exit();
}

// Fetch room prices for the form
$roomPrices = [];
$roomQuery = $con->query("SELECT id, title, price FROM rooms");
if ($roomQuery) {
    while ($row = $roomQuery->fetch_assoc()) {
        $roomPrices[$row['title']] = [
            'price' => $row['price'],
            'id' => $row['id']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Booking Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #F5EFE6; }
        .booking-form {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            border: 2px solid #B29C7E;
            margin: 50px auto;
        }
        .form-title {
            text-align: center;
            font-weight: bold;
            font-size: 22px;
            color: #B29C7E;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #6D5D4B;
            font-size: 14px;
        }
        input, select {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            font-size: 14px;
        }
        .btn-submit {
            background-color: #B29C7E;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover { background-color: #9E8669; }
        .back-to-homepage { text-align: center; margin-top: 15px; }
        .error-message { color: red; font-size: 14px; display: none; }
        .price-summary {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #dee2e6;
        }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .price-label { font-weight: bold; }
        .price-value { font-weight: bold; }
        .total-price {
            font-size: 18px;
            color: #B29C7E;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
            margin-top: 10px;
        }
        .coupon-section {
            margin-top: 15px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .coupon-message { margin-top: 10px; font-size: 14px; }
        .success-message { color: green; }
        .error-message { color: red; }
        /* Add cookie message styles */
        .cookie-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Add cookie message div -->
    <div id="cookieMessage" class="cookie-message"></div>

    <div class="booking-form">
        <div class="form-title">ROOM BOOKING FORM</div>
        <form id="eventBookingForm">
            <!-- Name -->
            <div class="mb-3">
                <label for="name">Name :</label>
                <input type="text" id="name" class="form-control" placeholder="Enter your name">
                <div class="error-message" id="nameError">Name must be at least 3 characters long</div>
            </div>

            <!-- Phone Number -->
            <div class="mb-3">
                <label for="phone">Phone Number :</label>
                <input type="text" id="phone" class="form-control" placeholder="Enter your phone number">
                <div class="error-message" id="phoneError">Please enter a valid 10-digit phone number</div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email">Email :</label>
                <input type="email" id="email" class="form-control" placeholder="Enter your email">
                <div class="error-message" id="emailError">Please enter a valid email address</div>
            </div>

            <!-- Number of Persons -->
            <div class="mb-3">
                <label for="numPersons">Number of Persons :</label>
                <select id="numPersons" class="form-control">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                </select>
            </div>

            <!-- Number of Rooms -->
            <div class="mb-3">
                <label for="numRooms">Number of Rooms :</label>
                <input type="number" id="numRooms" class="form-control" min="1" max="100" value="1">
                <div class="error-message" id="roomsError">Number of rooms must be between 1 and 100</div>
            </div>

            <!-- Check-In Date -->
            <div class="mb-3">
                <label for="checkInDate">Check-In Date :</label>
                <input type="date" id="checkInDate" class="form-control">
                <div class="error-message" id="checkInError">Please select a valid check-in date</div>
            </div>

            <!-- Check-Out Date -->
            <div class="mb-3">
                <label for="checkOutDate">Check-Out Date :</label>
                <input type="date" id="checkOutDate" class="form-control">
                <div class="error-message" id="checkOutError">Check-out date must be later than check-in date</div>
            </div>

            <!-- Room Type -->
            <div class="mb-3">
                <label for="roomType">Room Type :</label>
                <select id="roomType" class="form-control">
                    <?php foreach ($roomPrices as $roomType => $data): ?>
                        <option value="<?php echo htmlspecialchars($roomType); ?>" data-price="<?php echo $data['price']; ?>">
                            <?php echo htmlspecialchars($roomType); ?> (₹<?php echo number_format($data['price'], 2); ?>/night)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Coupon Code -->
            <div class="coupon-section">
                <label for="couponCode">Coupon Code (optional):</label>
                <div class="input-group mb-2">
                    <input type="text" id="couponCode" class="form-control" placeholder="Enter coupon code">
                    <button type="button" id="applyCoupon" class="btn btn-outline-secondary">Apply</button>
                </div>
                <div id="couponMessage" class="coupon-message"></div>
                <input type="hidden" id="couponId">
            </div>

            <!-- Price Summary -->
            <div class="price-summary">
                <div class="price-row">
                    <span class="price-label">Subtotal:</span>
                    <span class="price-value" id="subtotal">₹0.00</span>
                </div>
                <div class="price-row">
                    <span class="price-label">Discount:</span>
                    <span class="price-value" id="discount">-₹0.00</span>
                </div>
                <div class="price-row total-price">
                    <span class="price-label">Total:</span>
                    <span class="price-value" id="total">₹0.00</span>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="button" id="submitBooking" class="btn-submit">PROCEED TO PAYMENT</button>
        </form>
        <div class="back-to-homepage">
            <a href="homepage.php">← Back to Homepage</a>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize variables
            let couponApplied = false;
            let currentCoupon = null;
            
            // Function to calculate price
            function calculatePrice() {
                const checkInDate = $('#checkInDate').val();
                const checkOutDate = $('#checkOutDate').val();
                
                if (!checkInDate || !checkOutDate) {
                    return;
                }
                
                const checkIn = new Date(checkInDate);
                const checkOut = new Date(checkOutDate);
                const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                
                if (nights <= 0) {
                    return;
                }
                
                // Get room price from the selected option's data attribute
                const selectedOption = $('#roomType option:selected');
                const roomPrice = parseInt(selectedOption.data('price'));
                const numRooms = parseInt($('#numRooms').val()) || 1;
                
                // Calculate subtotal (as integer)
                const subtotal = roomPrice * numRooms * nights;
                
                // Calculate discount if coupon is applied (as integer)
                let discount = 0;
                if (couponApplied && currentCoupon) {
                    if (currentCoupon.discount_type === 'percentage') {
                        discount = Math.floor(subtotal * (currentCoupon.discount_value / 100));
                        if (currentCoupon.max_discount && discount > currentCoupon.max_discount) {
                            discount = parseInt(currentCoupon.max_discount);
                        }
                    } else {
                        discount = parseInt(currentCoupon.discount_value);
                    }
                    
                    // Check minimum subtotal
                    if (currentCoupon.min_subtotal && subtotal < currentCoupon.min_subtotal) {
                        $('#couponMessage').removeClass('success-message').addClass('error-message')
                            .text(`This coupon requires a minimum booking of ₹${parseInt(currentCoupon.min_subtotal).toLocaleString('en-IN')}`);
                        couponApplied = false;
                        discount = 0;
                    } else {
                        $('#couponMessage').removeClass('error-message').addClass('success-message')
                            .text(`Coupon applied: ${currentCoupon.discount_value}${currentCoupon.discount_type === 'percentage' ? '%' : '₹'} off`);
                    }
                }
                
                const total = subtotal - discount;
                
                // Update price display (showing as integers)
                $('#subtotal').text('₹' + subtotal.toLocaleString('en-IN'));
                $('#discount').text('-₹' + discount.toLocaleString('en-IN'));
                $('#total').text('₹' + total.toLocaleString('en-IN'));
            }
            
            // Calculate price when inputs change
            $('#numRooms, #checkInDate, #checkOutDate, #roomType').on('change', calculatePrice);
            
            // Apply coupon button click
            $('#applyCoupon').on('click', function() {
                const couponCode = $('#couponCode').val().trim();
                if (!couponCode) {
                    $('#couponMessage').removeClass('success-message').addClass('error-message').text('Please enter a coupon code');
                    return;
                }
                
                const checkInDate = $('#checkInDate').val();
                const checkOutDate = $('#checkOutDate').val();
                if (!checkInDate || !checkOutDate) {
                    $('#couponMessage').removeClass('success-message').addClass('error-message')
                        .text('Please select check-in and check-out dates first');
                    return;
                }
                
                $.ajax({
                    url: 'process_booking.php',
                    type: 'GET',
                    data: {
                        validate_coupon: 1,
                        coupon_code: couponCode,
                        room_type: $('#roomType').val(),
                        num_rooms: $('#numRooms').val(),
                        check_in_date: checkInDate,
                        check_out_date: checkOutDate
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            couponApplied = true;
                            currentCoupon = {
                                id: response.coupon_id,
                                discount_type: response.discount_type,
                                discount_value: response.discount_value,
                                max_discount: response.max_discount,
                                min_subtotal: response.min_subtotal
                            };
                            calculatePrice();
                            $('#couponMessage').removeClass('error-message').addClass('success-message').text(response.message);
                        } else {
                            couponApplied = false;
                            currentCoupon = null;
                            $('#couponMessage').removeClass('success-message').addClass('error-message').text(response.message);
                            calculatePrice();
                        }
                    },
                    error: function(xhr, status, error) {
                        couponApplied = false;
                        currentCoupon = null;
                        $('#couponMessage').removeClass('success-message').addClass('error-message')
                            .text('Error validating coupon. Please try again.');
                        console.error('Coupon validation error:', error);
                        calculatePrice();
                    }
                });
            });
            
            // Submit booking and initiate Razorpay payment
            $('#submitBooking').on('click', function() {
                // Get and validate dates
                const checkInDate = $('#checkInDate').val();
                const checkOutDate = $('#checkOutDate').val();
                
                // Validate date format
                const dateRegex = /^\d{4}-\d{2}-\d{2}$/;
                if (!dateRegex.test(checkInDate) || !dateRegex.test(checkOutDate)) {
                    alert('Please select valid dates in YYYY-MM-DD format');
                    return;
                }

                // Validate required fields
                if (!$('#name').val() || !$('#phone').val() || !$('#email').val()) {
                    alert('Please fill in all required fields');
                    return;
                }

                // Create FormData object with properly formatted dates
                const formData = new FormData();
                formData.append('name', $('#name').val());
                formData.append('phone', $('#phone').val());
                formData.append('email', $('#email').val());
                formData.append('numPersons', $('#numPersons').val());
                formData.append('numRooms', $('#numRooms').val());
                formData.append('checkInDate', checkInDate);
                formData.append('checkOutDate', checkOutDate);
                formData.append('roomType', $('#roomType').val());
                formData.append('subtotal', parseInt($('#subtotal').text().replace('₹', '').replace(/,/g, '')));
                formData.append('discount', parseInt($('#discount').text().replace('-₹', '').replace(/,/g, '')));
                formData.append('total', parseInt($('#total').text().replace('₹', '').replace(/,/g, '')));

                // Log form data for debugging
                console.log('Submitting form data:', {
                    name: $('#name').val(),
                    phone: $('#phone').val(),
                    email: $('#email').val(),
                    numPersons: $('#numPersons').val(),
                    numRooms: $('#numRooms').val(),
                    checkInDate: checkInDate,
                    checkOutDate: checkOutDate,
                    roomType: $('#roomType').val(),
                    subtotal: $('#subtotal').text(),
                    discount: $('#discount').text(),
                    total: $('#total').text()
                });

                // Submit booking and get Razorpay order
                $.ajax({
                    url: 'process_booking.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        console.log('Server response:', response);
                        if (response.status === 'success') {
                            // Initialize Razorpay
                            const options = {
                                key: response.razorpay_key,
                                amount: response.total * 100, // amount in paise
                                currency: "INR",
                                name: "Hotel Booking",
                                description: "Room Booking Payment",
                                order_id: response.razorpay_order_id,
                                handler: function (response) {
                                    // Handle successful payment
                                    $.ajax({
                                        url: 'process_booking.php',
                                        type: 'POST',
                                        data: {
                                            verify_payment: true,
                                            booking_id: response.notes.booking_id,
                                            razorpay_payment_id: response.razorpay_payment_id,
                                            razorpay_order_id: response.razorpay_order_id,
                                            razorpay_signature: response.razorpay_signature
                                        },
                                        success: function(verifyResponse) {
                                            if (verifyResponse.status === 'success') {
                                                // Show cookie message
                                                $('#cookieMessage').text('Booking successful! Booking ID: ' + verifyResponse.booking_id);
                                                $('#cookieMessage').css('display', 'block');
                                                
                                                // Hide message after 5 seconds
                                                setTimeout(function() {
                                                    $('#cookieMessage').css('animation', 'slideOut 0.5s ease-out');
                                                    setTimeout(function() {
                                                        $('#cookieMessage').css('display', 'none');
                                                        window.location.href = 'homepage.php';
                                                    }, 500);
                                                }, 5000);
                                            } else {
                                                alert('Payment verification failed: ' + verifyResponse.message);
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error('Payment verification error:', error);
                                            console.error('Response:', xhr.responseText);
                                            alert('Error verifying payment. Please contact support.');
                                        }
                                    });
                                },
                                prefill: {
                                    name: $('#name').val(),
                                    email: $('#email').val(),
                                    contact: $('#phone').val()
                                },
                                theme: {
                                    color: "#B29C7E"
                                }
                            };
                            
                            const rzp = new Razorpay(options);
                            rzp.open();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Booking error:', error);
                        console.error('Response text:', xhr.responseText);
                        
                        let errorMessage = 'An error occurred while submitting the form.';
                        try {
                            if (xhr.responseText) {
                                const response = JSON.parse(xhr.responseText);
                                if (response.message) {
                                    errorMessage = response.message;
                                }
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            if (xhr.responseText) {
                                errorMessage = xhr.responseText;
                            }
                        }
                        
                        alert('Error: ' + errorMessage);
                    }
                });
            });
            
            // Set minimum date for check-in to today
            const today = new Date().toISOString().split('T')[0];
            $('#checkInDate').attr('min', today);
            
            // When check-in date changes, set min for check-out
            $('#checkInDate').on('change', function() {
                $('#checkOutDate').attr('min', $(this).val());
                calculatePrice();
            });
            
            // Calculate price on page load if dates are set
            if ($('#checkInDate').val() && $('#checkOutDate').val()) {
                calculatePrice();
            }
        });
    </script>
</body>
</html>