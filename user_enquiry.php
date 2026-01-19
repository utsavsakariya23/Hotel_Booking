<?php
require_once 'include/db_connection.php';

// Check user session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$con = getDBConnection();

// First, get the user's email from tblusers
$user_sql = "SELECT EmailId FROM tblusers WHERE id = ?";
$user_stmt = $con->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result && $user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
    $user_email = $user['EmailId'];
    
    // Now get enquiries for this email
    $sql = "SELECT id, message, reply_message, created_at FROM user_enquiries WHERE email = ? ORDER BY created_at DESC";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // User not found
    $result = false;
}
$user_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Enquiries | Marriott Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f0e1;
            font-family: 'Playfair Display', serif;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
            transition: margin-left 0.3s ease-in-out;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px);
                transition: transform 0.3s ease-in-out;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .toggle-btn {
                display: block;
                position: fixed;
                top: 10px;
                left: 10px;
                z-index: 1000;
                background-color: #B29C7E;
                border: none;
                color: white;
                padding: 10px;
                border-radius: 5px;
                cursor: pointer;
            }
        }
        .toggle-btn {
            display: none;
        }
    </style>
</head>
<body>
    <?php include 'profile.php'; ?>
    <div class="main-content">
        <h2 class="text-center mb-4">My Enquiries</h2>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Enquiry ID</th>
                    <th>Your Message</th>
                    <th>Admin Reply</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($result) && $result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= htmlspecialchars($row['id']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                            <td>
                                <?= $row['reply_message'] ? nl2br(htmlspecialchars($row['reply_message'])) : '<span class="text-muted">Pending</span>' ?>
                            </td>
                            <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">You have not submitted any enquiries yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close();
}
$con->close();
?>