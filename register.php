<?php
session_start();
include 'db.php';

if(isset($_POST['register'])){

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

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

    $confirm_password = mysqli_real_escape_string(
        $conn,
        $_POST['confirm_password']
    );

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'
        OR email='$email'"
    );

    if(mysqli_num_rows($check) > 0){

        echo "<script>
            alert('Username atau Email sudah digunakan!');
        </script>";

    }elseif($password != $confirm_password){

        echo "<script>
            alert('Konfirmasi password tidak cocok!');
        </script>";

    }else{

        mysqli_query(
            $conn,
            "INSERT INTO users
            (name, username, email, password)
            VALUES
            (
                '$name',
                '$username',
                '$email',
                '$password'
            )"
        );

        echo "<script>
            alert('Registrasi berhasil!');
            window.location='login.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memora Register</title>
    <link rel="icon" type="image/png" href="img/logo-2.png">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="login-container">

    <h1>Create Account</h1>

    <p class="subtitle">
        Start saving your beautiful memories with Memora
    </p>

    <form action="" method="POST">

        <!-- Full Name -->
        <div class="form-group">

            <label>Full Name</label>

            <div class="input-box">

                <i class="fa-regular fa-id-card"></i>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your full name"
                    required>

            </div>

        </div>

        <!-- Username -->
        <div class="form-group">

            <label>Username</label>

            <div class="input-box">

                <i class="fa-regular fa-user"></i>

                <input
                    type="text"
                    name="username"
                    placeholder="Choose a username"
                    required>

            </div>

        </div>

        <!-- Email -->
        <div class="form-group">

            <label>Email</label>

            <div class="input-box">

                <i class="fa-regular fa-envelope"></i>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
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
                    placeholder="Create a password"
                    required>

            </div>

        </div>

        <!-- Confirm Password -->
        <div class="form-group">

            <label>Confirm Password</label>

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required>

            </div>

        </div>

        <button
            type="submit"
            name="register"
            class="btn-login">

            Create Account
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
        Already have an account?
        <a href="login.php">Sign In</a>
    </p>

</div>

</body>
</html>