<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id'])){

    $id = (int)$_GET['id'];

    // Ambil data user
    $user = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM users
            WHERE id='$user_id'"
        )
    );

    $couple_id = $user['couple_id'];

    // Cek apakah link milik couple yang sama
    $check = mysqli_query(
        $conn,
        "SELECT * FROM links
        WHERE id='$id'
        AND couple_id='$couple_id'"
    );

    if(mysqli_num_rows($check) > 0){

        mysqli_query(
            $conn,
            "DELETE FROM links
            WHERE id='$id'"
        );

        echo "
        <script>
            alert('Link deleted successfully!');
            window.location='links.php';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Link not found!');
            window.location='links.php';
        </script>
        ";

    }

}else{

    header("Location: links.php");
    exit;

}
?>