<?php
include '../include/db_connection.php';
$con = getDBConnection();
// Message setup
$msg = '';
$type = '';

// Check if ID is passed via GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Check if the user exists before deleting
    $check = $con->prepare("SELECT id FROM tblusers WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Proceed to delete
        $delete = $con->prepare("DELETE FROM tblusers WHERE id = ?");
        $delete->bind_param("i", $id);

        if ($delete->execute()) {
            $msg = "User deleted successfully.";
            $type = "success";
        } else {
            $msg = "Failed to delete user.";
            $type = "danger";
        }
    } else {
        $msg = "User not found.";
        $type = "warning";
    }
} else {
    $msg = "Invalid request.";
    $type = "danger";
}

// Redirect back to users list with message
header("Location: users.php?msg=" . urlencode($msg) . "&type=" . $type);
exit();
?>
