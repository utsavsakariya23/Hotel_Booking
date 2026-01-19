<?php
session_start();
require_once '../include/db_connection.php';
$con = getDBConnection();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data from database
$user_id = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT * FROM tblusers WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

// Calculate time since registration
$regDate = new DateTime($user['RegDate']);
$now = new DateTime();
$timeSinceReg = $regDate->diff($now)->format("%a days");

// Get last login time (you'll need to store this when users login)
$lastLogin = $user['UpdationDate'] ? new DateTime($user['UpdationDate']) : $regDate;
$lastLoginFormatted = $lastLogin->format('F j, Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?= htmlspecialchars($user['FullName']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
        }
        .main-content {
            padding: 20px;
            margin-left: 250px; /* Adjust based on sidebar width */
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<?php include 'sidebar_header.php'; ?>

<div class="main-content">
    <h1 class="mb-4">Profile</h1>
    <div class="card mb-4" style="max-width: 800px; margin: 0 auto;">
        <div class="card-body text-center">
            <!-- Profile Image -->
            <img src="<?= !empty($user['profile_image']) ? '../uploads/profile_images/'.$user['profile_image'] : 'https://via.placeholder.com/150' ?>" 
                 alt="Profile Picture" class="rounded-circle profile-img mb-3">
            
            <h3><?= htmlspecialchars($user['FullName']) ?></h3>
            <p class="text-muted"><?= ucfirst($user['role']) ?></p>
            <hr>
            
            <div class="row text-start">
                <div class="col-md-6">
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['EmailId']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($user['MobileNumber']) ?></p>
                    <p><strong>Location:</strong> Jetpur, Gujarat</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Joined:</strong> <?= $regDate->format('F j, Y') ?></p>
                    <p><strong>Last Login:</strong> <?= $lastLoginFormatted ?></p>
                    <p><strong>Status:</strong> <?= $user['is_verified'] ? 'Verified' : 'Pending Verification' ?></p>
                </div>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                <a href="update_profile.php" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit Profile
                </a>
                <a href="change_password.php" class="btn btn-secondary">
                    <i class="fas fa-key me-1"></i> Change Password
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>