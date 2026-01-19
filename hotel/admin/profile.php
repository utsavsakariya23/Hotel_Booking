

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Profile</title>
</head>
<body>

<?php include 'sidebar_header.php'; ?>
<div class="main-content">
    <h1 class="mb-4">Profile</h1>
    <div class="card mb-4" style="max-width: 800px; margin: 0 auto;">
      <div class="card-body text-center">
        <img src="https://via.placeholder.com/150" alt="Profile Picture" class="rounded-circle profile-img mb-3">
        <h3>John Doe</h3>
        <p class="text-muted">Administrator</p>
        <hr>
        <div class="row text-start">
          <div class="col-md-6">
            <p><strong>Email:</strong> john@example.com</p>
            <p><strong>Phone:</strong> +123 456 7890</p>
            <p><strong>Location:</strong> New York, USA</p>
          </div>
          <div class="col-md-6">
            <p><strong>Joined:</strong> January 15, 2021</p>
            <p><strong>Last Login:</strong> February 20, 2024</p>
            <p><strong>Status:</strong> Active</p>
          </div>
        </div>
        <div class="d-flex justify-content-center mt-4">
          <a href="update_profile.php" class="btn btn-primary me-2"><i class="fas fa-edit me-1"></i> Edit Profile</a>
          <a href="change_password.php" class="btn btn-secondary"><i class="fas fa-key me-1"></i> Change Password</a>
        </div>
      </div>
    </div>
  </div>

</body>
</html>