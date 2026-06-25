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
    "SELECT * FROM timeline
    WHERE couple_id='$couple_id'
    ORDER BY event_date DESC"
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

<div class="header">
    <?php include 'header.php'?>
</div>

<div class="showcase">

<div class="gallery-top">

<div class="gallery-title">
<h2>Relationship Timeline</h2>
<p>Every chapter of your story together</p>
</div>

<a href="timeline_add.php"
class="add-btn">

<i class="fa-solid fa-plus"></i>
Add Event

</a>

</div>

<div class="timeline-wrapper">

<?php
if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){
?>

<div class="timeline-item">

<div class="timeline-dot"></div>

<div class="timeline-content">

<?php
if(!empty($row['photo'])){
?>

<img
src="../uploads/<?php echo $row['photo']; ?>"
class="timeline-img">

<?php } ?>

<h3>
<?php echo $row['title']; ?>
</h3>

<span>
<i class="fa-regular fa-calendar"></i>

<?php
echo date(
'd F Y',
strtotime(
$row['event_date']
)
);
?>
</span>

<p>
<?php echo $row['description']; ?>
</p>

<div class="timeline-actions">

    <a
        href="timeline_edit.php?id=<?php echo $row['id']; ?>"
        class="btn-action">

        <i class="fa-solid fa-pen"></i>

    </a>

    <a
        href="timeline_delete.php?id=<?php echo $row['id']; ?>"
        class="btn-action delete-btn"
        onclick="return confirm('Delete this timeline event?')">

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

<i class="fa-solid fa-heart"></i>

<h3>
No memories yet
</h3>

<p>
Start writing your love story 💕
</p>

</div>

<?php } ?>

</div>

</div>

</main>

</div>

</body>
</html>