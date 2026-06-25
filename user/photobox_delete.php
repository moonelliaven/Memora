<?php
include '../db.php';

$id = $_GET['id'];

mysqli_query(
    $conn,
    "DELETE FROM photobox WHERE id='$id'"
);

header("Location: photobox.php");
exit;
?>