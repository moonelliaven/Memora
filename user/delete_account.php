<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

mysqli_query(
    $conn,
    "DELETE FROM photobox
    WHERE user_id='$user_id'"
);

mysqli_query(
    $conn,
    "DELETE FROM users
    WHERE id='$user_id'"
);

session_destroy();

echo "
<script>
alert('Account deleted successfully');
window.location='../login.php';
</script>
";