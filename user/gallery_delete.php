<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $query = mysqli_query(
        $conn,
        "SELECT *
        FROM gallery
        WHERE id='$id'
        AND user_id='$user_id'"
    );

    if(mysqli_num_rows($query)>0){

        $data = mysqli_fetch_assoc($query);

        $path = "../uploads/gallery/".$data['image'];

        if(file_exists($path)){
            unlink($path);
        }

        mysqli_query(
            $conn,
            "DELETE FROM gallery
            WHERE id='$id'
            AND user_id='$user_id'"
        );

    }

}

header("Location: gallery.php");
exit;
?>