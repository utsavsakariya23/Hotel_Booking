<?php
include '../include/db_connection.php';
$con = getDBConnection();

if (!isset($_GET['id'])) {
    header("Location: room_book.php?msg=room_book+not+found&type=danger");
    exit();
}

$uid = $_GET['id'];

// Fetch user details
$query = "SELECT * FROM room_bookings WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: room_book.php?msg=room_book+not+found&type=danger");
    exit();
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4ede4;
            font-family: 'Arial', sans-serif;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .profile-picture {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 0 auto 20px auto;
        }
        .user-details p {
            font-size: 1.05rem;
        }
        .user-details span {
            font-weight: 600;
            color: #555;
        }
    </style>
</head>
<body>

<?php include 'sidebar_header.php'; ?>

<div class="main-content">
    <h2 class="text-center mb-4">User Profile</h2>

    <div class="card mx-auto" style="max-width: 700px;">
        <div class="card-body text-center">
           
            <div class="user-details text-start mt-3">
                <p><span>Name:</span> <?php echo htmlspecialchars($user['name']); ?></p>
                
                <p><span>Email:</span> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><span>Mobile:</span> <?php echo htmlspecialchars($user['phone']); ?></p>
                <p><span>Chack In Date:</span> <?php echo htmlspecialchars($user['check_in_date']); ?></p>
                <p><span>Chack Out Date:</span> <?php echo htmlspecialchars($user['check_out_date']); ?></p>
                <p><span>Number Of Person:</span> <?php echo htmlspecialchars($user['num_persons']); ?></p>
                <p><span>Room Type:</span> <?php echo htmlspecialchars($user['room_type']); ?></p>
                <p><span>Payment Method:</span> <?php echo htmlspecialchars($user['payment_method']); ?></p>
                <p><span>Status:</span> <?php echo htmlspecialchars($user['status']); ?></p>
            </div>

            <a href="users.php" class="btn btn-secondary mt-3"><i class="fas fa-arrow-left me-1"></i> Back to Users</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
