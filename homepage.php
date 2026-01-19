<?php
include_once("header.php");
// include_once("config.php");

// Fetch slideshow images
$slidesQuery = $con->query("SELECT * FROM homepage_slides WHERE is_active = 1 ORDER BY display_order");
$slides = $slidesQuery->fetch_all(MYSQLI_ASSOC);

// Fetch welcome content
$welcomeQuery = $con->query("SELECT * FROM welcome_content LIMIT 1");
$welcome = $welcomeQuery->fetch_assoc();

// Fetch sections
$sectionsQuery = $con->query("SELECT * FROM hotel_sections ORDER BY display_order");
$sections = [];
while($row = $sectionsQuery->fetch_assoc()) {
    $sections[$row['section_name']] = $row;
}

// Fetch amenities
$amenitiesQuery = $con->query("SELECT * FROM amenities ORDER BY display_order");
$amenities = $amenitiesQuery->fetch_all(MYSQLI_ASSOC);

// Fetch cuisine section
$cuisineQuery = $con->query("SELECT * FROM cuisine_section LIMIT 1");
$cuisine = $cuisineQuery->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <title>Full-Width Slideshow</title>
    <style>
        body {
            background-color: #F5EBDC;
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            transform: scale(0.9);
            transform-origin: top left;
            width: 110%;

        }

        /* slideshow */
        .carousel-container {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .carousel-inner img {
            width: 100%;
            height: 70vh;
            object-fit: cover;
        }

        /* Booking bar */
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        .booking-bar {
            background-color: #A48D6D;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 18px;
            width: 90%;
            font-weight: 900;
            font-family: 'Playfair Display', serif;
            margin: auto;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);

        }


        .booking-bar select,
        .booking-bar input {
            padding: 10px;
            border: none;
            border-bottom: 2px solid #5C4A35;

            background: transparent;
            color: #3E3225;
            font-size: 16px;
            width: 180px;
        }

        .icon {
            margin-left: 5px;
            font-size: 14px;
        }

        .book-btn {
            background-color: #5C3B1E;

            color: white;
            padding: 20px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 16px;
        }

        .book-btn:hover {
            background-color: #3E2513;
        }

        @media (max-width: 500px) {
            .booking-bar {
                flex-direction: column;
                align-items: center;
            }

            .booking-bar select,
            .booking-bar input,
            .book-btn {
                width: 100%;
            }
        }

        /* main part */
        .hotel-intro {
            text-align: center;
            padding: 40px 20px;
            font-family: 'Playfair Display', serif;

        }

        .hotel-title {
            font-size: 4.2em;
            color: #4c351e;
            font-weight: bold;
        }

        .hotel-subtitle {
            font-size: 1.5em;
            color: #4c351e;
            letter-spacing: 2px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .image-frame1 {
            display: inline-block;
            border: 2px solid rgb(200, 160, 103);
            padding: 10px;
            position: relative;
        }

        .image-frame1::before,
        .image-frame1::after {
            content: "";
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid rgb(200, 160, 103);
        }

        .image-frame1::before {
            top: -10px;
            left: -10px;
            border-right: none;
            border-bottom: none;
        }

        .image-frame1::after {
            bottom: -10px;
            right: -10px;
            border-left: none;
            border-top: none;
        }

        .hotel-image {
            max-width: 100%;
            height: 530px;
            display: block;

        }

        /* video-part*/
        .welcome-section {
            font-size: 4.2em;
            color: #4c351e;
            font-weight: bold;

        }

        .welcome-section h1 {
            font-size: 1.3em;
            color: #4c351e;
            font-family: 'Playfair Display', serif;
            font-weight: bold;
            padding: center;
            text-align: center;
        }

        .decorative-line {
            width: 100px;
            height: 3px;
            background-color: #5C4826;
            margin: 10px auto;
        }

        .welcome-text {
            font-size: 18px;
            max-width: 900px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .highlight {
            font-weight: bold;
            color: #AF8F6F;
        }

        /* Video Section */
        .video-container {
            max-width: 950px;
            margin: 20px auto;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
        }

        video {
            width: 100%;
            display: block;
        }

        .custom-line {
            border: none;
            height: 2px;
            background-color: #8b5e2b;
            /* Light brown color */
            margin: 50px 50px;

        }


        /* content */
        .container_my-5 {
            background-color: #F5EBDC;
            font-family: 'Arial',
                sans-serif;
        }

        .section-title {
            color: #8b5e2f;
            font-weight: bold;
            font-size: 50px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            margin-bottom: auto;
            margin-top: 20px;

        }

        .section-title-bar {
            color: #8b5e2f;
            font-weight: bold;
            font-size: 50px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            margin-bottom: auto;
            margin-top: 45px;
        }

        .title-underline {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 6px;
        }

        .line {
            width: 100px;
            height: 2px;
            background: linear-gradient(to right, transparent, #8b5e2f, transparent);
            margin: 0 15px;
        }

        .decorative {
            font-size: 20px;
            color: #000;
        }

        .section-text {
            color: #333;
            font-size: 20px;
            line-height: 1.6;
            font-weight: 135;
            font-family: 'Playfair Display', serif;
            padding-left: 50px;
            margin-top: 30px;

        }

        .section-text_2 {
            text-align: left;
        }

        .highlight {
            font-weight: bold;
            color: #8b5e2f;
        }


        .image-frame {
            position: relative;
            display: inline-block;
            padding: 20px;
            margin-left: 10px;
            margin-right: 10px;
            /* Outer light beige frame */
            background-color: rgb(243, 224, 199);
            box-shadow: 10px 10px 0px rgb(222, 182, 115), 20px 20px 0px #a6792b;
            border-radius: 5px;
            overflow: hidden;
            /* Prevents overflow of image during scaling */
        }

        .image-frame img {
            display: block;
            border-radius: 5px;
            max-width: 100%;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;

        }



        .image-frame:hover img {
            transform: scale(1.03);
            /* Slight zoom effect */
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.3);
            /* Adds depth */
            cursor: pointer;
            /* Changes cursor to indicate interactivity */
        }

        .decorative {
            width: 50px;
            display: block;

        }


        .bar-selection {
            font-size: 22px;
            font-weight: bold;
            margin-top: 15px;
            color: #8B5E3B;
            margin-left: 50px;
            font-family: 'Playfair Display', serif;

        }

        .bar-list {
            list-style-type: square;
            margin-left: 20px;
            font-size: 16px;
            font-family: 'Playfair Display', serif;

        }

        .book-btn-us {
            background-color: #5C3B1E;
            font-family: 'Playfair Display', serif;
            color: white;
            padding: 16px 16px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 20px;
            margin-left: 50px;

        }







        /*slider */
        .custom-carousel-container {
            position: relative;
            max-width: 89%;
            margin: auto;

            overflow: hidden;
            /* Prevent extra slides from breaking layout */
            position: relative;
            height: 800px;
        }

        /* Wrapper for slides */
        .custom-carousel-wrapper {

            display: flex;
            transition: transform 0.3s ease-in-out;
        }

        /* Each Slide */
        .custom-slide {
            flex: 0 0 calc(100% / 3);
            /* Adjust based on slidesToShow */
            max-width: calc(100% / 3);
            /* Ensures full visibility */
            box-sizing: border-box;
            padding: 25px;
            box-sizing: border-box;
        }

        /* Card Styling */
        .custom-card {
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .custom-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;

            width: 100%;
            /* Ensures it takes full width of the card */
            height: 450px;
            /* Set a fixed height */
            overflow: hidden;
            /* Hides overflowing parts */
        }

        /* Navigation Buttons */
        .custom-carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0);
            color: #5C3B1E;
            border: none;
            padding: 1px 7px;
            cursor: pointer;
            font-size: 40px;
            z-index: 10;
        }

        .slider-font {
            font-size: 22px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 15px;
            color: #8B5E3B;
            text-align: center;
            font-family: 'Playfair Display', serif;

        }

        .custom-separator {
            border: none;
            height: 6px;
            /* Total height */
            width: 500px;
            /* Adjust size */
            background: repeating-linear-gradient(to bottom,
                    black,
                    black 2px,
                    white 2px,
                    white 4px,
                    black 6px);
            margin: 0px auto;
        }

        .custom-prev {
            left: -10px;
        }

        .custom-next {
            right: -10px;
        }

        .section-text-slider {
            color: #333;
            font-size: 17px;
            line-height: 1.6;
            font-weight: 135;
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin-bottom: 50px;
            margin-right: 20px;
            margin-left: 20px;

        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .custom-slide {
                flex: 0 0 50%;
            }

            /* 2 slides at a time on tablets */
        }

        @media (max-width: 576px) {
            .custom-slide {
                flex: 0 0 100%;
            }

            /* 1 slide at a time on mobile */
        }
        /* Section Layout */
        .custom-section {

            background-color: #F5EBDC;
            /* Soft Cream Background */
            font-family: 'Arial',
                sans-serif;
            padding: 50px 0;
        }

        /* Image Styling */
        .custom-image-container {
            position: relative;
            display: inline-block;
            border-top-left-radius: 250px;
            border-top-right-radius: 250px;
            padding: 25px;
            background-color: #b07b56;
            /* Border color */

        }

        .custom-image {
            width: 100%;
            border-top-left-radius: 230px;
            border-top-right-radius: 230px;
            display: block;
        }

        /* Heading & Text */
        .custom-heading {
            font-size: 32px;
            font-weight: bold;
            color: #8b5e3c;
        }

        .custom-paragraph {
            font-size: 16px;
            color: #6d4c32;
            line-height: 1.6;
        }

        .custom-paragraph span {
            font-weight: bold;
            color: #b07b56;
        }

        /* List Styling */
        .custom-list {
            list-style: none;
            padding: 0;
        }

        .custom-list li {
            font-size: 16px;
            color: #6d4c32;
            margin-bottom: 10px;
        }

        .custom-list li strong {
            color: #8b5e3c;
        }

        /* Button Styling */
        .custom-button {
            background-color: #b07b56;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            transition: 0.3s ease;
        }

        .custom-button:hover {
            background-color: #8b5e3c;
        }
    </style>
</head>

<body>

    <!-- Dynamic Slideshow -->
    <div class="carousel-container">
        <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach($slides as $index => $slide): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <img src="<?= htmlspecialchars($slide['image_path']) ?>" class="d-block w-100" alt="<?= htmlspecialchars($slide['alt_text']) ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <!-- Dynamic Welcome Section -->
    <div class="welcome-section">
        <h1><?= htmlspecialchars($welcome['title']) ?></h1>
        <div class="decorative-line"></div>
        <p class="welcome-text">
            <?= nl2br(htmlspecialchars($welcome['description'])) ?>
        </p>
    </div>

    <!-- Dynamic Video Section -->
    <?php if($welcome['video_path']): ?>
    <div class="video-container">
        <video id="hotelVideo" muted loop>
            <source src="<?= htmlspecialchars($welcome['video_path']) ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    <?php endif; ?>

    <!-- Dynamic Sections -->
    <?php foreach($sections as $section): ?>
    <div class="container_my-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="section-title"><?= htmlspecialchars($section['title']) ?></h2>
                <div class="title-underline">
                    <span class="line"></span>
                    <img src="index/divider2.svg" alt="Decorative Symbol" class="decorative">
                    <span class="line"></span>
                </div>
                <p class="section-text">
                    <?= nl2br(htmlspecialchars($section['description'])) ?>
                </p>
                <?php if($section['section_name'] === 'bar'): ?>
                    <!-- Special bar list handling -->
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <div class="image-frame">
                    <img src="<?= htmlspecialchars($section['image_path']) ?>" alt="<?= htmlspecialchars($section['title']) ?>" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Dynamic Amenities Carousel -->
    <div class="custom-carousel-container">
        <button class="custom-carousel-btn custom-prev">&#10094;</button>
        <div class="custom-carousel-wrapper">
            <?php foreach($amenities as $amenity): ?>
            <div class="custom-slide">
                <div class="custom-card">
                    <img src="<?= htmlspecialchars($amenity['image_path']) ?>">
                    <hr class="custom-separator">
                    <h3 class="slider-font"><?= htmlspecialchars($amenity['name']) ?></h3>
                    <p class="section-text-slider">
                        <?= htmlspecialchars($amenity['description']) ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button class="custom-carousel-btn custom-next">&#10095;</button>
    </div>

    <!-- Dynamic Cuisine Section -->
    <section class="custom-section">
        <div class="container-custom">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center">
                    <div class="custom-image-container">
                        <img src="<?= htmlspecialchars($cuisine['image_path']) ?>" alt="Hotel Interior" class="img-fluid custom-image">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="custom-heading"><?= htmlspecialchars($cuisine['title']) ?></h2>
                    <p class="custom-paragraph">
                        <?= nl2br(htmlspecialchars($cuisine['description'])) ?>
                    </p>
                    <?php if($cuisine['bullet_points']): 
                        $bulletPoints = json_decode($cuisine['bullet_points'], true);
                        if($bulletPoints): ?>
                        <ul class="custom-list">
                            <?php foreach($bulletPoints as $point): ?>
                            <li><strong><?= htmlspecialchars($point['title']) ?></strong> - <?= htmlspecialchars($point['description']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                    <?php endif; ?>
                    <button class="btn custom-button">Learn More</button>
                </div>
            </div>
        </div>
    </section>



    <script>
        $(document).ready(function() {
            let index = 0;
            const totalSlides = $(".custom-slide").length;
            let slidesToShow = getSlidesToShow(); // Function to determine slides per view

            function getSlidesToShow() {
                return window.innerWidth <= 576 ? 1 : window.innerWidth <= 992 ? 2 : 3;
            }

            function updateCarousel() {
                slidesToShow = getSlidesToShow(); // Update based on screen size
                const moveX = -(index * (100 / slidesToShow));
                $(".custom-carousel-wrapper").css("transform", `translateX(${moveX}%)`);
            }

            $(".custom-next").click(function() {
                if (index < Math.ceil(totalSlides / slidesToShow) - 1) {
                    index++;
                    updateCarousel();
                }
            });

            $(".custom-prev").click(function() {
                if (index > 0) {
                    index--;
                    updateCarousel();
                }
            });

            $(window).resize(function() {
                updateCarousel();
            });
        });
    </script>

</body>
</html>
<?php
include_once("footer.php");
?>