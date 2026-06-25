<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users WHERE id='$user_id'"
    )
);

$couple_id = $user['couple_id'];

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $url = mysqli_real_escape_string(
        $conn,
        $_POST['url']
    );

    $category = mysqli_real_escape_string(
        $conn,
        $_POST['category']
    );

    if($category == 'Custom'){

        $category = mysqli_real_escape_string(
            $conn,
            $_POST['custom_category']
        );

    }

    mysqli_query(
        $conn,
        "INSERT INTO links(
            couple_id,
            title,
            url,
            category
        ) VALUES(
            '$couple_id',
            '$title',
            '$url',
            '$category'
        )"
    );

    echo "
    <script>
        alert('Link added successfully!');
        window.location='links.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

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

        <!-- HEADER -->
        <!-- header -->
        <div class="header">
            <?php include 'header.php'; ?>
        </div>

        <!-- SHOWCASE -->
        <div class="showcase">

            <div class="showcase-header">
                <h2>Add New Link</h2>
                <p>
                    Save playlists, social media,
                    websites and memories together.
                </p>
            </div>

            <form
                method="POST"
                class="profile-form">

                <!-- TITLE -->

                <div class="form-group">
                    <label>Link Title</label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Spotify Playlist"
                        required>
                </div>

                <!-- URL -->

                <div class="form-group">
                    <label>URL</label>

                    <input
                        type="url"
                        name="url"
                        placeholder="https://example.com"
                        required>
                </div>

                <!-- CATEGORY -->

                <div class="form-group">
                    <label>Category</label>

                    <select
                        name="category"
                        id="category"
                        class="custom-select">

                        <option value="Social Media">
                            Social Media
                        </option>

                        <option value="Photobooth">
                            Photobooth
                        </option>

                        <option value="Music">
                            Music
                        </option>

                        <option value="Drive">
                            Drive
                        </option>

                        <option value="Maps">
                            Maps
                        </option>

                        <option value="Memories">
                            Memories
                        </option>

                        <option value="Gaming">
                            Gaming
                        </option>

                        <option value="Shopping">
                            Shopping
                        </option>

                        <option value="Custom">
                            Custom Category
                        </option>

                    </select>
                </div>

                <!-- CUSTOM CATEGORY -->

                <div
                    class="form-group"
                    id="customCategory"
                    style="display:none;">

                    <label>Custom Category</label>

                    <input
                        type="text"
                        name="custom_category"
                        placeholder="Example: Wedding">
                </div>

                <!-- BUTTONS -->

                <div class="btn-group">

                    <a
                        href="links.php"
                        class="cancel-btn">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        name="submit"
                        class="edit-btn">

                        Save Link

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

<script>

const category =
document.getElementById('category');

const customCategory =
document.getElementById('customCategory');

category.addEventListener('change', function(){

    if(this.value === 'Custom'){

        customCategory.style.display = 'flex';

    }else{

        customCategory.style.display = 'none';

    }

});

</script>

</body>
</html>