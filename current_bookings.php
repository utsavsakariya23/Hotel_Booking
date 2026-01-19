<?php
require_once 'include/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$con = getDBConnection();

// [Previous cancellation handling code remains the same...]

// Get user's email
$user_sql = "SELECT EmailId FROM tblusers WHERE id = ?";
$user_stmt = $con->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result && $user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
    $user_email = $user['EmailId'];
    
    // Fixed query with proper room type matching
    $sql = "SELECT rb.id, rb.room_type, rb.check_in_date, rb.check_out_date, rb.status, 
                   r.image, 
                   r.price, 
                   DATEDIFF(rb.check_out_date, rb.check_in_date) AS nights,
                   (r.price * DATEDIFF(rb.check_out_date, rb.check_in_date)) AS total_price
            FROM room_bookings rb
            LEFT JOIN rooms r ON 
                CASE 
                    WHEN rb.room_type = 'maharaja suite' THEN r.title = 'maharaja suit'
                    WHEN rb.room_type = 'Luxury Room' THEN r.title = 'luxury suite'
                    WHEN rb.room_type = 'Single Room' THEN r.title = 'single room'
                    WHEN rb.room_type = 'Double Room' THEN r.title = 'double bed room'
                    WHEN rb.room_type = 'Standard Room' THEN r.title = 'single room'
                    ELSE r.title = rb.room_type
                END
            WHERE rb.email = ? 
            AND rb.status IN ('Confirmed', 'Pending')
            AND rb.check_out_date >= CURDATE()
            ORDER BY rb.check_in_date ASC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = false;
}
$user_stmt->close();
?>

<!-- [Rest of your HTML/PHP code remains exactly the same] -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Current Bookings | Marriott Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Your existing CSS styles remain unchanged */
        body {
            background-color: #f5f0e1;
            font-family: 'Playfair Display', serif;
        }
        .main-content {
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }
        /* ... rest of your CSS ... */
    </style>
</head>
<body>
    <?php include 'profile.php'; ?>
    
    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show alert-message" role="alert">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-message" role="alert">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
    
    <div class="main-content">
        <h2 class="text-center mb-4">Current Bookings</h2>
        <p class="text-center text-muted mb-4">Showing upcoming and active reservations</p>
        
        <!-- Desktop View (Table) -->
        <div class="d-none d-md-block">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Booking ID</th>
                            <th>Room Type</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Nights</th>
                            <th>Price Per Night</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($booking = $result->fetch_assoc()): 
                                $today = new DateTime();
                                $check_in = new DateTime($booking['check_in_date']);
                                $days_remaining = $today->diff($check_in)->format("%a");
                            ?>
                                <tr>
                                    <td>#<?= htmlspecialchars($booking['id']) ?></td>
                                    <td><?= htmlspecialchars($booking['room_type']) ?></td>
                                    <td><?= date("d M Y", strtotime($booking['check_in_date'])) ?></td>
                                    <td><?= date("d M Y", strtotime($booking['check_out_date'])) ?></td>
                                    <td><?= $booking['nights'] ?></td>
                                    <td>₹<?= number_format((float)$booking['price'], 2) ?></td>
                                    <td>₹<?= number_format((float)$booking['total_price'], 2) ?></td>
                                    <td>
                                        <?php 
                                        $badge_class = 'bg-secondary';
                                        if ($booking['status'] == 'Confirmed') $badge_class = 'bg-success';
                                        elseif ($booking['status'] == 'Pending') $badge_class = 'bg-warning';
                                        ?>
                                        <span class="badge <?= $badge_class ?> status-badge"><?= htmlspecialchars($booking['status']) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="view_booking.php?id=<?= $booking['id'] ?>" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <?php if ($booking['status'] != 'Cancelled'): ?>
                                                <a href="current_bookings.php?cancel_id=<?= $booking['id'] ?>" 
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to cancel booking #<?= $booking['id'] ?>?')">
                                                    <i class="fas fa-times"></i> Cancel
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="alert alert-info">
                                        You have no upcoming bookings. <a href="roombook.php" class="alert-link">Book a room now</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Mobile View (Cards) -->
        <div class="d-md-none">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($booking = $result->fetch_assoc()): 
                    $today = new DateTime();
                    $check_in = new DateTime($booking['check_in_date']);
                    $days_remaining = $today->diff($check_in)->format("%a");
                ?>
                    <div class="card booking-card mb-4">
                        <div class="row g-0">
                            <div class="col-4 card-img-container">
                                <img src="stay/<?= htmlspecialchars($booking['image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($booking['room_type']) ?>">
                            </div>
                            <div class="col-8">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($booking['room_type']) ?></h5>
                                    <p class="card-text mb-1">
                                        <small class="text-muted">Booking #<?= htmlspecialchars($booking['id']) ?></small>
                                    </p>
                                    <p class="card-text mb-1">
                                        <i class="far fa-calendar-check"></i> 
                                        <?= date("d M", strtotime($booking['check_in_date'])) ?> - 
                                        <?= date("d M Y", strtotime($booking['check_out_date'])) ?>
                                    </p>
                                    <p class="card-text mb-1">
                                        <i class="far fa-moon"></i> <?= $booking['nights'] ?> nights
                                    </p>
                                    <div class="price-details mb-1">
                                        <span class="per-night">
                                            <i class="fas fa-rupee-sign"></i> <?= number_format($booking['price'], 2) ?> per night
                                        </span><br>
                                        <span class="total-price">
                                            <i class="fas fa-rupee-sign"></i> <?= number_format($booking['total_price'], 2) ?> total
                                        </span>
                                    </div>
                                    <p class="card-text mb-2">
                                        <span class="days-remaining">
                                            <?php if ($check_in > $today): ?>
                                                <?= $days_remaining ?> day<?= $days_remaining != 1 ? 's' : '' ?> until check-in
                                            <?php else: ?>
                                                Currently staying
                                            <?php endif; ?>
                                        </span>
                                    </p>
                                    <p class="card-text">
                                        <?php 
                                        $badge_class = 'bg-secondary';
                                        if ($booking['status'] == 'Confirmed') $badge_class = 'bg-success';
                                        elseif ($booking['status'] == 'Pending') $badge_class = 'bg-warning';
                                        ?>
                                        <span class="badge <?= $badge_class ?> status-badge"><?= htmlspecialchars($booking['status']) ?></span>
                                    </p>
                                    <div class="d-grid gap-2 d-md-flex">
                                        <a href="view_booking.php?id=<?= $booking['id'] ?>" class="btn btn-info btn-sm btn-sm-block">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <?php if ($booking['status'] != 'Cancelled'): ?>
                                            <a href="current_bookings.php?cancel_id=<?= $booking['id'] ?>" 
                                               class="btn btn-danger btn-sm btn-sm-block"
                                               onclick="return confirm('Are you sure you want to cancel booking #<?= $booking['id'] ?>?')">
                                                <i class="fas fa-times"></i> Cancel
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    You have no upcoming bookings. <a href="roombook.php" class="alert-link">Book a room now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert-message');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>

<?php
if (isset($stmt)) $stmt->close();
$con->close();
?>