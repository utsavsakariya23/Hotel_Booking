<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marriott Hotels</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<!-- Custom CSS -->
<style>
    .container {
        background-color: rgb(255, 255, 255);
    }

    .navbar {
        background-color: rgb(255, 255, 255) !important;
        background-color: white !important;
    }

    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

    .navbar-nav .nav-link,
    .btn-light {
        color: #B29C7E !important;
        /* Royal Cream Color */
        position: relative;
        transition: all 0.3s ease-in-out;
        margin: 0 15px;
        font-size: 20px;
        font-weight: 900;
        font-family: 'Playfair Display', serif;
    }

    .navbar-nav .nav-link::after,
    .btn-light::after {
        content: '';
        position: absolute;
        width: 0;
        height: 1px;
        background-color: rgb(68, 50, 20);
        left: 50%;
        bottom: -3px;
        transition: all 0.3s ease-in-out;
        transform: translateX(-50%);
    }

    .navbar-nav .nav-link:hover::after,
    .btn-light:hover::after {
        width: 100%;
    }

    .btn-light {
        background-color: rgba(68, 50, 20, 0);
        padding: 8px 15px;
    }

    .btn-light:hover {
        background-color: rgba(68, 50, 20, 0);
    }

    /* Updated Styles for new tag names */
    .heading-content {
        font-family: 'Playfair Display', serif;
        font-weight: bold;
        font-size: 24px;
        color: #B29C7E;
    }

    .text-content {
        font-size: 16px;
        color: #444;
        line-height: 1.6;
    }
</style>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="images/hotel-logo.png" alt="Logo" height="60">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="homepage.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Rooms.php">Rooms</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Bookings.php">Bookings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Wedding.php">Wedding</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about-us">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#footer">Contanct Us</a>
                        </li>
                    </ul>
                </div>
                <a class="btn-light" href="log-in.php">Login</a>
            </div>
        </nav>
    </header>


</body>

</html>