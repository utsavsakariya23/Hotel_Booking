<?php
require_once("../include/db_connection.php");
$con = getDBConnection();

// Check if user is admin (uncomment when ready)
// if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
//     header("Location: login.php");
//     exit();
// }

// Initialize variables
$error_message = '';
$success_message = '';
$booking = [];
$room_types = [];
$status_options = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];

// Get booking ID from URL
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id <= 0) {
    $_SESSION['error_message'] = "Invalid booking ID.";
    header("Location: room_book.php");
    exit();
}

// Get database connection
$con = getDBConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $num_persons = isset($_POST['num_persons']) ? intval($_POST['num_persons']) : 0;
    $room_type = isset($_POST['room_type']) ? trim($_POST['room_type']) : '';
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    $check_in_date = isset($_POST['check_in_date']) ? trim($_POST['check_in_date']) : '';
    $check_out_date = isset($_POST['check_out_date']) ? trim($_POST['check_out_date']) : '';
    $status = isset($_POST['status']) ? trim($_POST['status']) : 'Pending';

    // Basic validation
    if ($id <= 0 || empty($name) || empty($email) || empty($phone) || 
        $num_persons <= 0 || empty($room_type) || empty($payment_method) || 
        empty($check_in_date) || empty($check_out_date) || empty($status)) {
        $error_message = "Please fill all required fields correctly.";
    } 
    // Date validation
    elseif (strtotime($check_out_date) <= strtotime($check_in_date)) {
        $error_message = "Check-out date must be after check-in date.";
    } else {
        try {
            // Update booking in database
            $query = "UPDATE room_bookings SET 
                      name = ?, 
                      email = ?, 
                      phone = ?, 
                      num_persons = ?, 
                      room_type = ?, 
                      payment_method = ?, 
                      check_in_date = ?, 
                      check_out_date = ?,
                      status = ?
                      WHERE id = ?";
            
            $stmt = $con->prepare($query);
            $stmt->bind_param("sssisssssi", $name, $email, $phone, $num_persons, $room_type, 
                             $payment_method, $check_in_date, $check_out_date, $status, $id);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['success_message'] = "Booking #$id updated successfully!";
                header("Location: room_book.php");
                exit();
            } else {
                $error_message = "No changes made or booking not found.";
            }

            $stmt->close();
        } catch (Exception $e) {
            $error_message = "Error updating booking: " . $e->getMessage();
            error_log("Update Booking Error: " . $e->getMessage());
        }
    }
}

// Fetch booking details (either for display or after failed update)
$query = "SELECT * FROM room_bookings WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    $_SESSION['error_message'] = "Booking not found.";
    header("Location: room_book.php");
    exit();
}

// Fetch available room types from rooms table
$room_query = "SELECT DISTINCT title FROM rooms";
$room_result = mysqli_query($con, $room_query);
while ($row = mysqli_fetch_assoc($room_result)) {
    $room_types[] = $row['title'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .is-invalid {
            border-color: #dc3545;
        }
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
        }
        .status-Pending {
            background-color: #ffc107;
            color: #000;
        }
        .status-Confirmed {
            background-color: #28a745;
            color: #fff;
        }
        .status-Cancelled {
            background-color: #dc3545;
            color: #fff;
        }
        .status-Completed {
            background-color: #17a2b8;
            color: #fff;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h1 class="mb-4">Edit Room Booking #<?= htmlspecialchars($booking['id']) ?></h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form id="roomBookingForm" method="post" novalidate>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($booking['id']) ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="guestName" class="form-label">Guest Name</label>
                                <input type="text" class="form-control" id="guestName" name="name" 
                                       value="<?= htmlspecialchars($booking['name']) ?>" 
                                       pattern="^[a-zA-Z ]{3,}$" required>
                                <div class="invalid-feedback">Please enter a valid guest name (only letters, min 3 characters).</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($booking['email']) ?>" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($booking['phone']) ?>" 
                                       pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="num_persons" class="form-label">Number of Persons</label>
                                <input type="number" class="form-control" id="num_persons" name="num_persons" 
                                       value="<?= htmlspecialchars($booking['num_persons']) ?>" 
                                       min="1" max="10" required>
                                <div class="invalid-feedback">Please enter a valid number (1-10).</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="roomType" class="form-label">Room Type</label>
                                <select class="form-control" id="roomType" name="room_type" required>
                                    <option value="" disabled>Select Room Type</option>
                                    <?php foreach ($room_types as $type): ?>
                                        <option value="<?= htmlspecialchars($type) ?>" 
                                            <?= $booking['room_type'] === $type ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select a room type.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="" disabled>Select Payment Method</option>
                                    <option value="Credit Card" <?= $booking['payment_method'] === 'Credit Card' ? 'selected' : '' ?>>Credit Card</option>
                                    <option value="Cash" <?= $booking['payment_method'] === 'Cash' ? 'selected' : '' ?>>Cash</option>
                                    <option value="Bank Transfer" <?= $booking['payment_method'] === 'Bank Transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                                    <option value="UPI" <?= $booking['payment_method'] === 'UPI' ? 'selected' : '' ?>>UPI</option>
                                </select>
                                <div class="invalid-feedback">Please select a payment method.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status" required>
                                    <?php foreach ($status_options as $option): ?>
                                        <option value="<?= $option ?>" 
                                            <?= $booking['status'] === $option ? 'selected' : '' ?>
                                            class="status-<?= $option ?>">
                                            <?= $option ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select a status.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="checkIn" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control" id="checkIn" name="check_in_date" 
                                       value="<?= htmlspecialchars($booking['check_in_date']) ?>" required>
                                <div class="invalid-feedback">Please select a valid check-in date.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="checkOut" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control" id="checkOut" name="check_out_date" 
                                       value="<?= htmlspecialchars($booking['check_out_date']) ?>" required>
                                <div class="invalid-feedback">Please select a valid check-out date.</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Changes</button>
                        <a href="room_book.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('roomBookingForm').addEventListener('submit', function(event) {
            let formValid = true;
            const fields = document.querySelectorAll('.form-control');
            
            fields.forEach(function(field) {
                if (!field.checkValidity()) {
                    field.classList.add('is-invalid');
                    formValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            const checkIn = document.getElementById('checkIn');
            const checkOut = document.getElementById('checkOut');
            
            // Validate check-out date is after check-in date
            if (new Date(checkOut.value) <= new Date(checkIn.value)) {
                checkOut.classList.add('is-invalid');
                checkOut.nextElementSibling.textContent = 'Check-out date must be after check-in date.';
                formValid = false;
            }

            if (!formValid) {
                event.preventDefault();
                event.stopPropagation();
            }
        });

        // Real-time validation
        document.querySelectorAll('.form-control').forEach(field => {
            field.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // Color the status dropdown options
        document.querySelectorAll('#status option').forEach(option => {
            option.style.backgroundColor = getComputedStyle(option).color;
        });
    </script>
</body>
</html>