<?php
require_once 'include/db_connection.php';

// Establish database connection
$con = getDBConnection();

// Check connection
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get all rooms from database
$roomsQuery = "SELECT * FROM rooms";
$roomsResult = $con->query($roomsQuery);

// Check if rooms query succeeded
if (!$roomsResult) {
    die("Rooms query failed: " . $con->error);
}

// Fetch all reviews with user information
$reviewsQuery = "SELECT br.*, u.FullName as user_name 
                 FROM booking_reviews br
                 LEFT JOIN tblusers u ON br.user_id = u.id
                 WHERE br.room_id IS NOT NULL
                 ORDER BY br.created_at DESC";
$reviewsResult = $con->query($reviewsQuery);

// Check if reviews query succeeded
if (!$reviewsResult) {
    die("Reviews query failed: " . $con->error);
}

// Organize reviews by room_id
$allReviews = [];
while ($review = $reviewsResult->fetch_assoc()) {
    $roomId = $review['room_id'];
    if (!isset($allReviews[$roomId])) {
        $allReviews[$roomId] = [];
    }
    $allReviews[$roomId][] = $review;
}

// Function to calculate average rating
function getAverageRating($roomId, $allReviews) {
    if (!isset($allReviews[$roomId]) || empty($allReviews[$roomId])) {
        return 0;
    }
    
    $total = 0;
    $count = 0;
    foreach ($allReviews[$roomId] as $review) {
        if (isset($review['rating'])) {
            $total += $review['rating'];
            $count++;
        }
    }
    
    return $count > 0 ? round($total / $count, 1) : 0;
}

// Function to generate star rating HTML
function generateStarRating($rating) {
    $html = '';
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5;
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $fullStars) {
            $html .= '<i class="fas fa-star"></i>';
        } elseif ($halfStar && $i == $fullStars + 1) {
            $html .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $html .= '<i class="far fa-star"></i>';
        }
    }
    
    return $html;
}

// Static fallback room data
$staticRooms = [
    [
        'id' => 101,
        'image' => 'stay/Card Maharaja-Suite .jpg',
        'title' => 'Maharaja Suite',
        'description' => 'Experience royal luxury in our Maharaja Suite, adorned with exquisite decor and spacious elegance.',
        'price' => '15000',
        'features' => 'King Bed, Jacuzzi, Ocean View, Butler Service'
    ],
    [
        'id' => 102,
        'image' => 'stay/Card Royal-Suite.jpg',
        'title' => 'Royal Suite',
        'description' => 'Discover the epitome of elegance in our Royal Suite. This suite boasts regal decor, a spacious living area, and stunning views.',
        'price' => '12000',
        'features' => 'King Bed, Living Room, City View, Premium Amenities'
    ],
    [
        'id' => 103,
        'image' => 'stay/Card Deluxe-Room.jpg',
        'title' => 'Deluxe Suite',
        'description' => 'Experience the ultimate in luxury with our Deluxe Suite, featuring elegant décor, a spacious living area, and stunning views.',
        'price' => '8000',
        'features' => 'Queen Bed, Mini Bar, Garden View, 24/7 Room Service'
    ],
    [
        'id' => 104,
        'image' => 'stay/Card Luxury Suite.jpg',
        'title' => 'Luxury Suite',
        'description' => 'Indulge in our Luxury Suite, where opulence meets comfort. Featuring a plush living area, exquisite furnishings, and breathtaking views.',
        'price' => '10000',
        'features' => 'King Bed, Lounge Area, Premium View, Executive Services'
    ],
    [
        'id' => 105,
        'image' => 'stay/single room card.jpeg',
        'title' => 'Single Room',
        'description' => 'The Single Room offers a cozy and comfortable stay for solo travelers, featuring a plush king bed, high-speed internet access, and a luxurious rain shower.',
        'price' => '5000',
        'features' => 'Single Bed, Work Desk, City View, High-Speed WiFi'
    ],
    [
        'id' => 106,
        'image' => 'stay/double room card.jpg',
        'title' => 'Double Room',
        'description' => 'The Double Room offers a cozy, elegantly designed space perfect for relaxation. It features a comfortable king bed, complimentary internet access, and a luxurious rain shower.',
        'price' => '6000',
        'features' => 'Double Bed, Seating Area, Garden View, Premium Amenities'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Luxury Hotel Rooms</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }

        .room-section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #b29f82;
            margin: 40px 0;
            position: relative;
        }

        .room-section-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 3px;
            background: #b29f82;
            margin: 15px auto;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .room-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .room-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .room-card:hover img {
            transform: scale(1.03);
        }

        .room-info {
            padding: 20px;
        }

        .room-title {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .room-description {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .room-features {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .feature-badge {
            background-color: #f3f3f3;
            color: #555;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .room-price {
            font-size: 1.4rem;
            color: #b29f82;
            font-weight: 600;
            margin: 15px 0;
        }

        .room-price small {
            font-size: 0.9rem;
            color: #888;
            font-weight: normal;
        }

        .rating-container {
            background-color: #f8f9fa;
            padding: 15px;
            border-top: 1px solid #eee;
            position: relative;
        }

        .rating-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .average-rating {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
        }

        .stars-container {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .stars {
            color: #FFD700;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .review-count {
            font-size: 0.85rem;
            color: #777;
        }

        .reviews-popup {
            display: none;
            position: absolute;
            bottom: 100%;
            left: 0;
            right: 0;
            background: white;
            border-radius: 15px 15px 0 0;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1);
            z-index: 10;
            padding: 20px;
            max-height: 300px;
            overflow-y: auto;
        }

        .rating-container:hover .reviews-popup {
            display: block;
        }

        .review-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .review-author {
            font-weight: 600;
            color: #b29f82;
            font-size: 0.9rem;
        }

        .review-date {
            font-size: 0.8rem;
            color: #999;
        }

        .review-text {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.4;
        }

        .no-reviews {
            text-align: center;
            color: #999;
            font-style: italic;
            padding: 10px;
        }

        .view-all-btn {
            display: block;
            text-align: center;
            background: #b29f82;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 15px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .view-all-btn:hover {
            background: #9a896e;
            color: white;
        }

        @media (max-width: 768px) {
            .card-container {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px;
                padding: 15px;
            }
            
            .room-section-title {
                font-size: 2rem;
                margin: 30px 0;
            }
        }
    </style>
</head>
<body>

<?php include_once("header.php"); ?>

<h2 class="room-section-title">Our Luxury Accommodations</h2>

<div class="card-container">
    <?php
    // Display rooms from database
    if ($roomsResult->num_rows > 0):
        while ($room = $roomsResult->fetch_assoc()):
            $roomId = $room['id'];
            $avgRating = getAverageRating($roomId, $allReviews);
            $roomReviews = isset($allReviews[$roomId]) ? $allReviews[$roomId] : [];
            $features = isset($room['features']) ? explode(',', $room['features']) : [];
    ?>
        <div class="room-card">
            <img src="stay/<?php echo htmlspecialchars($room['image']); ?>" alt="<?php echo htmlspecialchars($room['title']); ?>">
            
            <div class="room-info">
                <h3 class="room-title"><?php echo htmlspecialchars(ucwords($room['title'])); ?></h3>
                <p class="room-description"><?php echo nl2br(htmlspecialchars($room['description'])); ?></p>
                
                <?php if (!empty($features)): ?>
                    <div class="room-features">
                        <?php foreach ($features as $feature): ?>
                            <span class="feature-badge"><?php echo htmlspecialchars(trim($feature)); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="room-price">₹<?php echo number_format($room['price'], 2); ?> <small>per night</small></div>
            </div>
            
            <div class="rating-container">
                <div class="rating-summary">
                    <div class="average-rating"><?php echo number_format($avgRating, 1); ?></div>
                    <div class="stars-container">
                        <div class="stars"><?php echo generateStarRating($avgRating); ?></div>
                        <div class="review-count">
                            <?php echo count($roomReviews); ?> review<?php echo count($roomReviews) !== 1 ? 's' : ''; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($roomReviews)): ?>
                    <div class="reviews-popup">
                        <h5>Guest Reviews</h5>
                        <?php foreach ($roomReviews as $review): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <span class="review-author">
                                        <?php echo htmlspecialchars($review['user_name'] ?? 'Anonymous'); ?>
                                    </span>
                                    <div class="stars">
                                        <?php 
                                        $rating = $review['rating'] ?? 0;
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <p class="review-text">
                                    "<?php echo htmlspecialchars($review['review']); ?>"
                                </p>
                                <div class="review-date">
                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <a href="#" class="view-all-btn">View All Reviews</a>
                    </div>
                <?php else: ?>
                    <div class="no-reviews">No reviews yet</div>
                <?php endif; ?>
            </div>
        </div>
    <?php 
        endwhile;
    else:
        // If no rooms in database, display static rooms
        foreach ($staticRooms as $room):
            $roomId = $room['id'];
            $avgRating = getAverageRating($roomId, $allReviews);
            $roomReviews = isset($allReviews[$roomId]) ? $allReviews[$roomId] : [];
            $features = isset($room['features']) ? explode(',', $room['features']) : [];
    ?>
        <div class="room-card">
            <img src="<?php echo htmlspecialchars($room['image']); ?>" alt="<?php echo htmlspecialchars($room['title']); ?>">
            
            <div class="room-info">
                <h3 class="room-title"><?php echo htmlspecialchars(ucwords($room['title'])); ?></h3>
                <p class="room-description"><?php echo htmlspecialchars($room['description']); ?></p>
                
                <?php if (!empty($features)): ?>
                    <div class="room-features">
                        <?php foreach ($features as $feature): ?>
                            <span class="feature-badge"><?php echo htmlspecialchars(trim($feature)); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="room-price">₹<?php echo number_format($room['price'], 2); ?> <small>per night</small></div>
            </div>
            
            <div class="rating-container">
                <div class="rating-summary">
                    <div class="average-rating"><?php echo number_format($avgRating, 1); ?></div>
                    <div class="stars-container">
                        <div class="stars"><?php echo generateStarRating($avgRating); ?></div>
                        <div class="review-count">
                            <?php echo count($roomReviews); ?> review<?php echo count($roomReviews) !== 1 ? 's' : ''; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($roomReviews)): ?>
                    <div class="reviews-popup">
                        <h5>Guest Reviews</h5>
                        <?php foreach ($roomReviews as $review): ?>
                            <div class="review-item">
                                <div class="review-header">
                                    <span class="review-author">
                                        <?php echo htmlspecialchars($review['user_name'] ?? 'Anonymous'); ?>
                                    </span>
                                    <div class="stars">
                                        <?php 
                                        $rating = $review['rating'] ?? 0;
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <p class="review-text">
                                    "<?php echo htmlspecialchars($review['review']); ?>"
                                </p>
                                <div class="review-date">
                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <a href="#" class="view-all-btn">View All Reviews</a>
                    </div>
                <?php else: ?>
                    <div class="no-reviews">No reviews yet</div>
                <?php endif; ?>
            </div>
        </div>
    <?php
        endforeach;
    endif;
    ?>
</div>

<?php include_once("footer.php"); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS for mobile review display -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Make reviews clickable on mobile
    const ratingContainers = document.querySelectorAll('.rating-container');
    
    ratingContainers.forEach(container => {
        // Only add click handler for mobile devices
        if (window.innerWidth < 768) {
            container.addEventListener('click', function(e) {
                // Don't trigger if clicking on a link inside
                if (e.target.tagName === 'A') return;
                
                const popup = this.querySelector('.reviews-popup');
                if (popup) {
                    popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
                }
            });
        }
    });
    
    // Close review popups when clicking elsewhere
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.rating-container')) {
            document.querySelectorAll('.reviews-popup').forEach(popup => {
                popup.style.display = 'none';
            });
        }
    });
});
</script>
</body>
</html>