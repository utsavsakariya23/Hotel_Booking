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
$event = [];
$room_types = ['Standard Room', 'Luxury Room']; // From your database

// Get event ID from URL if editing
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get database connection
$con = getDBConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $purpose = isset($_POST['purpose']) ? trim($_POST['purpose']) : '';
    $guests = isset($_POST['guests']) ? intval($_POST['guests']) : 0;
    $event_date = isset($_POST['event_date']) ? trim($_POST['event_date']) : '';
    $check_in_date = isset($_POST['check_in_date']) ? trim($_POST['check_in_date']) : '';
    $check_out_date = isset($_POST['check_out_date']) ? trim($_POST['check_out_date']) : '';
    $room_type = isset($_POST['room_type']) ? trim($_POST['room_type']) : '';
    $additional_info = isset($_POST['additional_info']) ? trim($_POST['additional_info']) : '';
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';

    // Basic validation
    if (empty($name) || empty($email) || empty($phone) || empty($purpose) || 
        $guests <= 0 || empty($event_date) || empty($check_in_date) || 
        empty($check_out_date) || empty($room_type) || empty($payment_method)) {
        $error_message = "Please fill all required fields correctly.";
    } 
    // Date validation
    elseif (strtotime($check_out_date) <= strtotime($check_in_date)) {
        $error_message = "Check-out date must be after check-in date.";
    } else {
        try {
            if ($id > 0) {
                // Update existing event
                $query = "UPDATE event_bookings SET 
                          name = ?, 
                          email = ?, 
                          phone = ?, 
                          purpose = ?, 
                          guests = ?, 
                          event_date = ?, 
                          check_in_date = ?, 
                          check_out_date = ?, 
                          room_type = ?, 
                          additional_info = ?, 
                          payment_method = ? 
                          WHERE id = ?";
                
                $stmt = $con->prepare($query);
                $stmt->bind_param("ssssissssssi", $name, $email, $phone, $purpose, $guests, 
                                 $event_date, $check_in_date, $check_out_date, $room_type, 
                                 $additional_info, $payment_method, $id);
            } else {
                // Create new event
                $query = "INSERT INTO event_bookings (
                          name, email, phone, purpose, guests, event_date, 
                          check_in_date, check_out_date, room_type, additional_info, payment_method
                          ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $con->prepare($query);
                $stmt->bind_param("ssssissssss", $name, $email, $phone, $purpose, $guests, 
                                 $event_date, $check_in_date, $check_out_date, $room_type, 
                                 $additional_info, $payment_method);
            }

            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['success_message'] = $id > 0 ? 
                    "Event #$id updated successfully!" : 
                    "New event created successfully!";
                header("Location: event.php");
                exit();
            } else {
                $error_message = "No changes made.";
            }

            $stmt->close();
        } catch (Exception $e) {
            $error_message = "Error saving event: " . $e->getMessage();
            error_log("Event Booking Error: " . $e->getMessage());
        }
    }
}

// If editing, fetch existing event data
if ($event_id > 0) {
    $query = "SELECT * FROM event_bookings WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();

    if (!$event) {
        $_SESSION['error_message'] = "Event not found.";
        header("Location: event.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $event_id > 0 ? 'Edit' : 'Add' ?> Event Booking</title>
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
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h1 class="mb-4"><?= $event_id > 0 ? 'Edit' : 'Add' ?> Event Booking <?= $event_id > 0 ? '#'.htmlspecialchars($event_id) : '' ?></h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form id="eventForm" method="post" novalidate>
                    <?php if ($event_id > 0): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($event_id) ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Guest Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= htmlspecialchars($event['name'] ?? '') ?>" 
                                       pattern="^[a-zA-Z ]{3,}$" required>
                                <div class="invalid-feedback">Please enter a valid guest name (only letters, min 3 characters).</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= htmlspecialchars($event['email'] ?? '') ?>" required>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($event['phone'] ?? '') ?>" 
                                       pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="purpose" class="form-label">Purpose</label>
                                <input type="text" class="form-control" id="purpose" name="purpose" 
                                       value="<?= htmlspecialchars($event['purpose'] ?? '') ?>" required>
                                <div class="invalid-feedback">Please enter the event purpose.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="guests" class="form-label">Number of Guests</label>
                                <input type="number" class="form-control" id="guests" name="guests" 
                                       value="<?= htmlspecialchars($event['guests'] ?? '') ?>" 
                                       min="1" required>
                                <div class="invalid-feedback">Please enter a valid number of guests.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="event_date" class="form-label">Event Date</label>
                                <input type="date" class="form-control" id="event_date" name="event_date" 
                                       value="<?= htmlspecialchars($event['event_date'] ?? '') ?>" required>
                                <div class="invalid-feedback">Please select a valid event date.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="check_in_date" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control" id="check_in_date" name="check_in_date" 
                                       value="<?= htmlspecialchars($event['check_in_date'] ?? '') ?>" required>
                                <div class="invalid-feedback">Please select a valid check-in date.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="check_out_date" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control" id="check_out_date" name="check_out_date" 
                                       value="<?= htmlspecialchars($event['check_out_date'] ?? '') ?>" required>
                                <div class="invalid-feedback">Please select a valid check-out date.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="room_type" class="form-label">Room Type</label>
                                <select class="form-control" id="room_type" name="room_type" required>
                                    <option value="" disabled>Select Room Type</option>
                                    <?php foreach ($room_types as $type): ?>
                                        <option value="<?= htmlspecialchars($type) ?>" 
                                            <?= isset($event['room_type']) && $event['room_type'] === $type ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($type) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">Please select a room type.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method</label>
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="" disabled>Select Payment Method</option>
                                    <option value="Credit Card" <?= isset($event['payment_method']) && $event['payment_method'] === 'Credit Card' ? 'selected' : '' ?>>Credit Card</option>
                                    <option value="Cash" <?= isset($event['payment_method']) && $event['payment_method'] === 'Cash' ? 'selected' : '' ?>>Cash</option>
                                    <option value="Bank Transfer" <?= isset($event['payment_method']) && $event['payment_method'] === 'Bank Transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                                </select>
                                <div class="invalid-feedback">Please select a payment method.</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="additional_info" class="form-label">Additional Information</label>
                        <textarea class="form-control" id="additional_info" name="additional_info" rows="3"><?= htmlspecialchars($event['additional_info'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> <?= $event_id > 0 ? 'Update' : 'Create' ?> Booking
                        </button>
                        <a href="event.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('eventForm').addEventListener('submit', function(event) {
            let formValid = true;
            const fields = document.querySelectorAll('.form-control, .form-select');
            
            fields.forEach(function(field) {
                if (!field.checkValidity()) {
                    field.classList.add('is-invalid');
                    formValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            const checkIn = document.getElementById('check_in_date');
            const checkOut = document.getElementById('check_out_date');
            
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
        document.querySelectorAll('.form-control, .form-select').forEach(field => {
            field.addEventListener('input', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                }
            });
        });
    </script>
</body>
</html>