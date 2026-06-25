<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$id = $_SESSION['user_id'];

if(isset($_FILES['avatar'])){

    $allowed = ['jpg','jpeg','png','gif','webp'];

    $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));

    if(in_array($ext,$allowed)){

        //hapus avatar lama jika ada
        $q = mysqli_query($conn,"SELECT avatar FROM users WHERE id='$id'");
        $u = mysqli_fetch_assoc($q);

        if(!empty($u['avatar'])){
            $old = "../uploads/avatar/".$u['avatar'];
            if(file_exists($old)){
                unlink($old);
            }
        }

        $newName = "avatar_".$id."_".time().".".$ext;

        move_uploaded_file(
            $_FILES['avatar']['tmp_name'],
            "../uploads/avatar/".$newName
        );

        mysqli_query(
            $conn,
            "UPDATE users SET avatar='$newName' WHERE id='$id'"
        );
    }
}

header("Location: users.php");
exit;