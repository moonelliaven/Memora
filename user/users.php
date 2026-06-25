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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora</title>   
    <link rel="icon" type="image/png" href="../img/logo-2.png">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<div class="dashboard">
    <!-- sidebar -->
    <ul class="sidebar">
        <?php include 'sidebar.php'; ?>
    </ul>
    <!-- content -->
    <main class="content">
        <!-- header -->
        <div class="header">
            <?php include 'header.php'; ?>
        </div>
        <!-- content -->
        <div class="showcase">
            <div class="showcase-header">
                <h2>Profile Information</h2>
                <p>Manage your account information</p>
            </div>
            <div class="profile-form">
                <label>Photo Profile</label>
                <div class="profile-overview">
                    <div class="profile-preview">
                        <?php if(!empty($user['avatar']) && file_exists("../uploads/avatar/" . $user['avatar'])): ?>
                            <img src="../uploads/avatar/<?php echo htmlspecialchars($user['avatar']); ?>"
                                alt="Avatar Profile">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <?php echo strtoupper(substr($user['username'],0,1)); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="profile-avatar-action">
                        <form action="avatar_add.php" method="POST" enctype="multipart/form-data" id="avatarForm">
                            <input
                                type="file"
                                name="avatar"
                                id="avatarInput"
                                accept="image/*"
                                style="display:none"
                                onchange="document.getElementById('avatarForm').submit();">
                            <button
                                type="button"
                                class="insert-avatar-btn"
                                onclick="document.getElementById('avatarInput').click();">
                                <i class="fa-solid fa-image"></i>
                                <?php
                                if(empty($user['avatar'])){
                                    echo "Insert Profile Img";
                                }else{
                                    echo "Change Profile Img";
                                }
                                ?>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="form-group">
                    <label>Full Name</label>
                    <input
                        type="text"
                        value="<?php echo $user['name']; ?>"
                        readonly>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input
                        type="text"
                        value="<?php echo $user['username']; ?>"
                        readonly>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        value="<?php echo $user['email']; ?>"
                        readonly>
                </div>
                <div class="form-group">
                    <label>Member Since</label>
                    <input
                        type="text"
                        value="<?php echo date('d F Y', strtotime($user['created_at'])); ?>"
                        readonly>
                </div>
                <div class="form-group">
                    <label>User ID</label>
                    <input
                        type="text"
                        value="<?php echo $user['id']; ?>"
                        readonly>
                </div>
                <button type="button" class="edit-btn" onclick="window.location='users_edit.php'">
                    Edit Profile
                </button>
            </div>
        </div>
    </main>
</div>
</body>
</html> 