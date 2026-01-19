<?php
include '../include/db_connection.php';
$con = getDBConnection();
if (!isset($_GET['id'])) {
    header("Location: users.php?msg=User+ID+is+missing&type=danger");
    exit();
}

$uid = $_GET['id'];

// Fetch user details
$query = "SELECT * FROM tblusers WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: users.php?msg=User+not+found&type=danger");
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto;
            display: block;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .user-details {
            font-size: 1.1rem;
            color: #333;
        }
        .user-details span {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>

<?php include 'sidebar_header.php'; ?>

<div class="main-content">
    <h1 class="mb-4 text-center">User Details</h1>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-body text-center">
            <!-- Profile Picture -->
            <img src="../uploads/profile_pictures/<?php echo htmlspecialchars($user['profile_picture'] ?? 'default.jpg'); ?>" 
                alt="Profile Picture" 
                class="profile-picture mb-4">

            <!-- User Details -->
            <div class="user-details">
                <p><span>Full Name:</span> <?php echo htmlspecialchars($user['FullName']); ?></p>
                <p><span>Email:</span> <?php echo htmlspecialchars($user['EmailId']); ?></p>
                <p><span>Phone Number:</span> <?php echo htmlspecialchars($user['MobileNumber']); ?></p>
                <p><span>Role:</span> <?php echo htmlspecialchars($user['role']); ?></p>
                <p><span>Register Date:</span> <?php echo htmlspecialchars($user['RegDate']); ?></p>
            </div>

            <!-- Back Button -->
            <div class="text-center mt-4">
                <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Users</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
