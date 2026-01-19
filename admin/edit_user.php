<?php
include '../include/db_connection.php';
$con = getDBConnection();
$msg = "";
$type = "";

// Get user details
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $query = $con->prepare("SELECT * FROM tblusers WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 0) {
        header("Location: users.php?msg=User not found&type=warning");
        exit();
    }

    $user = $result->fetch_assoc();
} else {
    header("Location: users.php?msg=Invalid user ID&type=danger");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $is_verified = isset($_POST['is_verified']) ? 1 : 0;

    // Prepare the update statement
    $update = $con->prepare("UPDATE tblusers SET FullName = ?, MobileNumber = ?, EmailId = ?, is_verified = ? WHERE id = ?");
    $update->bind_param("sssii", $fullname, $mobile, $email, $is_verified, $id);

    if ($update->execute()) {
        header("Location: users.php?msg=User updated successfully&type=success");
        exit();
    } else {
        $msg = "Failed to update user: " . $con->error;
        $type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f4ede4;
        }
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
<?php include 'sidebar_header.php'; ?>

<div class="main-content">
    <h2>Edit User</h2>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
            <?= $msg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <script>
            setTimeout(() => {
                const alert = document.querySelector('.alert');
                if (alert) alert.remove();
            }, 5000);
        </script>
    <?php endif; ?>

    <div class="card" style="max-width:700px;">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['FullName']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['EmailId']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="mobile" class="form-control" value="<?= htmlspecialchars($user['MobileNumber']) ?>" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_verified" class="form-check-input" id="is_verified" <?= $user['is_verified'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_verified">Verified User</label>
                </div>
                <div class="text-center">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-save me-1"></i> Update User</button>
                    <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>