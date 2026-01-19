<?php
include_once("header.php");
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
            /* Resize the whole website to 90% */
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



        /*extra*/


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

    <div class="carousel-container">
        <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="images/MAIN.jpg" class="d-block w-100" alt="Image 1">
                </div>
                <div class="carousel-item">
                    <img src="images/front.png" class="d-block w-100" alt="Image 2">
                </div>
                <div class="carousel-item">
                    <img src="images/loby.webp" class="d-block w-100" alt="Image 3">
                </div>
                <div class="carousel-item">
                    <img src="images/poolside-1.png" class="d-block w-100" alt="Image 4">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <!-- booking bar -->
    <div class="booking-bar">
        <span>Chreck Dates : </span>
        <span>Check-in - <input type="date"></span>
        <span>Check-out - <input type="date"></span>
        <span>Type of Room:
            <select>

                <option>Single Room</option>
                <option>Double Room</option>
                <option>Standard Room</option>
                <option>Luxury Room</option>
                <option>Maharaja Suite</option>
            </select>
        </span>
        <button class="book-btn">BOOK</button>
    </div>

    <section class="hotel-intro">
        <h1 class="hotel-title">The Marriott Hotel</h1>
        <p class="hotel-subtitle">"Luxury Living, Unmatched Comfort"</p>
        <div class="image-frame1">
            <img src="images/welcome.jpg" alt="Hotel Entrance" class="hotel-image">
        </div>
    </section>

    <div class="welcome-section">
        <h1>Welcome</h1>
        <div class="decorative-line"></div>
        <p class="welcome-text">
            <span class="highlight"><strong>Dynasty Hotels</span></strong>, a hallmark of elegance and refinement since
            <strong>1992</strong></span>. From its beginnings as a
            <strong>boutique establishment</strong></span>, Dynasty Hotels has flourished into
            a distinguished collection of properties, each embodying a unique blend of
            <span class="highlight"><strong>timeless luxury</strong></span> and <span class="highlight"><strong>contemporary sophistication</strong></span>.
        </p>
    </div>

    <!-- Video Section -->
    <div class="video-container">
        <video id="hotelVideo" muted loop>
            <source src="images/index1.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const video = document.getElementById("hotelVideo");

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        video.play(); // Play when visible
                    } else {
                        video.pause(); // Pause when out of view
                    }
                });
            }, {
                threshold: 0.5
            }); // Trigger when at least 50% of the video is visible

            observer.observe(video);
        });
    </script>


    <hr class="custom-line">

    <div class="about_us" id="about-us">
        <!-- the grand lobby -->
        <div class="container_my-5">
            <div class="row align-items-center">
                <!-- Text Section -->
                <div class="col-md-6">
                    <h2 class="section-title">The Grand Lobby</h2>
                    <div class="title-underline">
                        <span class="line"></span>
                        <img src="index\divider2.svg" alt="Decorative Symbol" class="decorative">
                        <span class="line"></span>
                    </div>
                    <p class="section-text">
                        Welcome to <span class="highlight">The Marriott Hotel</span>, where <span class="highlight">elegance
                            meets comfort</span>.Our <span class="highlight">grand lobby</span>, with its high ceilings, large windows,
                        and plush seating, creates an inviting atmosphere bathed in natural light. A <span class="highlight">magnificent
                            chandelier</span> adds sophistication, while our attentive concierge team is ready to assist with any needs.
                        Whether arriving, meeting, or unwinding, the Grand Lobby offers a <span class="highlight">memorable setting</span>.
                    </p>
                </div>

                <!-- Image Section -->
                <div class="col-md-6">
                    <div class="image-frame">
                        <img src="index\lobby.png" alt="Grand Lobby" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>

        <!-- Luxury Banquet -->
        <div class="container_my-5">
            <div class="row align-items-center">
                <!-- Image Section (Now on the Left) -->
                <div class="col-md-6 order-md-1">
                    <div class="image-frame">
                        <img src="index\leela-palace-kempinski-bangalore-bangalore-india-108556-2.webp" alt="luxury Banquet" class="img-fluid">
                    </div>
                </div>

                <!-- Text Section (Now on the Right) -->
                <div class="col-md-6 order-md-2">
                    <h2 class="section-title">Luxury Banquet</h2>
                    <div class="title-underline">
                        <span class="line"></span>
                        <img src="index\divider2.svg" alt="Decorative Symbol" class="decorative">
                        <span class="line"></span>
                    </div>
                    <p class="section-text">
                        <span class="highlight">The Marriott Hotel</span> embodies luxury with its grand columns, <span class="highlight">gilded details</span>, and <span class="highlight">sparkling
                            chandeliers</span>, creating a regal ambiance. Its interiors showcase exquisite craftsmanship,
                        from hand-carved moldings to lavish marble flooring. A perfect blend of <span class="highlight">royal elegance</span>
                        and <span class="highlight">modern sophistication</span>, it offers an experience of <span class="highlight">timeless grandeur.</span>
                    </p>
                </div>
            </div>
        </div>


        <!-- Luxury Bar -->
        <div class="container_my-5">
            <div class="row align-items-center">
                <!-- Text Section -->
                <div class="col-md-6">
                    <h2 class="section-title-bar">Luxury Bar</h2>
                    <div class="title-underline">
                        <span class="line"></span>
                        <img src="index\divider2.svg" alt="Decorative Symbol" class="decorative">
                        <span class="line"></span>
                    </div>
                    <p class="section-text">
                        Step into the regal splendor of <span class="highlight">The Marriott Lounge</span>, where grandeur meets indulgence
                        in a setting adorned with gilded chandeliers, hand-carved mahogany, and plush velvet
                        seating. Our exclusive selection boasts the <span class="highlight">World's rarest and most prestigious spirits</span>,
                        each a testament to <span class="highlight">craftsmanship</span> and <span class="highlight">heritage.</span>
                    </p>
                    <h3 class="bar-selection">Our curated collection includes:</h3>
                    <ul class="bar-list">
                        <li><strong>Louis XIII Cognac</strong> – A legendary elixir aged over a century, offering unrivaled depth and opulence.</li>
                        <li><strong>Macallan M</strong> – A whisky of rare refinement, aged in handcrafted sherry-seasoned oak casks.</li>
                        <li><strong>Dalmore 62</strong> – A collector’s masterpiece, known for its exquisite balance of chocolate, spice, and fruit notes.</li>
                        <li><strong>Yamazaki 55</strong> – The pinnacle of Japanese whisky, embodying decades of tradition and mastery.</li>
                        <li><strong>Hennessy Paradis Imperial</strong> – A symphony of elegance, blending the rarest eaux-de-vie for an unforgettable experience.</li>
                    </ul>

                    <p class="section-text">
                        Whether you’re celebrating a milestone or seeking an evening of pure indulgence, our
                        <span class="highlight">master mixologists</span> will craft the perfect pour.
                        <em>Savor the extraordinary</em> in an ambiance of sophistication, where every sip is a journey into luxury.
                        <span class="highlight">Welcome to the epitome of elite indulgence.</span>
                    </p>
                </div>

                <!-- Image Section -->
                <div class="col-md-6">
                    <div class="image-frame">
                        <img src="index\bar.jpg" alt="bar" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>

        <!-- Elegant Dinner -->
        <div class="container_my-5">
            <div class="row align-items-center">
                <!-- Image Section (Now on the Left) -->
                <div class="col-md-6 order-md-1">
                    <div class="image-frame">
                        <img src="index\Culinary.jpg.webp" alt="elegant dinner" class="img-fluid">
                    </div>
                </div>

                <!-- Text Section (Now on the Right) -->
                <div class="col-md-6 order-md-2">
                    <h2 class="section-title">Elegant Dinner</h2>
                    <div class="title-underline">
                        <span class="line"></span>
                        <img src="index\divider2.svg" alt="Decorative Symbol" class="decorative">
                        <span class="line"></span>
                    </div>
                    <div class="dining-experience">

                        <p class="section-text">
                            Step into a world of culinary sophistication, Experience culinary sophistication
                            with expertly crafted dishes made from the finest ingredients. Indulge in luxury,
                            exquisite flavors, and impeccable presentation with every course.
                        </p>

                        <h3 class="bar-selection">Signature Dishes:</h3>
                        <ul class="bar-list">
                            <li><strong>Imperial Black Truffle Risotto</strong> – A rich and creamy masterpiece infused with aged Parmesan and adorned with freshly shaved black truffles.</li>
                            <li><strong>Golden Wagyu Steak</strong> – Succulent, marbled A5 Wagyu steak, seared to perfection and delicately brushed with edible gold for a truly opulent experience.</li>
                            <li><strong>Royal Caviar Tasting</strong> – A refined selection of the world’s finest caviar, paired with artisanal blinis and crème fraîche for an unforgettable palate sensation.</li>
                        </ul>

                        <h3 class="bar-selection">Meet Our Renowned Chef</h3>
                        <p class="section-text">
                            Chef <span class="highlight">Alexandre Moreau</span>, a globally acclaimed master of haute cuisine with <span class="highlight">25+ years </span>of
                            experience, leads our kitchen. Trained in Michelin-starred restaurants across <span class="highlight">Paris, London,
                                and Dubai</span>, he blends tradition with innovation. His passion for rare <span class="highlight">ingredients</span> and <span class="highlight">culinary</span>
                            perfection creates an <span class="highlight">unparalleled</span> dining experience.
                        </p>
                        <button class="book-btn-us">Book Table</button>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <hr class="custom-line">


    <h1 style="font-size: 70px; font-weight: bold; color: #4A3C26; text-align: center;font-family: 'Playfair Display', serif; letter-spacing: 1px;">
        "Experience Royalty, Indulgence & Prestige"
    </h1>
    <h3 style="font-size: 35px; font-weight: bold; color: #4A3C26; text-align: center;font-family: 'Playfair Display', serif; letter-spacing: 1px; margin-top: 27px;">
        "Our Gym, Spa, and Pool – For Your Complete Well-Being"
    </h3>

    <div class="custom-carousel-container">
        <button class="custom-carousel-btn custom-prev">&#10094;</button>
        <div class="custom-carousel-wrapper">
            <!-- Slides -->
            <div class="custom-slide">
                <div class="custom-card"><img src="index\pool3.webp">
                    <hr class="custom-separator">

                    <h3 class="slider-font">Pools</h3>
                    <p class="section-text-slider">
                        Relax in our elegant pool area, surrounded by lush greenery
                        and comfortable loungers. Enjoy refreshing dips and attentive
                        poolside service for a truly serene escape.
                    </p>
                </div>
            </div>
            <div class="custom-slide">
                <div class="custom-card"><img src="index\hotel-7885138_1280.webp">
                    <hr class="custom-separator">
                    <h3 class="slider-font">Outdoor Area</h3>
                    <p class="section-text-slider">
                        Unwind in our relaxing outdoor area, featuring
                        comfortable seating and scenic views for
                        a peaceful escape.
                    </p>
                </div>
            </div>
            <div class="custom-slide">
                <div class="custom-card"><img src="index\Amenities-Gym.webp">
                    <hr class="custom-separator">
                    <h3 class="slider-font">Gym</h3>
                    <p class="section-text-slider">
                        Stay active in our state-of-the-art gym, equipped
                        with modern fitness equipment and designed for
                        all levels of workout.</p>
                </div>
            </div>
            <div class="custom-slide">
                <div class="custom-card"><img src="index\garden.jpg">
                    <hr class="custom-separator">
                    <h3 class="slider-font">Garden</h3>
                    <p class="section-text-slider">
                        Stroll through our beautifully landscaped garden, a
                        peaceful oasis filled with lush greenery and vibrant flowers,
                        perfect for relaxation and reflection.
                    </p>
                </div>
            </div>
            <div class="custom-slide">
                <div class="custom-card"><img src="index\children-area.avif">
                    <hr class="custom-separator">
                    <h3 class="slider-font">Children's Area</h3>
                    <p class="section-text-slider">
                        Our children's area offers a safe and fun environment with
                        engaging activities and play zones, perfect for young guests
                        to explore and enjoy.
                    </p>
                </div>
            </div>
            <div class="custom-slide">
                <div class="custom-card"><img src="index\children-area.avif">
                    <hr class="custom-separator">
                    <h3 class="slider-font">Children's Area</h3>
                    <p class="section-text-slider">
                        Our children's area offers a safe and fun environment with
                        engaging activities and play zones, perfect for young guests
                        to explore and enjoy.
                    </p>
                </div>
            </div>

        </div>
        <button class="custom-carousel-btn custom-next">&#10095;</button>
    </div>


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

    <hr class="custom-line">

    <section class="custom-section">
        <div class="container-custom">
            <div class="row align-items-center">
                <!-- Left Side (Image) -->
                <div class="col-lg-6 text-center">
                    <div class="custom-image-container">
                        <img src="index\design-and-detailing.png" alt="Hotel Interior" class="img-fluid custom-image">
                    </div>
                </div>

                <!-- Right Side (Text Content) -->
                <div class="col-lg-6">
                    <h2 class="custom-heading">Explore Our Finest Cuisines</h2>
                    <p class="custom-paragraph">
                        Discover a world of <span>exquisite tastes</span> and <span>elegant presentation</span>.
                        From <span>dining experiences</span> to <span>intricate designs</span>, our spaces provide the perfect
                        setting for a memorable meal. Our range of cuisines offers something for everyone,
                        blending <span>traditional flavors</span> with <span>modern techniques</span>.
                    </p>
                    <p class="custom-paragraph">
                        Since opening our doors in <strong>1992</strong>, we have been dedicated to providing an unmatched
                        blend of <span>luxury</span> and <span>comfort</span>. Whether you are here to relax or to savor
                        some of the <span>finest culinary offerings</span>, we ensure an experience that leaves a
                        <span>lasting impression</span>.
                    </p>
                    <p class="custom-paragraph">
                        Our guests also enjoy exclusive access to <span>state-of-the-art amenities</span>,
                        including our <span>lavish spa</span>, <span>beautiful landscaped gardens</span>, and
                        <span>exceptional event spaces</span> perfect for <span>weddings</span> and
                        <span>corporate gatherings</span>.
                    </p>
                    <ul class="custom-list">
                        <li><strong>Authentic International Cuisine</strong> – A blend of global flavors to excite your palate.</li>
                        <li><strong>Locally Sourced Ingredients</strong> – Fresh and sustainable, supporting local farmers.</li>
                        <li><strong>Exquisite Dining Spaces</strong> – Perfect for intimate dinners or grand celebrations.</li>
                        <li><strong>Dedicated Culinary Team</strong> – Bringing passion and expertise to every dish.</li>
                    </ul>
                    <button class="btn custom-button">Learn More</button>
                </div>
            </div>
        </div>
    </section>



</body>



</html>

<?php
include_once("footer.php");
?>