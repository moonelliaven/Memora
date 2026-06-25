<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id'])){
    header("Location: photobox.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM photobox
        WHERE id='$id'
        AND user_id='$user_id'"
    )
);

if(!$data){
    header("Location: photobox.php");
    exit;
}

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $memory_date = $_POST['memory_date'];

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $photo = $_FILES['photo']['name'];

    if(!empty($photo)){

        $tmp = $_FILES['photo']['tmp_name'];

        $new_name = time().'_'.$photo;

        move_uploaded_file(
            $tmp,
            "../uploads/".$new_name
        );

        if(
            !empty($data['photo']) &&
            file_exists("../uploads/".$data['photo'])
        ){
            unlink("../uploads/".$data['photo']);
        }

        mysqli_query(
            $conn,
            "UPDATE photobox
            SET
            title='$title',
            description='$description',
            memory_date='$memory_date',
            photo='$new_name'
            WHERE id='$id'"
        );

    }else{

        mysqli_query(
            $conn,
            "UPDATE photobox
            SET
            title='$title',
            description='$description',
            memory_date='$memory_date'
            WHERE id='$id'"
        );

    }

    echo "
    <script>
    alert('Memory updated!');
    window.location='photobox.php';
    </script>
    ";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="../img/logo-2.png">
<title>Memora</title>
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
<?php include 'header.php'; ?>
</div>

<div class="showcase">

<div class="showcase-header">
<h2>Edit Memory</h2>
<p>Update your beautiful moments 💕</p>
</div>

<form
method="POST"
enctype="multipart/form-data"
class="profile-form">

<div class="form-group">

<label>Memory Title</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($data['title']); ?>"
required>

</div>

<div class="form-group">

<label>Memory Date</label>

<input
type="date"
name="memory_date"
value="<?php echo $data['memory_date']; ?>"
required>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
rows="5"
required><?php echo htmlspecialchars($data['description']); ?></textarea>

</div>

<div class="form-group">

<label>Current Photo</label>

<img
src="../uploads/<?php echo $data['photo']; ?>"
style="
width:220px;
border-radius:15px;
margin-bottom:15px;
display:block;
">

</div>

<div class="form-group">

<label>Change Photo (optional)</label>

<input
type="file"
name="photo"
accept="image/*">

</div>

<div class="btn-group">

<a
href="photobox.php"
class="cancel-btn">
Cancel
</a>

<button
type="submit"
name="submit"
class="edit-btn">

Save Changes

</button>

</div>

</form>

</div>

</main>

</div>

</body>
</html>