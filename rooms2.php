<?php
require_once 'include/db_connection.php';
$con = getDBConnection();

// Get all rooms
$sql = "SELECT * FROM rooms";
$result = $con->query($sql);

// Pre-fetch all reviews with user names
$reviewsQuery = "SELECT br.*, u.FullName as user_name 
                 FROM booking_reviews br
                 JOIN tblusers u ON br.user_id = u.id
                 ORDER BY br.created_at DESC";
$reviewsResult = $con->query($reviewsQuery);
$allReviews = [];
while ($review = $reviewsResult->fetch_assoc()) {
    $allReviews[$review['room_id']][] = $review;
}

// Function to calculate average rating for a room
function getAverageRating($roomId, $allReviews) {
    if (!isset($allReviews[$roomId]) || empty($allReviews[$roomId])) {
        return 0;
    }
    
    $total = 0;
    $count = 0;
    foreach ($allReviews[$roomId] as $review) {
        $total += $review['rating'];
        $count++;
    }
    
    return round($total / $count, 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wedding Spaces</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 40px 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 300px;
            width: 100%;
            overflow: hidden;
            transition: transform 0.2s ease-in-out;
            text-align: center;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 2px solid #ddd;
        }

        .card h4 {
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0 5px;
            color: #333;
        }

        .card p {
            font-size: 14px;
            color: #666;
            padding: 0 15px 10px;
        }

        .card small {
            display: block;
            color: #999;
            margin-bottom: 10px;
        }

        .room-section-title {
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #b29f82;
            margin-top: 30px;
        }

        /* card container*/
        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            font-family: Arial, sans-serif;

            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 300px;
            text-align: center;
            overflow: hidden;
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: auto;
            border-bottom: 2px solid #ddd;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0;
            color: #333;
        }

        .card-description {
            font-size: 14px;
            color: #666;
            padding: 0 15px 15px;
        }
        .room-info .price {
            font-size: 1.5em;
            font-weight: bold;
            color: #b29f82;
            margin-top: 10px;
        }
        /* Rating styles */
        .rating-container {
            background-color: #f8f9fa;
            padding: 10px;
            margin-top: 10px;
            border-top: 1px solid #eee;
        }
        
        .average-rating {
            font-size: 1.2em;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stars {
            color: #FFD700;
            font-size: 1em;
            margin-bottom: 5px;
        }
        
        .review-count {
            font-size: 0.9em;
            color: #777;
            margin-bottom: 10px;
        }
        
        .latest-review {
            font-size: 0.85em;
            color: #555;
            text-align: left;
            padding: 0 10px;
            margin-top: 10px;
            border-top: 1px dashed #ddd;
            padding-top: 10px;
        }
        
        .review-author {
            font-weight: bold;
            color: #b29f82;
        }
        
        .review-date {
            font-size: 0.8em;
            color: #999;
        }
        
        .no-reviews {
            font-size: 0.9em;
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>

<?php include_once("header.php"); ?>

<h2 class="room-section-title">Rooms</h2>

<div class="card-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($room = $result->fetch_assoc()): 
            $avgRating = getAverageRating($room['id'], $allReviews);
            $roomReviews = $allReviews[$room['id']]?? [];
            $latestReview = !empty($roomReviews) ? $roomReviews[0] : null;
        ?>
            <div class="card">
                <img src="stay/<?php echo htmlspecialchars($room['image']); ?>" alt="Room Image">
                <h4><?php echo htmlspecialchars($room['title']); ?></h4>
                <p><?php echo htmlspecialchars($room['description']); ?></p>
                <p><strong>₹<?php echo htmlspecialchars($room['price']); ?></strong></p>
                <small><?php echo htmlspecialchars($room['features']); ?></small>
                
                <!-- Rating and Reviews Section -->
                <div class="rating-container">
                    <div class="average-rating">
                        <?php if ($avgRating > 0): ?>
                            <?php echo $avgRating; ?>/5
                        <?php else: ?>
                            Not rated yet
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($avgRating > 0): ?>
                        <div class="stars">
                            <?php 
                            $fullStars = floor($avgRating);
                            $halfStar = ($avgRating - $fullStars) >= 0.5;
                            
                            for ($i = 1; $i <= 5; $i++): 
                                if ($i <= $fullStars): ?>
                                    <i class="fas fa-star"></i>
                                <?php elseif ($halfStar && $i == $fullStars + 1): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; 
                            endfor; ?>
                        </div>
                        
                        <div class="review-count">
                            <?php echo count($roomReviews); ?> review<?php echo count($roomReviews) !== 1 ? 's' : ''; ?>
                        </div>
                        
                        <?php if ($latestReview): ?>
                            <div class="latest-review">
                                <div class="review-text">"<?php echo htmlspecialchars(substr($latestReview['review'], 0, 60)); 
                                echo strlen($latestReview['review']) > 60 ? '...' : ''; ?>"</div>
                                <div class="review-author">- <?php echo htmlspecialchars($latestReview['user_name']); ?></div>
                                <div class="review-date">
                                    <?php echo date('M Y', strtotime($latestReview['created_at'])); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-reviews">No reviews yet</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No rooms available.</p>
    <?php endif; ?>
</div>
<div class="card-container">
        <div class="card">
            <img src="stay\Card Maharaja-Suite .jpg" alt="Swimming Pool">
            <div class="card-title">Maharaja Suite</div>
            <div class="card-description">
                Experience royal luxury in our Maharaja Suite, adorned with exquisite decor and spacious elegance.
            </div>
        </div>

        <div class="card">
            <img src="stay\Card Royal-Suite.jpg" alt="Health & Fitness Centre">
            <div class="card-title">Royal Suite</div>
            <div class="card-description">
                Discover the epitome of elegance in our Royal Suite. This suite boasts regal decor, a spacious living area, and stunning views.
            </div>
        </div>

        <div class="card">
            <img src="stay\Card Deluxe-Room.jpg" alt="Kaya Kalp - The Spa">
            <div class="card-title">Deluxe Suite</div>
            <div class="card-description">
                : Experience the ultimate in luxury with our Deluxe Suite, featuring elegant décor, a spacious living area, and stunning views.
            </div>
        </div>

    </div>

    <div class="card-container">
        <div class="card">
            <img src="stay\Card Luxury Suite.jpg" alt="Swimming Pool">
            <div class="card-title">Luxury Suite</div>
            <div class="card-description">
                Indulge in our Luxury Suite, where opulence meets comfort. Featuring a plush living area, exquisite furnishings, and breathtaking views,

            </div>
        </div>

        <div class="card">
            <img src="stay\single room card.jpeg" alt="Health & Fitness Centre">
            <div class="card-title">Single Room</div>
            <div class="card-description">
                The Single Room offers a cozy and comfortable stay for solo travelers, featuring a plush king bed, high-speed internet access, and a luxurious rain shower.
            </div>
        </div>

        <div class="card">
            <img src="stay\double room card.jpg" alt="Kaya Kalp - The Spa">
            <div class="card-title">Double Room</div>
            <div class="card-description">
                The Double Room offers a cozy, elegantly designed space perfect for relaxation. It features a comfortable king bed, complimentary internet access, and a luxurious rain shower.
            </div>
        </div>
    </div>
<?php include_once("footer.php"); ?>
</body>
</html>