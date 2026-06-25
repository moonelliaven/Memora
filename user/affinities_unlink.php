<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Ambil data user */
$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE id='$user_id'"
    )
);

if(empty($user['couple_id'])){

    echo "
    <script>
        alert('You are not connected to anyone.');
        window.location='affinities.php';
    </script>
    ";
    exit;
}

$couple_id = $user['couple_id'];

/* Lepaskan semua user dari affinity */
mysqli_query(
    $conn,
    "UPDATE users
    SET couple_id=NULL
    WHERE couple_id='$couple_id'"
);

/* Hapus data couple */
mysqli_query(
    $conn,
    "DELETE FROM couples
    WHERE id='$couple_id'"
);

echo "
<script>
    alert('Affinity disconnected successfully.');
    window.location='affinities.php';
</script>
";
exit;
?>