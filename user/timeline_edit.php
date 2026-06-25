<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM timeline
    WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $event_date = $_POST['event_date'];

    $photo = $data['photo'];

    if(!empty($_FILES['photo']['name'])){

        $photo =
        time().'_'.$_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            '../uploads/'.$photo
        );
    }

    mysqli_query(
        $conn,
        "UPDATE timeline SET
        title='$title',
        description='$description',
        event_date='$event_date',
        photo='$photo'
        WHERE id='$id'"
    );

    echo "
    <script>
    alert('Timeline updated!');
    window.location='timeline.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Memora</title>
<link rel="icon" type="image/png" href="../img/logo-2.png">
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

<div class="left">
<h3>Edit Timeline</h3>
<span>Update your memory 💕</span>
</div>

</div>

<div class="showcase">

<div class="showcase-header">
<h2>Edit Event</h2>
<p>Modify your timeline memory</p>
</div>

<form
method="POST"
enctype="multipart/form-data"
class="profile-form">

<div class="form-group">

<label>Title</label>

<input
type="text"
name="title"
value="<?php echo $data['title']; ?>"
required>

</div>

<div class="form-group">

<label>Event Date</label>

<input
type="date"
name="event_date"
value="<?php echo $data['event_date']; ?>"
required>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
rows="5"
required><?php echo $data['description']; ?></textarea>

</div>

<div class="form-group">

<label>Replace Photo</label>

<input
type="file"
name="photo"
accept="image/*">

</div>

<div class="btn-group">

<a
href="timeline.php"
class="cancel-btn">

Cancel

</a>

<button
type="submit"
name="submit"
class="edit-btn">

Update Event

</button>

</div>

</form>

</div>

</main>

</div>

</body>
</html>