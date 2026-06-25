<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$id'"
);

$user = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $name = mysqli_real_escape_string(
        $conn,
        $_POST['name']
    );

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $update = mysqli_query(
        $conn,
        "UPDATE users
        SET
        name='$name',
        username='$username',
        email='$email'
        WHERE id='$id'"
    );

    if($update){

        $_SESSION['username'] = $username;

        echo "
        <script>
            alert('Profile updated successfully!');
            window.location='users.php';
        </script>
        ";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Memora</title>

    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="dashboard">

    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>

    <main class="content">
        
        <!-- header -->
        <div class="header">
            <?php include 'header.php'; ?>
        </div>

        <div class="showcase">

            <div class="showcase-header">
                <h2>Edit Profile</h2>
                <p>Update your personal information</p>
            </div>

            <form class="profile-form" method="POST">

                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        name="name"
                        value="<?php echo $user['name']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        value="<?php echo $user['username']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="<?php echo $user['email']; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Member Since</label>
                    <input
                        type="text"
                        value="<?php echo date('d F Y', strtotime($user['created_at'])); ?>"
                        readonly>
                </div>

                <div class="btn-group">

                    <a href="users.php" class="cancel-btn">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        name="update"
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