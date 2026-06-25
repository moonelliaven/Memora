<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($query);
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
                <h3>Settings</h3>
                <span>
                    Customize your Memora experience 💕
                </span>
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
                            <?php
                            echo $_SESSION['username'];
                            ?>
                        </h4>
                        <span>Member</span>
                    </div>

                </div>

            </div>

        </div>

        <div class="showcase">

            <div class="showcase-header">

                <h2>
                    Account Settings
                </h2>

                <p>
                    Manage your preferences and account.
                </p>

            </div>

            <div class="settings-grid">

                <a
                    href="users_edit.php"
                    class="setting-card">

                    <div class="setting-icon">
                        <i class="fa-regular fa-user"></i>
                    </div>

                    <div>
                        <h4>Edit Profile</h4>
                        <p>
                            Update your account information.
                        </p>
                    </div>

                </a>

                <a
                    href="change_password.php"
                    class="setting-card">

                    <div class="setting-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div>
                        <h4>Change Password</h4>
                        <p>
                            Keep your account secure.
                        </p>
                    </div>

                </a>

                <a
                    href="afinities.php"
                    class="setting-card">

                    <div class="setting-icon">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <div>
                        <h4>Manage Affinity</h4>
                        <p>
                            Connect or manage your lover.
                        </p>
                    </div>

                </a>

                <button
                    id="themeToggle"
                    class="setting-card">

                    <div class="setting-icon">
                        <i class="fa-solid fa-moon"></i>
                    </div>

                    <div>
                        <h4>Dark Mode</h4>
                        <p>
                            Switch appearance mode.
                        </p>
                    </div>

                </button>

                <a
                    href="delete_account.php"
                    class="setting-card danger-card">

                    <div class="setting-icon danger-icon">
                        <i class="fa-solid fa-trash"></i>
                    </div>

                    <div>
                        <h4>Delete Account</h4>
                        <p>
                            Permanently remove your account.
                        </p>
                    </div>

                </a>

                <a
                    href="logout.php"
                    class="setting-card">

                    <div class="setting-icon">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>

                    <div>
                        <h4>Logout</h4>
                        <p>
                            Sign out from Memora.
                        </p>
                    </div>

                </a>

            </div>

        </div>

    </main>

</div>

<script>
const btn =
document.getElementById(
    "themeToggle"
);

btn.onclick = function(){

    document.body.classList.toggle(
        "dark-mode"
    );

    localStorage.setItem(
        "theme",
        document.body.classList.contains(
            "dark-mode"
        )
    );

};

if(
    localStorage.getItem(
        "theme"
    ) === "true"
){
    document.body.classList.add(
        "dark-mode"
    );
}
</script>

</body>
</html>