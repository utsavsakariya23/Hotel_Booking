<?php
include '../include/db_connection.php';
$con = getDBConnection();
$msg = '';
$type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $is_verified = isset($_POST['is_verified']) ? 1 : 0;

    $profile_image = null; // Still needed to match bind_param, but image upload is skipped

    // Check if email already exists
    $check = $con->prepare("SELECT id FROM tblusers WHERE EmailId = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $msg = "This email is already registered.";
        $type = "danger";
    } else {
        // Prepare the insert statement with all fields
        $insert = $con->prepare("INSERT INTO tblusers (FullName, MobileNumber, EmailId, Password, is_verified) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("ssssi", $fullname, $mobile, $email, $password, $is_verified);
        
        

        if ($insert->execute()) {
            $msg = "User added successfully!";
            $type = "success";
            $_POST = array();
        } else {
            $msg = "Failed to add user: " . $con->error;
            $type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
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
        label.error {
            color: #dc3545;
            font-size: 0.9em;
            margin-top: 5px;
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
    <h1 class="mb-4">Add User</h1>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert" id="alertMsg">
            <?= $msg ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-body">
            <form id="userForm" action="" method="POST" novalidate>
                <div class="mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="fullname" id="fullname" 
                           value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" id="email" 
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="mobile" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" name="mobile" id="mobile" 
                           value="<?= isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : '' ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="is_verified" id="is_verified" 
                           <?= (isset($_POST['is_verified']) && $_POST['is_verified']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_verified">Verified User</label>
                </div>
                
                <div class="text-center">
                    <button type="submit" name="add_user" class="btn btn-primary"><i class="fas fa-save me-1"></i> Add User</button>
                    <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#userForm').validate({
            rules: {
                fullname: { required: true, minlength: 2 },
                email: { required: true, email: true },
                mobile: { required: true, minlength: 10, maxlength: 15, digits: true },
                password: { required: true, minlength: 8 }
            },
            messages: {
                fullname: "Enter at least 2 characters.",
                email: "Enter a valid email address.",
                mobile: "Enter a valid phone number (10-15 digits).",
                password: "Password must be at least 8 characters."
            },
            errorElement: 'label',
            errorPlacement: function (error, element) {
                error.insertAfter(element);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            }
        });

        // Auto-hide alert after 5 seconds
        setTimeout(function () {
            const alertBox = document.getElementById('alertMsg');
            if (alertBox) {
                alertBox.classList.remove('show');
                alertBox.classList.add('hide');
            }
        }, 5000);
    });
</script>
</body>
</html>
