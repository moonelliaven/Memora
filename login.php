<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        if($password == $user['password']){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: user/dashboard.php");
            exit;

        }else{
            echo "<script>alert('Password salah!');</script>";
        }

    }else{
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora Login</title>
    <link rel="icon" type="image/png" href="img/logo-2.png">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <div class="login-container">

        <h1>Welcome Back</h1>

        <p class="subtitle">
            Sign in to continue your journey with Memora
        </p>

        <form action="" method="POST">

            <!-- Username -->
            <div class="form-group">
                <label>Username</label>

                <div class="input-box">
                    <i class="fa-regular fa-user"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Enter your username"
                        required>
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>Password</label>

                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Enter your password"
                        required>

                    <i
                        class="fa-regular fa-eye toggle-password"
                        id="togglePassword">
                    </i>
                </div>
            </div>

            <!-- Forgot Password -->
            <div class="forgot">
                <a href="#">Forgot Password?</a>
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                name="login"
                class="btn-login">

                Sign In
                <i class="fa-solid fa-arrow-right"></i>

            </button>

        </form>

        <div class="divider">
            <span>or</span>
        </div>

        <button type="button" class="btn-google">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="">
            Continue with Google
        </button>

        <p class="register">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

    </div>

    <script src="js/pw.js"></script>

</body>
</html>