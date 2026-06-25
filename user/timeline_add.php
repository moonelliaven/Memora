<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE id='$user_id'"
    )
);

$couple_id = $user['couple_id'];

if(empty($couple_id)){
    echo "
    <script>
        alert('You need to connect with your partner first!');
        window.location='affinities.php';
    </script>
    ";
    exit;
}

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

    $photo = '';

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
        "INSERT INTO timeline(
            couple_id,
            title,
            description,
            event_date,
            photo
        ) VALUES(
            '$couple_id',
            '$title',
            '$description',
            '$event_date',
            '$photo'
        )"
    );

    echo "
    <script>
        alert('Timeline added successfully!');
        window.location='timeline.php';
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
                <h3>Timeline</h3>
                <span>Add a special memory 💕</span>
            </div>

            <div class="right">

                <button class="icon-btn">
                    <i class="fa-regular fa-bell"></i>
                </button>

                <div class="profile">

                    <div class="avatar">
                        <?php
                        echo strtoupper(
                            substr(
                                $_SESSION['username'],
                                0,
                                1
                            )
                        );
                        ?>
                    </div>

                    <div class="info">
                        <h4>
                            <?php echo $_SESSION['username']; ?>
                        </h4>
                        <span>Member</span>
                    </div>

                </div>

            </div>

        </div>

        <div class="showcase">

            <div class="showcase-header">

                <h2>Add Timeline Event</h2>

                <p>
                    Record your relationship journey 💕
                </p>

            </div>

            <form
                method="POST"
                enctype="multipart/form-data"
                class="profile-form">

                <div class="form-group">

                    <label>Event Title</label>

                    <input
                        type="text"
                        name="title"
                        placeholder="First Date"
                        required>

                </div>

                <div class="form-group">

                    <label>Event Date</label>

                    <input
                        type="date"
                        name="event_date"
                        required>

                </div>

                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Tell the story behind this event..."
                        required></textarea>

                </div>

                <div class="form-group">

                    <label>Photo (Optional)</label>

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

                        Save Timeline

                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>