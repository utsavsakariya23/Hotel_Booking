<?php
require_once '../include/db_connection.php';
$con = getDBConnection();

// Fetch enquiries from database
$query = "SELECT * FROM user_enquiries ORDER BY created_at DESC";
$result = $con->query($query);

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM user_enquiries WHERE id = ?"; // Changed from 'enquiries' to 'user_enquiries'
    $stmt = $con->prepare($delete_query);
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Enquiry deleted successfully";
        header("Location: user_enquiry.php"); // Corrected redirect
        exit();
    } else {
        $_SESSION['error_message'] = "Error deleting enquiry: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Enquiries</title>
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
            border-radius: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .message-cell {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <?php include 'sidebar_header.php'; ?>

    <div class="main-content">
        <h2 class="text-center mb-4">User Enquiries</h2>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $_SESSION['error_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($enquiry = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($enquiry['id']); ?></td>
                                    <td><?php echo htmlspecialchars($enquiry['name']); ?></td>
                                    <td><?php echo htmlspecialchars($enquiry['email']); ?></td>
                                    <td><?php echo htmlspecialchars($enquiry['subject']); ?></td>
                                    <td class="message-cell" title="<?php echo htmlspecialchars($enquiry['message']); ?>">
                                        <?php echo htmlspecialchars($enquiry['message']); ?>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($enquiry['created_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($enquiry['status'] == 'pending') ? 'warning' : 'success'; ?>">
                                            <?php echo ucfirst($enquiry['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="reply_user_enquiry.php?id=<?php echo $enquiry['id']; ?>" 
                                           class="btn btn-primary btn-sm">Reply</a>
                                        <a href="delete_user_enquiry.php?delete_id=<?php echo $enquiry['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Are you sure you want to delete this enquiry?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No enquiries found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.remove();
            });
        }, 5000);
    </script>
</body>
</html>