<?php
session_start();
include "include/db_connection.php";
$con = getDBConnection();

// Check if user is logged in
if (!isset($_SESSION['user_id']) && !isset($_SESSION['user']) && !isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

// Fetch venues from database
$venues = [];
$venueQuery = $con->query("SELECT id, name, price FROM wedding_venues ORDER BY price ASC");
if (!$venueQuery) {
    die("Error fetching venues: " . $con->error);
}
while ($row = $venueQuery->fetch_assoc()) {
    $venues[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Booking Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

    body {
        background-color: #F5EFE6;
    }

    .booking-form {
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        max-width: 500px;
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
        font-family: 'Playfair Display', serif;
        font-size: 14px;
    }

    input, select, textarea {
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
        font-family: 'Playfair Display', serif;
    }

    .btn-submit:hover {
        background-color: #9E8669;
    }

    .back-to-homepage {
        text-align: center;
        margin-top: 15px;
    }

    .error-message {
        color: red;
        font-size: 14px;
        display: none;
    }

    .price-summary {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-top: 20px;
        border: 1px solid #dee2e6;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .price-label {
        font-weight: bold;
    }

    .price-value {
        font-weight: bold;
    }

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

    .coupon-message {
        margin-top: 10px;
        font-size: 14px;
    }

    .success-message {
        color: green;
    }

    .error-message {
        color: red;
    }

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
        <div class="form-title">EVENT BOOKING FORM</div>

        <form id="eventBookingForm">
            <!-- Name -->
            <div class="mb-3">
                <label for="name">Name :</label>
                <input type="text" id="name" class="form-control" placeholder="Enter your name">
                <div class="error-message" id="nameError">Name must be at least 3 characters long</div>
            </div>

            <!-- Phone Number -->
            <div class="mb-3">
                <label for="phoneNumber">Phone Number :</label>
                <input type="text" id="phoneNumber" class="form-control" placeholder="Enter your phone number">
                <div class="error-message" id="phoneError">Please enter a valid 10-digit phone number</div>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email">Email :</label>
                <input type="email" id="email" class="form-control" placeholder="Enter your email">
                <div class="error-message" id="emailError">Please enter a valid email address</div>
            </div>

            <!-- Purpose of Event -->
            <div class="mb-3">
                <label for="purpose">Purpose of Event</label>
                <select id="purpose" class="form-control">
                    <option value="">Select purpose</option>
                    <option value="Wedding">Wedding</option>
                    <option value="Birthday">Birthday</option>
                    <option value="Corporate Event">Corporate Event</option>
                    <option value="Other">Other</option>
                </select>
                <div class="error-message" id="purposeError">Please select a purpose</div>
            </div>

            <!-- Number of Guests -->
            <div class="mb-3">
                <label for="guests">Number of Guests :</label>
                <input type="number" id="guests" class="form-control" min="1" value="1">
                <div class="error-message" id="guestsError">Number of guests must be at least 1</div>
            </div>

            <!-- Event Date -->
            <div class="mb-3">
                <label for="eventDate">Event Date :</label>
                <input type="date" id="eventDate" class="form-control">
                <div class="error-message" id="eventDateError">Please select an event date</div>
            </div>

            <!-- Check-In Date -->
            <div class="mb-3">
                <label for="checkInDate">Venue Check-In Date :</label>
                <input type="date" id="checkInDate" class="form-control">
                <div class="error-message" id="checkInDateError">Please select a valid check-in date</div>
            </div>

            <!-- Check-Out Date -->
            <div class="mb-3">
                <label for="checkOutDate">Venue Check-Out Date :</label>
                <input type="date" id="checkOutDate" class="form-control">
                <div class="error-message" id="checkOutDateError">Check-out date must be later than check-in date</div>
            </div>

            <!-- Venue Selection -->
            <div class="mb-3">
                <label for="venueId">Select Venue :</label>
                <select id="venueId" class="form-control">
                    <?php foreach ($venues as $venue): ?>
                    <option value="<?php echo htmlspecialchars($venue['id']); ?>">
                        <?php echo htmlspecialchars($venue['name']); ?> - ₹<?php echo number_format($venue['price'], 2); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="error-message" id="venueError">Please select a venue</div>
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

            <!-- Additional Information -->
            <div class="mb-3">
                <label for="additionalInfo">Additional Information</label>
                <textarea id="additionalInfo" class="form-control" placeholder="Any additional details or requests"></textarea>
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
            let subtotal = 0;
            let discount = 0;
            let total = 0;
            
            // Calculate price when venue selection changes
            $('#venueId').on('change', calculatePrice);
            
            // Apply coupon button click
            $('#applyCoupon').on('click', applyCoupon);
            
            // Submit booking button click
            $('#submitBooking').on('click', submitBooking);
            
            // Function to calculate price
            function calculatePrice() {
                const venueId = $('#venueId').val();
                
                if (!venueId) {
                    updatePriceDisplay(0, 0, 0);
                    return;
                }
                
                // Get venue price from the selected option
                const venueOption = $('#venueId option:selected').text();
                const venuePriceMatch = venueOption.match(/₹([\d,.]+)/);
                if (!venuePriceMatch) {
                    console.error('Could not extract price from venue text');
                    return;
                }
                
                // Remove commas and convert to number
                const venuePrice = parseFloat(venuePriceMatch[1].replace(/,/g, ''));
                
                // If coupon is applied, validate and apply it again
                if (couponApplied && $('#couponCode').val()) {
                    applyCoupon();
                } else {
                    updatePriceDisplay(venuePrice, 0, venuePrice);
                }
            }
            
            // Function to update price display
            function updatePriceDisplay(subtotalAmount, discountAmount, totalAmount) {
                subtotal = subtotalAmount;
                discount = discountAmount;
                total = totalAmount;
                
                $('#subtotal').text('₹' + subtotal.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#discount').text('-₹' + discount.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                $('#total').text('₹' + total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            }
            
            // Function to apply coupon
            function applyCoupon() {
                const couponCode = $('#couponCode').val().trim();
                const venueId = $('#venueId').val();
                
                if (!couponCode) {
                    $('#couponMessage').removeClass('success-message').addClass('error-message').text('Please enter a coupon code');
                    return;
                }
                
                if (!venueId) {
                    $('#couponMessage').removeClass('success-message').addClass('error-message').text('Please select a venue first');
                    return;
                }
                
                // Disable apply button while processing
                $('#applyCoupon').prop('disabled', true).text('Applying...');
                
                // Validate coupon via AJAX
                $.ajax({
                    url: 'process_bookings.php',
                    type: 'GET',
                    data: {
                    validate_coupon: 1,
                    coupon_code: couponCode,
                    venue_id: venueId
                    },
                    success: function(response) {
                        console.log('Coupon validation response:', response);
                        
                        if (response.status === 'success') {
                            couponApplied = true;
                            currentCoupon = {
                                id: response.coupon_id,
                                discount_type: response.discount_type,
                                discount_value: response.discount_value,
                                max_discount: response.max_discount,
                                min_subtotal: response.min_subtotal
                            };
                            
                            // Update price display with the values from the server
                            updatePriceDisplay(
                                parseFloat(response.subtotal),
                                parseFloat(response.discount),
                                parseFloat(response.total)
                            );
                            
                            $('#couponMessage')
                                .removeClass('error-message')
                                .addClass('success-message')
                                .text(response.message);
                            $('#couponCode').prop('readonly', true);
                        } else {
                            couponApplied = false;
                            currentCoupon = null;
                            $('#couponMessage')
                                .removeClass('success-message')
                                .addClass('error-message')
                                .text(response.message);
                            // Recalculate price without coupon
                            calculatePrice();
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Coupon validation error:', {xhr, status, error});
                        $('#couponMessage')
                            .removeClass('success-message')
                            .addClass('error-message')
                            .text('Error validating coupon. Please try again.');
                        calculatePrice();
                    },
                    complete: function() {
                        // Re-enable apply button
                        $('#applyCoupon').prop('disabled', false).text('Apply');
                    }
                });
            }
            
            // Function to submit booking
            function submitBooking() {
                console.log('Starting form submission...');
                
                // Get all form values
                const formData = new FormData();
                formData.append('name', $('#name').val().trim());
                formData.append('phoneNumber', $('#phoneNumber').val().trim());
                formData.append('email', $('#email').val().trim());
                formData.append('purpose', $('#purpose').val());
                formData.append('guests', $('#guests').val());
                formData.append('eventDate', $('#eventDate').val());
                formData.append('checkInDate', $('#checkInDate').val());
                formData.append('checkOutDate', $('#checkOutDate').val());
                formData.append('venueId', $('#venueId').val());
                formData.append('additionalInfo', $('#additionalInfo').val().trim());
                formData.append('couponCode', $('#couponCode').val().trim());
                formData.append('subtotal', subtotal);
                formData.append('discount', discount);
                formData.append('total', total);

                // Validate form before submission
                if (!validateForm()) {
                    console.log('Form validation failed');
                    return;
                }

                console.log('Form validation passed, submitting...');
                
                // Disable submit button
                $('#submitBooking').prop('disabled', true).text('Processing...');
                
                // Submit via AJAX
                $.ajax({
                    url: 'process_bookings.php',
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
                                description: "Event Booking Payment",
                                order_id: response.razorpay_order_id,
                                handler: function (response) {
                                    // Handle successful payment
                                    $.ajax({
                                        url: 'process_bookings.php',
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
                                    contact: $('#phoneNumber').val()
                                },
                                theme: {
                                    color: "#B29C7E"
                                }
                            };
                            
                            const rzp = new Razorpay(options);
                            rzp.open();
                        } else {
                            console.error('Booking error:', response.message);
                            alert('Error: ' + (response.message || 'Unknown error occurred'));
                            $('#submitBooking').prop('disabled', false).text('PROCEED TO PAYMENT');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', {
                            status: status,
                            error: error,
                            response: xhr.responseText
                        });
                        
                        let errorMessage = 'An error occurred while submitting the form.';
                        
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.message) {
                                errorMessage = response.message;
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            if (xhr.responseText) {
                                errorMessage = xhr.responseText;
                            }
                        }
                        
                        alert(errorMessage + ' Please try again.');
                        $('#submitBooking').prop('disabled', false).text('PROCEED TO PAYMENT');
                    }
                });
            }

            // Function to validate form
            function validateForm() {
                let valid = true;
                
                // Name validation
                if ($('#name').val().trim().length < 3) {
                    $('#nameError').show();
                    valid = false;
                } else {
                    $('#nameError').hide();
                }
                
                // Phone validation
                if (!$('#phoneNumber').val().trim().match(/^[0-9]{10}$/)) {
                    $('#phoneError').show();
                    valid = false;
                } else {
                    $('#phoneError').hide();
                }
                
                // Email validation
                if (!$('#email').val().trim().match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                    $('#emailError').show();
                    valid = false;
                } else {
                    $('#emailError').hide();
                }
                
                // Purpose validation
                if (!$('#purpose').val()) {
                    $('#purposeError').show();
                    valid = false;
                } else {
                    $('#purposeError').hide();
                }
                
                // Guests validation
                if (parseInt($('#guests').val()) < 1) {
                    $('#guestsError').show();
                    valid = false;
                } else {
                    $('#guestsError').hide();
                }
                
                // Event date validation
                if (!$('#eventDate').val()) {
                    $('#eventDateError').show();
                    valid = false;
                } else {
                    $('#eventDateError').hide();
                }
                
                // Check-in/out date validation
                const checkIn = new Date($('#checkInDate').val());
                const checkOut = new Date($('#checkOutDate').val());
                if (!$('#checkInDate').val() || !$('#checkOutDate').val() || checkIn >= checkOut) {
                    $('#checkOutDateError').show();
                    valid = false;
                } else {
                    $('#checkOutDateError').hide();
                }
                
                // Venue validation
                if (!$('#venueId').val()) {
                    $('#venueError').show();
                    valid = false;
                } else {
                    $('#venueError').hide();
                }
                
                return valid;
            }
            
            // Set minimum date for check-in to today
            const today = new Date().toISOString().split('T')[0];
            $('#checkInDate').attr('min', today);
            $('#eventDate').attr('min', today);
            
            // When check-in date changes, set min for check-out
            $('#checkInDate').on('change', function() {
                $('#checkOutDate').attr('min', $(this).val());
            });
        });
    </script>
</body>
</html>