<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f4ede4; 
            font-family: 'Playfair Display', serif;
        }
        .sidebar {
            height: 100vh;
            background: linear-gradient(to bottom, #5c3d2e, #3a2721);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #b08968;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        .navbar {
            background-color: #5c3d2e;
            color: #fff;
        }
        .navbar .nav-item a {
            color: #fff;
            margin-right: 15px;
        }
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .btn-primary:hover {
            background-color: #9c7358;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <a class="text-center mb-4" href="#">
    <img src="images/hotel-logo.png" alt="Logo" height="60">
    </a>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="room_book.php"><i class="fas fa-bed"></i>RoomBook</a></li>
        <li class="nav-item"><a class="nav-link" href="event.php"><i class="fas fa-monument"></i>Events</a></li>
        <li class="nav-item"><a class="nav-link" href="payment.php"><i class="fas fa-money-bill"></i>Payment</a></li>
        <li class="nav-item"><a class="nav-link" href="staff.php"><i class="fas fa-walking"></i></i>Staff</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid">
            <h1 class="navbar-brand mb-0">Dashboard</h1>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="notificationsDropdown" style="background-color: #5c3d2e; border: none;">
                        <li><a class="dropdown-item" href="#">New user registered</a></li>
                        <li><a class="dropdown-item" href="#">Order #1234 placed</a></li>
                        <li><a class="dropdown-item" href="#">Profile updated</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li class="nav-item"><a class="btn btn-primary" href="#">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Dynamic Content -->
    <?php
        if (isset($content)) {
            include($content);
        }
    ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>
