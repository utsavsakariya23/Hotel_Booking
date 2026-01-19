<?php
include_once("header.php");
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
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        .room-header {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: #b29f82;
        }

        .room-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            padding: 20px;
        }

        .room-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 45%;
            text-align: center;
            padding-bottom: 20px;
        }

        .room-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-bottom: 5px solid #d4b895;
        }

        .room-info {
            padding: 20px;
            flex: 1;
            font-family: 'Playfair Display', serif;
        }

        .room-info h3 {
            font-size: 1.8em;
            color: #b29f82;
            margin-bottom: 10px;
        }

        .room-amenities {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            list-style-type: none;
            padding: 0;
        }

        .amenity-item {
            text-align: center;
            width: 90px;
        }

        .amenity-item img {
            width: 71px;
            height: 60px;
            margin-bottom: 5px;
        }

        .amenity-item p {
            font-size: 0.9em;
            color: #777;
            margin: 0;
        }

        .learn-more {
            display: inline-block;
            margin-top: 15px;
            font-size: 1em;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #b29f82;
            padding-bottom: 3px;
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
    </style>
</head>

<>
    <section class="room-header">
        <h1>Rooms</h1>
    </section>
    <section class="room-container">
        <div class="room-card">
            <img src="stay\double room.jpg" alt="Palace Suite" class="room-image">
            <div class="room-info">
                <h3>Single Bed Room</h3>
                <ul class="room-amenities">
                    <li class="amenity-item">
                        <img src="stay/king.png" alt="King Bed">
                        <p>1 King</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/internet.webp" alt="Internet">
                        <p>Internet</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/bathtub.webp" alt="Bathtub">
                        <p>Bathtub</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/rain shower.png" alt="Rain shower">
                        <p>Rain shower</p>
                    </li>
                </ul>
                <a href="#" class="learn-more">Learn more</a>
            </div>
        </div>
        <div class="room-card">
            <img src="stay\single room.jpg" alt="Palace Suite" class="room-image">
            <div class="room-info">
                <h3>Double Bed Room</h3>
                <ul class="room-amenities">
                    <li class="amenity-item">
                        <img src="stay/king.png" alt="King Bed">
                        <p>1 King</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/internet.webp" alt="Internet">
                        <p>Internet</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/bathtub.webp" alt="Bathtub">
                        <p>Bathtub</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/rain shower.png" alt="Rain shower">
                        <p>Rain shower</p>
                    </li>
                </ul>
                <a href="#" class="learn-more">Learn more</a>
            </div>
        </div>
    </section>

    <section class="room-container">
        <div class="room-card">
            <img src="stay/Luxury Suite.jpg" alt="Luxury Suite" class="room-image">
            <div class="room-info">
                <h3>Luxury Suite</h3>
                <ul class="room-amenities">
                    <li class="amenity-item">
                        <img src="stay/king.png" alt="King Bed">
                        <p>1 King</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/internet.webp" alt="Internet">
                        <p>Internet</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/rain shower.png" alt="Rain Shower">
                        <p>Rain Shower</p>
                    </li>
                </ul>
                <a href="#" class="learn-more">Learn more</a>
            </div>
        </div>

        <div class="room-card">
            <img src="stay/Duplex Suite.jpg" alt="Duplex Suite" class="room-image">
            <div class="room-info">
                <h3>Duplex Suite</h3>
                <ul class="room-amenities">
                    <li class="amenity-item">
                        <img src="stay/king.png" alt="King Bed">
                        <p>1 King</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/internet.webp" alt="Internet">
                        <p>Internet</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/rain shower.png" alt="Rain Shower">
                        <p>Rain Shower</p>
                    </li>
                </ul>
                <a href="#" class="learn-more">Learn more</a>
            </div>
        </div>
    </section>

    <section class="room-container">
        <div class="room-card">
            <img src="stay/Maharaja Suite.jpg" alt="Maharaja Suite" class="room-image">
            <div class="room-info">
                <h3>Maharaja Suite</h3>
                <ul class="room-amenities">
                    <li class="amenity-item">
                        <img src="stay/king.png" alt="King Bed">
                        <p>1 King</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/internet.webp" alt="Internet">
                        <p>Internet</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay\sofa.png" alt="Sofa Bed">
                        <p>Sofa Bed</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/bathtub.webp" alt="Bathtub">
                        <p>Bathtub</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/rain shower.png" alt="Rain Shower">
                        <p>Rain Shower</p>
                    </li>
                </ul>
                <a href="#" class="learn-more">Learn more</a>
            </div>
        </div>

        <div class="room-card">
            <img src="stay/Royal Suite.jpg" alt="Royal Suite" class="room-image">
            <div class="room-info">
                <h3>Royal Suite</h3>
                <ul class="room-amenities">
                    <li class="amenity-item">
                        <img src="stay/king.png" alt="King Bed">
                        <p>1 King</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/internet.webp" alt="Internet">
                        <p>Internet</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay\sofa.png" alt="Sofa Bed">
                        <p>Sofa Bed</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/bathtub.webp" alt="Bathtub">
                        <p>Bathtub</p>
                    </li>
                    <li class="amenity-item">
                        <img src="stay/rain shower.png" alt="Rain Shower">
                        <p>Rain Shower</p>
                    </li>
                </ul>
                <a href="#" class="learn-more">Learn more</a>
            </div>
        </div>
    </section>



    <div class="card-container">
        <div class="card">
            <img src="stay\Card Maharaja-Suite .jpg" alt="Swimming Pool">
            <div class="card-title">Maharaja Suite</div>
            <div class="card-description">
                Experience royal luxury in our Maharaja Suite, adorned with exquisite decor and spacious elegance.
            </div>
        </div>

        <div class="card">
            <img src="stay\Card Royal-Suite.webp" alt="Health & Fitness Centre">
            <div class="card-title">Royal Suite</div>
            <div class="card-description">
                Discover the epitome of elegance in our Royal Suite. This suite boasts regal decor, a spacious living area, and stunning views.
            </div>
        </div>

        <div class="card">
            <img src="stay\Card Deluxe-Room.webp" alt="Kaya Kalp - The Spa">
            <div class="card-title">Deluxe Suite</div>
            <div class="card-description">
                : Experience the ultimate in luxury with our Deluxe Suite, featuring elegant décor, a spacious living area, and stunning views.
            </div>
        </div>

    </div>

    <div class="card-container">
        <div class="card">
            <img src="stay\Card Luxury Suite.webp" alt="Swimming Pool">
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


    </body>

</html>

<?php
include_once("footer.php");
?>