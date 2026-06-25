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
        "SELECT * FROM users
        WHERE id='$user_id'"
    )
);

$couple_id = $user['couple_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM links
    WHERE couple_id='$couple_id'
    ORDER BY created_at DESC"
);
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

            <div class="photobox-top">

                <div class="showcase-header">
                    <h2>Shared Links</h2>
                    <p>
                        Save websites, playlists,
                        drives and memories.
                    </p>
                </div>

                <a
                    href="links_add.php"
                    class="add-btn">

                    <i class="fa-solid fa-plus"></i>
                    Add Link

                </a>

            </div>

            <div class="links-grid">

<?php
if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){
?>

                <div class="link-card">

                    <div class="link-icon">
                        <i class="fa-solid <?php echo $row['icon']; ?>"></i>
                    </div>

                    <div class="link-info">

                        <h4>
                            <?php echo $row['title']; ?>
                        </h4>

                        <p>
                            <?php echo $row['url']; ?>
                        </p>

                    </div>

                    <div class="link-actions">

                        <a
                            href="#"
                            class="btn-action copy-btn"
                            onclick="copyLink('<?php echo $row['url']; ?>')">

                            <i class="fa-regular fa-copy"></i>

                        </a>

                        <a
                            href="<?php echo $row['url']; ?>"
                            target="_blank"
                            class="btn-action">

                            <i class="fa-solid fa-arrow-up-right-from-square"></i>

                        </a>

                        <a
                            href="links_edit.php?id=<?php echo $row['id']; ?>"
                            class="btn-action">

                            <i class="fa-solid fa-pen"></i>

                        </a>

                        <a
                            href="links_delete.php?id=<?php echo $row['id']; ?>"
                            class="btn-action delete-btn"
                            onclick="return confirm('Delete this link?')">

                            <i class="fa-solid fa-trash"></i>

                        </a>

                    </div>

                </div>

<?php
}
}else{
?>

                <div class="empty-state">

                    <i class="fa-solid fa-link"></i>

                    <h3>No links yet</h3>

                    <p>
                        Add your first shared link 💕
                    </p>

                </div>

<?php } ?>

            </div>

        </div>

    </main>

</div>

</body>
</html>