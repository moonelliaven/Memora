<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['change_password'])){

    $current =
    mysqli_real_escape_string(
        $conn,
        $_POST['current_password']
    );

    $new =
    mysqli_real_escape_string(
        $conn,
        $_POST['new_password']
    );

    $confirm =
    mysqli_real_escape_string(
        $conn,
        $_POST['confirm_password']
    );

    $user = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM users
            WHERE id='$user_id'"
        )
    );

    if($current != $user['password']){

        echo "<script>
        alert('Current password is incorrect!');
        </script>";

    }elseif($new != $confirm){

        echo "<script>
        alert('Confirm password does not match!');
        </script>";

    }else{

        mysqli_query(
            $conn,
            "UPDATE users
            SET password='$new'
            WHERE id='$user_id'"
        );

        echo "<script>
        alert('Password updated successfully!');
        window.location='settings.php';
        </script>";

        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Memora</title>
<link rel="icon" type="image/png" href="../img/logo-2.png">
<link rel="stylesheet"
href="../css/main.css">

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
<div class="left">
<h3>Settings</h3>
<span>Change Password</span>
</div>
</div>

<div class="showcase">

<div class="showcase-header">
<h2>Update Password</h2>
<p>Keep your account secure 🔒</p>
</div>

<form method="POST" class="profile-form">

<div class="form-group">
<label>Current Password</label>
<input
type="password"
name="current_password"
required>
</div>

<div class="form-group">
<label>New Password</label>
<input
type="password"
name="new_password"
required>
</div>

<div class="form-group">
<label>Confirm Password</label>
<input
type="password"
name="confirm_password"
required>
</div>

<div class="btn-group">

<a
href="settings.php"
class="cancel-btn">
Cancel
</a>

<button
type="submit"
name="change_password"
class="edit-btn">

Update Password

</button>

</div>

</form>

</div>

</main>

</div>

</body>
</html>