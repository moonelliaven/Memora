<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Ambil couple_id dulu sebelum proses form
$stmt = mysqli_prepare($conn, "SELECT couple_id FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $couple_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$couple_id = !empty($couple_id) ? (int) $couple_id : NULL;

if (isset($_POST['submit'])) {

    $title       = trim($_POST['title'] ?? '');
    $memory_date = !empty($_POST['memory_date']) ? $_POST['memory_date'] : NULL;

    $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $file_type     = $_FILES['image']['type'] ?? '';
    $tmp           = $_FILES['image']['tmp_name'] ?? '';
    $original_name = $_FILES['image']['name'] ?? '';

    if (empty($original_name)) {
        echo "<script>alert('Please select a photo.'); history.back();</script>";
        exit;
    }

    if (!in_array($file_type, $allowed_types)) {
        echo "<script>alert('Only JPG, PNG, WEBP, or GIF allowed.'); history.back();</script>";
        exit;
    }

    $ext      = pathinfo($original_name, PATHINFO_EXTENSION);
    $new_name = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest     = "../uploads/gallery/" . $new_name;

    if (!move_uploaded_file($tmp, $dest)) {
        echo "<script>alert('Failed to upload photo.'); history.back();</script>";
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO gallery (user_id, couple_id, image, title, memory_date)
         VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "iisss", $user_id, $couple_id, $new_name, $title, $memory_date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "<script>alert('Photo added successfully!'); window.location='gallery.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora</title>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="../img/logo-2.png">
</head>
<body>
<div class="dashboard">
    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>
    <main class="content">
        <div class="header">
            <?php include 'header.php'; ?>
        </div>
        <div class="showcase">
            <div class="showcase-header">
                <h2>Add New Photo 📸</h2>
                <p>Save another beautiful memory.</p>
            </div>
            <form method="POST" enctype="multipart/form-data" class="profile-form">
                <div class="form-group">
                    <label>Photo</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Title (Optional)</label>
                    <input type="text" name="title" placeholder="Example: Our First Date">
                </div>
                <div class="form-group">
                    <label>Date (Optional)</label>
                    <input type="date" name="memory_date">
                </div>
                <div class="btn-group">
                    <a href="gallery.php" class="cancel-btn">Cancel</a>
                    <button type="submit" name="submit" class="edit-btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Photo
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>