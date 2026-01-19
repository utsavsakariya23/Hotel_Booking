<?php
require_once("../include/db_connection.php");
session_start();

// Check if user is logged in (uncomment when ready)
// if (!isset($_SESSION['email'])) {
//     header("Location: login.php");
//     exit();
// }

// Get booking ID from URL
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id <= 0) {
    $_SESSION['error_message'] = "Invalid booking ID.";
    header("Location: event.php");
    exit();
}

// Get database connection
$con = getDBConnection();

// Fetch event booking details
$query = "SELECT * FROM event_bookings WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    $_SESSION['error_message'] = "Booking not found.";
    header("Location: event.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking</title>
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
        .badge-confirmed {
            background-color: #28a745;
        }
        .badge-pending {
            background-color: #ffc107;
            color: #000;
        }
        .badge-cancelled {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>
    
    <div class="main-content">
        <h2 class="text-center mb-4">View Event Booking #<?= htmlspecialchars($booking['id']) ?></h2>
        
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['success_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['error_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="card">
            <h3 class="section-title">Event Information</h3>
            <p><strong>Event Name:</strong> <?= htmlspecialchars($booking['purpose']) ?></p>
            <p><strong>Event Type:</strong> <?= htmlspecialchars($booking['purpose']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($booking['event_date']) ?></p>
            <p><strong>Room Type:</strong> <?= htmlspecialchars($booking['room_type']) ?></p>
            <p><strong>Check-in:</strong> <?= htmlspecialchars($booking['check_in_date']) ?></p>
            <p><strong>Check-out:</strong> <?= htmlspecialchars($booking['check_out_date']) ?></p>
        </div>

        <div class="card">
            <h3 class="section-title">Organizer Details</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($booking['name']) ?></p>
            <p><strong>Contact:</strong> <?= htmlspecialchars($booking['phone']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($booking['email']) ?></p>
        </div>

        <div class="card">
            <h3 class="section-title">Booking Details</h3>
            <p><strong>Status:</strong> 
                <span class="badge <?= 'badge-' . strtolower($booking['status'] ?? 'pending') ?>">
                    <?= htmlspecialchars($booking['status'] ?? 'Pending') ?>
                </span>
            </p>
            <p><strong>Number of Guests:</strong> <?= htmlspecialchars($booking['guests']) ?></p>
            <p><strong>Special Requests:</strong> <?= htmlspecialchars($booking['additional_info']) ?></p>
        </div>

        <div class="card">
            <h3 class="section-title">Payment Status</h3>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($booking['payment_method']) ?></p>
            <p><strong>Created At:</strong> <?= htmlspecialchars($booking['created_at']) ?></p>
        </div>

        <div class="text-center mt-3">
            <a href="edit_event_booking.php?id=<?= $booking['id'] ?>" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i> Edit Booking
            </a>
            <a href="delete_event_booking.php?id=<?= $booking['id'] ?>" class="btn btn-danger" 
               onclick="return confirm('Are you sure you want to cancel this booking?');">
                <i class="fas fa-times me-1"></i> Cancel Booking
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