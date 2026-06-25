<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM links WHERE id='$id'"
);

$link = mysqli_fetch_assoc($query);

if(!$link){
    header("Location: links.php");
    exit;
}

if(isset($_POST['update'])){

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

    $custom_category = mysqli_real_escape_string(
        $conn,
        $_POST['custom_category']
    );

    if($category == 'Custom'){
        $category = $custom_category;
    }

    $icon = mysqli_real_escape_string(
        $conn,
        $_POST['icon']
    );

    mysqli_query(
        $conn,
        "UPDATE links SET
        title='$title',
        url='$url',
        category='$category',
        icon='$icon'
        WHERE id='$id'"
    );

    echo "
    <script>
        alert('Link updated successfully!');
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

    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>

    <main class="content">

        <!-- header -->
        <div class="header">
            <?php include 'header.php'; ?>
        </div>

        <div class="showcase">

            <div class="showcase-header">
                <h2>Edit Shared Link</h2>
                <p>
                    Update link information.
                </p>
            </div>

            <form
                method="POST"
                class="profile-form">

                <div class="form-group">

                    <label>Title</label>

                    <input
                        type="text"
                        name="title"
                        value="<?php echo $link['title']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>URL</label>

                    <input
                        type="url"
                        name="url"
                        value="<?php echo $link['url']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Category</label>

                    <select
                        name="category"
                        class="custom-select"
                        id="categorySelect">

                        <option value="Music">Music</option>
                        <option value="Drive">Drive</option>
                        <option value="Social Media">Social Media</option>
                        <option value="Shopping">Shopping</option>
                        <option value="Video">Video</option>
                        <option value="Custom">Custom</option>

                    </select>

                </div>

                <div
                    class="form-group"
                    id="customCategoryBox">

                    <label>Custom Category</label>

                    <input
                        type="text"
                        name="custom_category"
                        value="<?php echo $link['category']; ?>"
                        placeholder="Enter category">

                </div>

                <div class="form-group">

                    <label>Icon</label>

                    <select
                        name="icon"
                        class="custom-select">

                        <option value="fa-link">General Link</option>
                        <option value="fa-music">Music</option>
                        <option value="fa-google-drive">Drive</option>
                        <option value="fa-instagram">Instagram</option>
                        <option value="fa-youtube">YouTube</option>
                        <option value="fa-cart-shopping">Shopping</option>

                    </select>

                </div>

                <div class="btn-group">

                    <a
                        href="links.php"
                        class="cancel-btn">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        name="update"
                        class="edit-btn">

                        Update Link

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

<script>

const categorySelect =
document.getElementById('categorySelect');

const customBox =
document.getElementById('customCategoryBox');

function toggleCustom(){

    if(categorySelect.value === 'Custom'){
        customBox.style.display = 'flex';
    }else{
        customBox.style.display = 'none';
    }

}

toggleCustom();

categorySelect.addEventListener(
    'change',
    toggleCustom
);

</script>

</body>
</html>