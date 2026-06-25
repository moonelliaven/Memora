<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE id='$user_id'"
    )
);

$couple_id = $user['couple_id'];

$check = mysqli_query(
    $conn,
    "SELECT * FROM timeline
    WHERE id='$id'
    AND couple_id='$couple_id'"
);

if(mysqli_num_rows($check) > 0){

    $data = mysqli_fetch_assoc($check);

    if(!empty($data['photo'])){

        $file =
        "../uploads/".$data['photo'];

        if(file_exists($file)){
            unlink($file);
        }
    }

    mysqli_query(
        $conn,
        "DELETE FROM timeline
        WHERE id='$id'"
    );
}

header("Location: timeline.php");
exit;
?>