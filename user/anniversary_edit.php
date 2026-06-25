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

if(empty($user['couple_id'])){
    header("Location: affinities.php");
    exit;
}

$couple_id = $user['couple_id'];

$couple = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT *
        FROM couples
        WHERE id='$couple_id'"
    )
);

if(isset($_POST['save'])){

    $anniversary =
        mysqli_real_escape_string(
            $conn,
            $_POST['anniversary_date']
        );

    mysqli_query(
        $conn,
        "UPDATE couples
        SET anniversary_date='$anniversary'
        WHERE id='$couple_id'"
    );

    echo "
    <script>
        alert('Anniversary updated!');
        window.location='affinities.php';
    </script>
    ";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Memora</title>

<link rel="stylesheet"
href="../css/main.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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
<h2>Relationship Anniversary</h2>
<p>
Set your special date together 💕
</p>
</div>

<form
method="POST"
class="profile-form">

<div class="form-group">

<label>
Anniversary Date
</label>

<input
type="date"
name="anniversary_date"
value="<?php
echo $couple['anniversary_date'];
?>"
required>

</div>

<div class="btn-group">

<a
href="affinities.php"
class="cancel-btn">
Cancel
</a>

<button
type="submit"
name="save"
class="edit-btn">

Save Date

</button>

</div>

</form>

</div>

</main>

</div>

</body>
</html>