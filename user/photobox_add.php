<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['submit'])){

    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $memory_date = $_POST['memory_date'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    if(!empty($photo)){

        $new_name = time().'_'.$photo;

        move_uploaded_file(
            $tmp,
            "../uploads/".$new_name
        );

        mysqli_query(
            $conn,
            "INSERT INTO photobox(
                user_id,
                title,
                description,
                photo,
                memory_date
            ) VALUES (
                '$user_id',
                '$title',
                '$description',
                '$new_name',
                '$memory_date'
            )"
        );

        echo "
        <script>
            alert('Memory berhasil ditambahkan!');
            window.location='photobox.php';
        </script>
        ";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora</title>
    <link rel="icon" type="image/png" href="../img/logo-2.png">
    <link rel="stylesheet" href="../css/main.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>

    <!-- CONTENT -->
    <main class="content">

        <!-- header -->
        <div class="header">
            <?php include 'header.php'; ?>
        </div>
        <!-- SHOWCASE -->
        <div class="showcase">

            <div class="showcase-header">
                <h2>Add New Memory</h2>
                <p>Save your beautiful moments together 💕</p>
            </div>

            <form
                method="POST"
                enctype="multipart/form-data"
                class="profile-form">

                <div class="form-group">
                    <label>Memory Title</label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Our First Date"
                        required>
                </div>

                <div class="form-group">
                    <label>Memory Date</label>

                    <input
                        type="date"
                        name="memory_date"
                        required>
                </div>

                <div class="form-group">
                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Tell the story behind this memory..."
                        required></textarea>
                </div>

                <div class="form-group">
                    <label>Upload Photo</label>

                    <input
                        type="file"
                        name="photo"
                        accept="image/*"
                        required>
                </div>

                <div class="btn-group">

                    <a
                        href="photobox.php"
                        class="cancel-btn">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        name="submit"
                        class="edit-btn">
                        Save Memory
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>