<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Ambil couple_id user */
$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT couple_id
        FROM users
        WHERE id='$user_id'"
    )
);

$couple_id = $user['couple_id'];

/* Jika belum punya affinity */
if(empty($couple_id)){

    $query = mysqli_query(
        $conn,
        "SELECT *
        FROM photobox
        WHERE user_id='$user_id'
        ORDER BY created_at DESC"
    );

}
/* Jika sudah affinity */
else{

    $query = mysqli_query(
        $conn,
        "SELECT p.*
        FROM photobox p
        INNER JOIN users u
        ON p.user_id=u.id
        WHERE u.couple_id='$couple_id'
        ORDER BY p.created_at DESC"
    );

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora</title>

    <link rel="stylesheet" href="../css/main.css">
    <link rel="icon" type="image/png" href="../img/logo-2.png">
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

        <div class="photobox-top">

            <div class="showcase-header">
                <h2>Photobox Collection</h2>
                <p>Save every smile, every memory, every story.</p>
            </div>

            <a href="photobox_add.php" class="add-btn">
                <i class="fa-solid fa-plus"></i>
                Add Memory
            </a>

        </div>

            <div class="photo-grid">

            <?php
            if(mysqli_num_rows($query) > 0){

                while($row = mysqli_fetch_assoc($query)){
            ?>

                <div class="photo-card">
                    <img
                        src="../uploads/<?php echo $row['photo']; ?>"
                        alt="<?php echo $row['title']; ?>"
                        class="preview-img"
                        onclick="openImage(this.src)">

                    <div class="photo-info">
                        <h4>
                            <?php echo $row['title']; ?>
                        </h4>
                        <span>
                            <i class="fa-regular fa-calendar"></i>
                            <?php echo date(
                                'd M Y',
                                strtotime($row['memory_date'])
                            ); ?>
                        </span>
                        <p>
                            <?php echo $row['description']; ?>
                        </p>
                       <div class="photo-actions">
                            <a
                                href="../uploads/<?php echo $row['photo']; ?>"
                                download
                                class="btn-action download-btn">

                                <i class="fa-solid fa-download"></i>
                            </a>
                            <a
                                href="photobox_edit.php?id=<?php echo $row['id']; ?>"
                                class="btn-action">

                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <a
                                href="photobox_delete.php?id=<?php echo $row['id']; ?>"
                                class="btn-action delete-btn"
                                onclick="return confirm('Delete this memory?')">

                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php
                }
            }else{
            ?>
                <div class="empty-state">
                    <i class="fa-regular fa-image"></i>
                    <h3>No memories yet</h3>
                    <p>
                        Start adding your first photobox memory 💕
                    </p>
                </div>
            <?php } ?>
            </div>
        </div>
    </main>
</div>
<div class="image-modal" id="imageModal">

    <span
        class="close-modal"
        onclick="closeImage()">

        &times;
    </span>

    <img
        id="modalImage"
        class="modal-image">

</div>
<script>
function openImage(src){

    document
        .getElementById('imageModal')
        .style.display = 'flex';

    document
        .getElementById('modalImage')
        .src = src;
}

function closeImage(){

    document
        .getElementById('imageModal')
        .style.display = 'none';
}

document
.getElementById('imageModal')
.addEventListener('click', function(e){

    if(e.target === this){
        closeImage();
    }
});
</script>
</body>
</html>