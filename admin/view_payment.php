<?php
require_once("../include/db_connection.php");
$con = getDBConnection();
// Get booking ID from URL
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id <= 0) {
    $_SESSION['error_message'] = "Invalid booking ID.";
    header("Location: payment.php");
    exit();
}

// Get database connection
$con = getDBConnection();

// First try to find in room_bookings
$query = "SELECT *, 'room' as booking_type, 
          DATEDIFF(check_out_date, check_in_date) AS stay_duration 
          FROM room_bookings 
          WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

// If not found in room_bookings, try event_bookings
if (!$booking) {
    $query = "SELECT *, 'event' as booking_type, 
              DATEDIFF(check_out_date, check_in_date) AS stay_duration 
              FROM event_bookings 
              WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
}

if (!$booking) {
    $_SESSION['error_message'] = "Booking not found.";
    header("Location: payment.php");
    exit();
}

// Calculate totals based on booking type
if ($booking['booking_type'] == 'room') {
    $room_prices = [
        'Standard Room' => 5000,
        'Double Room' => 8000,
        'Luxury Room' => 12000
    ];
    $base_amount = $room_prices[$booking['room_type']] * $booking['stay_duration'];
} else {
    // Event pricing - adjust as needed
    $base_amount = $booking['guests'] * 100; // Example: ₹100 per guest
}

$tax = 500; // Fixed tax amount
$service_charges = 300; // Fixed service charge
$total_amount = $base_amount + $tax + $service_charges;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details #<?= htmlspecialchars($booking_id) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 1.25rem;
            font-weight: bold;
            color: #5c3d2e;
            margin-bottom: 15px;
        }
        .card p {
            margin-bottom: 8px;
            padding-right: 15px;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>
    
    <div class="main-content">
        <h2 class="text-center mb-4">Payment Details #<?= htmlspecialchars($booking_id) ?></h2>
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
                <?= htmlspecialchars($_SESSION['success_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <div class="card">
            <h3 class="section-title"><?= $booking['booking_type'] == 'room' ? 'Room' : 'Event' ?> Booking Information</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($booking['name']) ?></p>
            <p><strong>Contact:</strong> <?= htmlspecialchars($booking['phone']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($booking['email']) ?></p>
            
            <?php if ($booking['booking_type'] == 'room'): ?>
                <p><strong>Room Type:</strong> <?= htmlspecialchars($booking['room_type']) ?></p>
                <p><strong>Number of Persons:</strong> <?= htmlspecialchars($booking['num_persons']) ?></p>
            <?php else: ?>
                <p><strong>Event Purpose:</strong> <?= htmlspecialchars($booking['purpose']) ?></p>
                <p><strong>Number of Guests:</strong> <?= htmlspecialchars($booking['guests']) ?></p>
            <?php endif; ?>
            
            <p><strong>Stay Duration:</strong> <?= htmlspecialchars($booking['stay_duration']) ?> Nights</p>
        </div>

        <div class="card">
            <h3 class="section-title">Booking Dates</h3>
            <p><strong>Check-in Date:</strong> <?= htmlspecialchars($booking['check_in_date']) ?></p>
            <p><strong>Check-out Date:</strong> <?= htmlspecialchars($booking['check_out_date']) ?></p>
            <?php if ($booking['booking_type'] == 'event'): ?>
                <p><strong>Event Date:</strong> <?= htmlspecialchars($booking['event_date']) ?></p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3 class="section-title">Payment Information</h3>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($booking['payment_method']) ?></p>
            <p><strong>Base Amount:</strong> ₹<?= htmlspecialchars($base_amount) ?></p>
            <p><strong>Tax:</strong> ₹<?= htmlspecialchars($tax) ?></p>
            <p><strong>Service Charges:</strong> ₹<?= htmlspecialchars($service_charges) ?></p>
            <p><strong>Total Amount:</strong> ₹<?= htmlspecialchars($total_amount) ?></p>
        </div>

        <div class="text-center mt-3">
            <a href="generate_invoice.php?id=<?= $booking_id ?>&type=<?= $booking['booking_type'] ?>" class="btn btn-secondary">
                <i class="fas fa-download me-1"></i> Download Invoice
            </a>
            <a href="javascript:window.print()" class="btn btn-dark">
                <i class="fas fa-print me-1"></i> Print Receipt
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        window.addEventListener('DOMContentLoaded', (event) => {
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.remove();
                });
            }, 5000);
        });
    </script>
</body>
</html>