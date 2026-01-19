<?php require_once('../include/db_connection.php'); ?>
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
            padding: 40px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000; /* Ensure sidebar is above navbar */
            transition: transform 0.3s ease-in-out;
        }
        .sidebar.collapsed {
            transform: translateX(-260px); /* Hide sidebar */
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
        .navbar {
            position: fixed;
            top: 0;
            left: 260px;  /* Align with sidebar */
            width: calc(100% - 260px); /* Remaining width after sidebar */
            background-color: #5c3d2e;
            color: #fff;
            z-index: 2; /* Lower z-index than sidebar */
            transition: left 0.3s ease-in-out, width 0.3s ease-in-out;
        }
        .navbar.collapsed {
            left: 0;
            width: 100%; /* Expand navbar to full width */
        }
        .main-content {
            margin-left: 260px;
            margin-top: 56px;  /* To prevent overlap with fixed navbar */
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }
        .main-content.collapsed {
            margin-left: 0; /* Adjust main content when sidebar is hidden */
        }
        .btn-primary {
            background-color: #b08968;
            border: none;
        }
        .btn-primary:hover {
            background-color: #9c7358;
        }
        .toggle-btn {
            display: none; /* Hide toggle button by default */
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1001; /* Ensure toggle button is above sidebar */
            background-color: #b08968;
            border: none;
            color:rgb(255, 255, 255);
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px); /* Hide sidebar by default on small screens */
            }
            .sidebar.collapsed {
                transform: translateX(0); /* Show sidebar when toggled */
            }
            .navbar {
                left: 0;
                width: 100%; /* Expand navbar to full width */
            }
            .main-content {
                margin-left: 0; /* Adjust main content for small screens */
                margin-top: 56px;
            }
            .toggle-btn {
                display: block; /* Show toggle button on small screens */
            }
        }
    </style>
</head>
<body>
    <!-- Toggle Button -->
    <button class="toggle-btn" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a class="text-center mb-4" href="#">
            <img src="../images/hotel-logo.png" alt="Logo" height="60">
        </a>
        <ul class="nav flex-column">        
            <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fas fa-home me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-user fa-0.5x"></i>Users list</a></li>
            <li class="nav-item"><a class="nav-link" href="room_book.php"><i class="fas fa-bed"></i> Room Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="event.php"><i class="fas fa-monument"></i> Event Bookings</a></li>
            <li class="nav-item"><a class="nav-link" href="payment.php"><i class="fas fa-money-bill"></i> Payment</a></li>
            <li class="nav-item"><a class="nav-link" href="rooms.php"><i class="fas fa-bed"></i> Rooms</a></li>
            <li class="nav-item"><a class="nav-link" href="change_photos.php"><i class="fas fa-camera"></i> change photos</a></li>
            <li class="nav-item"><a class="nav-link" href="user_enquiry.php"><i class="fas fa-question-circle fa-0.5x"></i> Enquiry</a></li>
            <li class="nav-item"><a class="nav-link" href="coupon.php"><i class="fa fa-percent"></i> Discounts</a></li>
            <li class="nav-item"><a class="nav-link" href="change_footer.php"><i class="fas fa-info-circle fa-0.5x"></i> footer</a></li>
        </ul>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg mb-4" id="navbar">
        <div class="container-fluid">
            <h1 class="navbar-brand mb-0">MARRIOTT HOTELS</h1>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="profile.php"><i class="fas fa-user"></i> Profile</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary" href="logout.php" role="button">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <?php
            if (isset($content)) {
                include($content);
            }
        ?>
    </div>

    <script>
        // Toggle Sidebar
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const navbar = document.getElementById('navbar');
        const mainContent = document.getElementById('mainContent');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            navbar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>