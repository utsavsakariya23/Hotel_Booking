<?php
$upload_dir = 'uploads/';
$allowed_image_types = ['image/jpeg', 'image/png'];
$allowed_video_types = ['video/mp4'];
$message = isset($_GET['message']) ? htmlspecialchars($_GET['message']) : '';

// Ensure uploads directory exists
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['media_file'])) {
    $file = $_FILES['media_file'];
    $file_type = mime_content_type($file['tmp_name']);
    $file_name = basename($file['name']);
    $target_file = $upload_dir . $file_name;

    if (in_array($file_type, array_merge($allowed_image_types, $allowed_video_types))) {
        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $message = "File uploaded successfully.";
        } else {
            $message = "Error uploading file.";
        }
    } else {
        $message = "Invalid file type. Only JPG, PNG, and MP4 files are allowed.";
    }
}

// Fetch uploaded media files
$media_files = array_diff(scandir($upload_dir), ['.', '..']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Media Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .media-container {
            margin-left: 260px;
            padding: 20px;
        }
        .card {
            max-width: 600px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .img-preview {
            width: 100%;
            max-width: 150px;
            max-height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }
        .media-item {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<?php include 'sidebar_header.php'; ?>

<div class="media-container">
    <h2>Media Management</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <form action="" method="POST" enctype="multipart/form-data">
            <label class="form-label">Upload Media (JPG, PNG, MP4):</label>
            <input type="file" name="media_file" class="form-control" required>
            <button type="submit" class="btn btn-primary mt-2">Upload</button>
        </form>
    </div>

    <h4 class="mt-4">Uploaded Media</h4>
    <div class="row">
        <?php foreach ($media_files as $file): ?>
            <?php $file_path = $upload_dir . $file; ?>
            <div class="col-md-4 media-item">
                <?php if (in_array(mime_content_type($file_path), $allowed_image_types)): ?>
                    <img src="<?= $file_path ?>" class="img-preview" alt="Image">
                <?php elseif (in_array(mime_content_type($file_path), $allowed_video_types)): ?>
                    <video width="100%" height="150" controls>
                        <source src="<?= $file_path ?>" type="video/mp4">
                    </video>
                <?php endif; ?>
                <p class="mt-2"><?= $file ?></p>
                <a href="delete_media.php?file=<?= urlencode($file) ?>" class="btn btn-danger btn-sm">Delete</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
