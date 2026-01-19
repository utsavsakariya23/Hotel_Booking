<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Profile</title>
  <style>
    .card {
      max-width: 500px;
      width: 100%;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 2px 4px 8px rgba(0, 0, 0, 0.1);
      align-self: center;
    }
  </style>
</head>
<body>
  <?php include 'sidebar_header.php'; ?>
  <div class="main-content">
    <div class="card">
      <h3 class="text-center mb-3">Change Password</h3>
      <form action="change_password_action.php" method="POST" id="passwordForm">
        <div class="mb-3">
          <label for="current_password" class="form-label">Current Password</label>
          <input type="password" class="form-control" id="current_password" name="current_password" required>
        </div>
        <div class="mb-3">
          <label for="new_password" class="form-label">New Password</label>
          <input type="password" class="form-control" id="new_password" name="new_password" required>
          <div class="form-text">At least 8 chars, 1 uppercase, 1 number, 1 special character.</div>
        </div>
        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirm New Password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Change Password</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('passwordForm').addEventListener('submit', function(event) {
      const password = document.getElementById('new_password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

      if (!passwordPattern.test(password)) {
        alert('Password must be at least 8 characters long and include one uppercase letter, one number, and one special character.');
        event.preventDefault();
      } else if (password !== confirmPassword) {
        alert('Passwords do not match.');
        event.preventDefault();
      }
    });
  </script>
</body>
</html>
