<?php
require_once 'include/db_connection.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Process rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];
    $room_id = $_POST['room_id'];
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : null;
    $review = isset($_POST['review']) ? trim($_POST['review']) : null;
    
    $con = getDBConnection();
    
    // Check if review already exists
    $check_sql = "SELECT id FROM booking_reviews WHERE booking_id = ? AND user_id = ? AND room_id = ?";
    $check_stmt = $con->prepare($check_sql);
    $check_stmt->bind_param("iii", $booking_id, $_SESSION['user_id'], $room_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        // Update existing review
        $update_sql = "UPDATE booking_reviews SET rating = ?, review = ? WHERE booking_id = ? AND user_id = ? AND room_id = ?";
        $stmt = $con->prepare($update_sql);
        $stmt->bind_param("isiii", $rating, $review, $booking_id, $_SESSION['user_id'], $room_id);
    } else {
        // Insert new review
        $insert_sql = "INSERT INTO booking_reviews (booking_id, user_id, room_id, rating, review, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $con->prepare($insert_sql);
        $stmt->bind_param("iiiis", $booking_id, $_SESSION['user_id'], $room_id, $rating, $review);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Thank you for your review!";
    } else {
        $_SESSION['error_message'] = "Failed to submit review. Please try again.";
    }
    
    if (isset($check_stmt)) $check_stmt->close();
    if (isset($stmt)) $stmt->close();
    if (isset($con)) $con->close();
    
    // Redirect to prevent form resubmission
    header("Location: booking_history.php");
    exit;
}

// Get user details and bookings
$user_id = $_SESSION['user_id'];
$con = getDBConnection();

// First get the user's email from tblusers
$user_sql = "SELECT EmailId FROM tblusers WHERE id = ?";
$user_stmt = $con->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result && $user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
    $user_email = $user['EmailId'];
    
    // Main query to get past bookings with room-specific reviews
    $sql = "SELECT rb.id, rb.room_type, rb.check_in_date, rb.check_out_date, rb.status, 
                   rb.created_at, r.id as room_id, r.price, r.image, br.rating, br.review
            FROM room_bookings rb
            LEFT JOIN rooms r ON 
                (rb.room_type = 'maharaja suite' AND r.title = 'maharaja suit') OR
                (rb.room_type = 'Single Room' AND r.title = 'single room') OR
                (rb.room_type = 'Double Room' AND r.title = 'double bed room') OR
                (rb.room_type = 'Luxury Room' AND r.title = 'luxury suite')
            LEFT JOIN booking_reviews br ON (rb.id = br.booking_id AND br.user_id = ? AND br.room_id = r.id)
            WHERE rb.email = ? 
            AND rb.check_out_date < CURDATE()
            ORDER BY rb.check_out_date DESC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("is", $user_id, $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = false;
}
$user_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Bookings | Marriott Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f5f0e1;
            font-family: 'Playfair Display', serif;
        }
        .main-content {
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }
        .status-badge {
            font-size: 0.85rem;
            padding: 5px 10px;
        }
        .booking-card {
            transition: transform 0.2s;
            margin-bottom: 20px;
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .card-img-container {
            height: 180px;
            overflow: hidden;
        }
        .card-img-container img {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }
        .rating-stars {
            color: #FFD700;
        }
        .rating-input .star {
            cursor: pointer;
            font-size: 1.5rem;
            transition: all 0.2s;
        }
        .rating-input .star:hover {
            transform: scale(1.2);
        }
        .no-bookings {
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .main-content {
                padding: 15px;
            }
            .booking-card {
                margin-bottom: 15px;
            }
        }
        @media (max-width: 576px) {
            .btn-sm-block {
                display: block;
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <?php include 'profile.php'; ?>
    
    <div class="main-content">
        <h2 class="text-center mb-4">Past Bookings</h2>
        <p class="text-center text-muted mb-4">View your completed stays and leave reviews</p>
        
        <!-- Display success/error messages -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $_SESSION['error_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <!-- Debug output (temporary) -->
        <?php if (isset($_GET['debug'])): ?>
            <div class="alert alert-info">
                <strong>Debug Info:</strong><br>
                User ID: <?= $user_id ?><br>
                User Email: <?= $user_email ?><br>
                SQL Query: <?= htmlspecialchars($sql) ?><br>
                Number of Results: <?= $result ? $result->num_rows : '0' ?>
            </div>
        <?php endif; ?>
        
        <?php if ($result && $result->num_rows > 0): ?>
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
                                <th>Price</th>
                                <th>Rating</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= htmlspecialchars($booking['id']) ?></td>
                                    <td><?= htmlspecialchars($booking['room_type']) ?></td>
                                    <td><?= date("d M Y", strtotime($booking['check_in_date'])) ?></td>
                                    <td><?= date("d M Y", strtotime($booking['check_out_date'])) ?></td>
                                    <td>₹<?= isset($booking['price']) ? number_format($booking['price'], 2) : 'N/A' ?></td>
                                    <td>
                                        <?php if (!empty($booking['rating'])): ?>
                                            <div class="rating-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star<?= $i > $booking['rating'] ? '-half-alt' : '' ?>"></i>
                                                <?php endfor; ?>
                                                <?php if (!empty($booking['review'])): ?>
                                                    <button class="btn btn-sm btn-link" data-bs-toggle="popover" 
                                                            title="Your Review" data-bs-content="<?= htmlspecialchars($booking['review']) ?>">
                                                        <i class="fas fa-comment"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-primary rate-btn" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#ratingModal" 
                                                    data-booking-id="<?= $booking['id'] ?>" 
                                                    data-room-id="<?= $booking['room_id'] ?>">
                                                Rate Stay
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="view_booking.php?id=<?= $booking['id'] ?>" class="btn btn-info btn-sm">View Details</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Mobile View (Cards) -->
            <div class="d-md-none">
                <?php 
                // Reset pointer to beginning of result set
                $result->data_seek(0);
                while ($booking = $result->fetch_assoc()): 
                ?>
                    <div class="card booking-card mb-4">
                        <div class="row g-0">
                            <div class="col-4 card-img-container">
                                <?php if (!empty($booking['image'])): ?>
                                    <img src="<?= htmlspecialchars($booking['image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($booking['room_type']) ?>">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                <?php endif; ?>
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
                                        <i class="fas fa-rupee-sign"></i> ₹<?= isset($booking['price']) ? number_format($booking['price'], 2) : 'N/A' ?>
                                    </p>
                                    
                                    <?php if (!empty($booking['rating'])): ?>
                                        <p class="card-text mb-2">
                                            <span class="rating-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star<?= $i > $booking['rating'] ? '-half-alt' : '' ?>"></i>
                                                <?php endfor; ?>
                                            </span>
                                            <?php if (!empty($booking['review'])): ?>
                                                <button class="btn btn-sm btn-link" data-bs-toggle="popover" 
                                                        title="Your Review" data-bs-content="<?= htmlspecialchars($booking['review']) ?>">
                                                    <i class="fas fa-comment"></i>
                                                </button>
                                            <?php endif; ?>
                                        </p>
                                    <?php else: ?>
                                        <p class="card-text mb-2">
                                            <button class="btn btn-sm btn-outline-primary rate-btn btn-sm-block" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#ratingModal" 
                                                    data-booking-id="<?= $booking['id'] ?>" 
                                                    data-room-id="<?= $booking['room_id'] ?>">
                                                Rate Stay
                                            </button>
                                        </p>
                                    <?php endif; ?>
                                    <div class="d-grid gap-2 d-md-flex">
                                        <a href="view_booking.php?id=<?= $booking['id'] ?>" class="btn btn-info btn-sm btn-sm-block">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-bookings">
                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                <h4>No past bookings found</h4>
                <p class="text-muted">You haven't completed any stays with us yet.</p>
                <a href="book_room.php" class="btn btn-primary">Book a Room Now</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Rating Modal -->
    <div class="modal fade" id="ratingModal" tabindex="-1" aria-labelledby="ratingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ratingModalLabel">Rate Your Stay</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="booking_history.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="booking_id" id="modalBookingId">
                        <input type="hidden" name="room_id" id="modalRoomId">
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="rating-input mb-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="far fa-star star" data-value="<?= $i ?>"></i>
                                <?php endfor; ?>
                                <input type="hidden" name="rating" id="ratingValue" required>
                            </div>
                            <small class="text-muted">Click on stars to rate (1-5)</small>
                        </div>
                        <div class="mb-3">
                            <label for="review" class="form-label">Review (optional)</label>
                            <textarea class="form-control" id="review" name="review" rows="3" placeholder="Share your experience..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script>
        // Set booking ID and room ID when rate button is clicked
        document.querySelectorAll('.rate-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('modalBookingId').value = this.dataset.bookingId;
                document.getElementById('modalRoomId').value = this.dataset.roomId;
            });
        });

        // Star rating interaction
        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                const stars = document.querySelectorAll('.star');
                
                // Update star display
                stars.forEach((s, index) => {
                    if (index < value) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
                
                // Set hidden input value
                document.getElementById('ratingValue').value = value;
            });
        });

        // Initialize popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    </script>
</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close();
}
if (isset($con)) {
    $con->close();
}
?>