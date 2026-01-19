<?php ob_start();
include 'include/db_connection.php';

// Fetch user profile picture if logged in
$profile_photo = 'images/hotel-logo.png'; // Default image
if (isset($_SESSION['user_id'])) {
    $con = getDBConnection();
    if ($con) {
        $stmt = $con->prepare("SELECT profile_image FROM tblusers WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                if (!empty($row['profile_image'])) {
                    $profile_photo = 'uploads/' . $row['profile_image'];
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marriott Hotels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            position: relative;
            transition: all 0.3s ease-in-out;
            margin: 0 10px;
            font-size: 20px;
            font-weight: 900;
            font-family: 'Playfair Display', serif;
            text-align: center;
            display: inline-block;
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
            background-color: transparent;
            padding: 8px 15px;
            border: none;
            text-decoration: none !important;
        }
        .btn-light:hover {
            background-color: transparent;
        }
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
        /* Ensure the container for buttons aligns text consistently */
        .auth-buttons {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        /* Ensure nav items and buttons have consistent spacing and alignment */
        .navbar-nav .nav-item,
        .auth-buttons .btn-light {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        /* Ensure the navbar-nav stays in one line */
        .navbar-nav {
            flex-wrap: nowrap; /* Prevent wrapping of nav items */
            white-space: nowrap; /* Prevent text from wrapping within items */
        }
        /* Adjust the container to ensure enough space */
        .container {
            max-width: 100%; /* Allow the container to use full width if needed */
            padding-left: 15px;
            padding-right: 15px;
        }
        .navbar-collapse {
            flex-grow: 1;
        }        
    </style>
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand" href="homepage.php">
                <img src="images/hotel-logo.png" alt="Logo" height="60">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link" href="roombook.php">Room Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="Bookings.php">Event Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="Wedding.php">Wedding</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about-us">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_us.php">User Inquiry</a></li>
                </ul>
            </div>
            <div class="auth-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <img src="<?php echo htmlspecialchars($profile_photo); ?>" 
                        alt="Profile Photo" 
                        class="rounded-circle" 
                        height="40" 
                        width="40"
                        style="object-fit: cover; margin-right: 10px;">
                    <a class="btn-light" href="profile_info.php">Profile</a>
                    <a class="btn-light" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn-light" href="login.php">Login</a>
                    <a class="btn-light" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
</body>
</html>