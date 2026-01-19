<?php
include_once("header.php");
// include_once("config.php");

// Fetch hero section
$heroQuery = $con->query("SELECT * FROM wedding_hero WHERE is_active = 1 LIMIT 1");
$hero = $heroQuery->fetch_assoc();

// Fetch intro section
$introQuery = $con->query("SELECT * FROM wedding_intro LIMIT 1");
$intro = $introQuery->fetch_assoc();
$stats = json_decode($intro['stats'], true);

// Fetch wedding venues
$venuesQuery = $con->query("SELECT * FROM wedding_venues ORDER BY id");
$venues = $venuesQuery->fetch_all(MYSQLI_ASSOC);

// Fetch amenities for each venue
foreach($venues as &$venue) {
    $amenitiesQuery = $con->prepare("
        SELECT wa.name, wa.icon_path 
        FROM venue_amenities_mapping vam
        JOIN wedding_amenities wa ON vam.amenity_id = wa.id
        WHERE vam.venue_id = ?
    ");
    $amenitiesQuery->bind_param("i", $venue['id']);
    $amenitiesQuery->execute();
    $result = $amenitiesQuery->get_result();
    $venue['amenities'] = $result->fetch_all(MYSQLI_ASSOC);
}

// Fetch CTA section
$ctaQuery = $con->query("SELECT * FROM wedding_cta LIMIT 1");
$cta = $ctaQuery->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Spaces</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Your CSS styles here */
        .body {
            background-color: #F5EBDC;
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            transform: scale(0.9);
            font-family: 'Poppins', sans-serif;

            /* Resize the whole website to 90% */
            transform-origin: top left;
            width: 110%;
        }

        .video-container {
            position: relative;
            width: 100%;
            max-width: 100%;
            /* Adjust based on your design */
            height: 550px;
            /* Fixed height */
            margin: 5px auto;
            /* Center the container */
            overflow: hidden;
            /* Optional: Rounded corners */
        }

        .video-container video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Ensures the video covers the container */
        }

        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        .overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            font-family: 'Playfair Display', serif;
            /* Correct font applied */
            background: rgba(0, 0, 0, 0);
            /* Fully transparent background */
            padding: 20px;
            font-weight: 100;
            border-radius: 5px;
        }


        .explore-btn {
            background-color: #c49a6c;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 10px;
        }

        .explore-btn:hover {
            background-color: #a3774f;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .video-container {
                height: 300px;
            }

            .overlay h1 {
                font-size: 20px;
            }

            .overlay p {
                font-size: 14px;
            }
        }


        /*wedding card */
        .wedding-section {
            padding: 60px 0;
        }

        .wedding-section h4 {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Playfair Display', serif;

        }

        .wedding-section h2 {
            font-size: 2.5rem;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: rgb(122, 80, 48);

        }

        .wedding-section p {
            font-size: 1.1rem;
            color: #7a5a3c;
            margin-bottom: 15px;
        }

        .learn-more {
            font-size: 1rem;
            font-weight: 600;
            color: rgb(122, 80, 48);

            border-bottom: 2px solid #5c3b21;
            text-decoration: none;
            padding-bottom: 3px;
            display: inline-block;
        }

        .wedding-stats {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .stat-item {
            text-align: center;
            flex: 1;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: rgb(122, 80, 48);
        }

        .stat-label {
            font-size: 0.9rem;
            color: #8c7053;
        }

        .wedding-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 30px;
        }


        /*welcom*/
        .header-section h1 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            font-size: 2.7em;
            font-weight: bold;
            margin-top: 20px;
            color: rgb(122, 80, 48);

        }

        /* Wedding Sections */
        .weddings-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 40px 5%;
        }

        .weddings-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 45%;
            text-align: center;
            padding-bottom: 20px;
        }

        .weddings-image {
            width: 100%;
            height: auto;
            border-bottom: 5px solid #d4b895;
        }

        .weddings-info {
            padding: 20px;
        }

        .weddings-info h3 {
            font-size: 1.8em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .weddings-amenities {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            color: rgb(122, 80, 48);
        }

        .weddings-amenities li {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.9em;
            width: 120px;
        }

        .weddings-amenities img {
            width: 40px;
            height: auto;
            margin-bottom: 5px;
        }

        .learn-more {
            display: inline-block;
            margin-top: 15px;
            font-size: 1em;
            color: #8c7453;
        }

        .learn-more:hover {
            color: #5f4a36;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .weddings-card {
                width: 80%;
            }
        }

        @media (max-width: 768px) {
            .weddings-section {
                flex-direction: column;
                align-items: center;
            }

            .weddings-card {
                width: 90%;
            }
        }
        @media (max-width: 768px) {
    .weddings-section .row {
        flex-direction: column;
    }
    .weddings-card {
        width: 100% !important;
        margin-bottom: 20px;
    }
}










        .memory-section {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f8f5f0;
            padding: 50px;
            border-radius: 15px;
            max-width: 90%;
            margin: auto;
        }

        .text-container {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
            max-width: 50%;
        }

        .memory-title {
            color: #a67c00;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
        }

        .memory-heading {
            font-size: 28px;
            font-weight: bold;
            color: #a67c00;
            margin-top: 10px;
        }

        .memory-description {
            font-size: 16px;
            color: #333;
            margin-top: 15px;
        }

        .contact-link {
            font-weight: bold;
            color: #a67c00;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }

        .contact-link:hover {
            text-decoration: underline;
        }

        .image-container {
            max-width: 50%;
            border-radius: 15px;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: auto;
            border-radius: 15px;
        }

        @media (max-width: 768px) {
            .memory-section {
                flex-direction: column;
                text-align: center;
            }

            .text-container,
            .image-container {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- Dynamic Hero Section -->
    <div class="video-container">
        <video autoplay loop muted playsinline>
            <source src="<?= htmlspecialchars($hero['video_path']) ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="overlay">
            <h1><?= htmlspecialchars($hero['title']) ?></h1>
            <p><?= htmlspecialchars($hero['subtitle']) ?></p>
            <button class="explore-btn"><?= htmlspecialchars($hero['button_text']) ?></button>
        </div>
    </div>

    <!-- Dynamic Intro Section -->
    <div class="container wedding-section">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h4><?= htmlspecialchars($intro['small_title']) ?></h4>
                <h2><?= htmlspecialchars($intro['main_title']) ?></h2>
                <p><?= nl2br(htmlspecialchars($intro['description'])) ?></p>

                <div class="wedding-stats mt-4">
                    <?php foreach($stats as $stat): ?>
                    <div class="stat-item">
                        <span class="stat-number"><?= htmlspecialchars($stat['number']) ?></span>
                        <span class="stat-label"><?= htmlspecialchars($stat['label']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="<?= htmlspecialchars($intro['image_path']) ?>" class="wedding-img" alt="Wedding Venue">
            </div>
        </div>
    </div>

    <!-- Wedding Spaces Section -->
    <section class="header-section">
        <h1>Wedding Spaces</h1>
    </section>
    <section class="weddings-section">
    <?php
    $venueCount = count($venues);
    for ($i = 0; $i < $venueCount; $i += 2): ?>
        <div class="row">
            <!-- First Venue in Row -->
            <div class="weddings-card">
                <img src="<?= htmlspecialchars($venues[$i]['image']) ?>" 
                     alt="<?= htmlspecialchars($venues[$i]['name']) ?>" 
                     class="weddings-image">
                <div class="weddings-info">
                    <h3><?= htmlspecialchars($venues[$i]['name']) ?></h3>
                    <ul class="weddings-amenities">
                        <?php foreach($venues[$i]['amenities'] as $amenity): ?>
                        <li>
                            <img src="<?= htmlspecialchars($amenity['icon_path']) ?>" 
                                 alt="<?= htmlspecialchars($amenity['name']) ?>">
                            <p><?= htmlspecialchars($amenity['name']) ?></p>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Second Venue in Row (if exists) -->
            <?php if ($i+1 < $venueCount): ?>
                <div class="weddings-card">
                    <img src="<?= htmlspecialchars($venues[$i+1]['image']) ?>" 
                         alt="<?= htmlspecialchars($venues[$i+1]['name']) ?>" 
                         class="weddings-image">
                    <div class="weddings-info">
                        <h3><?= htmlspecialchars($venues[$i+1]['name']) ?></h3>
                        <ul class="weddings-amenities">
                            <?php foreach($venues[$i+1]['amenities'] as $amenity): ?>
                            <li>
                                <img src="<?= htmlspecialchars($amenity['icon_path']) ?>" 
                                     alt="<?= htmlspecialchars($amenity['name']) ?>">
                                <p><?= htmlspecialchars($amenity['name']) ?></p>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty card to maintain layout -->
                <div class="weddings-card" style="visibility: hidden;"></div>
            <?php endif; ?>
        </div>
    <?php endfor; ?>
</section>
    <!-- Dynamic CTA Section -->
    <section class="memory-section">
        <div class="text-container">
            <p class="memory-title"><?= htmlspecialchars($cta['small_title']) ?></p>
            <h2 class="memory-heading"><?= htmlspecialchars($cta['main_title']) ?></h2>
            <p class="memory-description">
                <?= nl2br(htmlspecialchars($cta['description'])) ?>
            </p>
            <a href="<?= htmlspecialchars($cta['button_link']) ?>" class="contact-link">
                <?= htmlspecialchars($cta['button_text']) ?>
            </a>
        </div>

        <div class="image-container">
            <img src="<?= htmlspecialchars($cta['image_path']) ?>" alt="Wedding Planning">
        </div>
    </section>
</body>
</html>

<?php
include_once("footer.php");
?>
