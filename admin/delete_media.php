<?php
$upload_dir = 'uploads/';

if (isset($_GET['file'])) {
    $file = basename($_GET['file']); // Prevent directory traversal
    $file_path = $upload_dir . $file;

    if (file_exists($file_path)) {
        unlink($file_path);
        $message = urlencode("File deleted successfully.");
    } else {
        $message = urlencode("File not found.");
    }
} else {
    $message = urlencode("No file specified.");
}

header("Location: change_photos.php");
exit();
