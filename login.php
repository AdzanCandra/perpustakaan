<?php
error_reporting(0);
session_start();
require "function.php";
if (isset($_POST["btn_login"])) {
    $login = login();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/2784/2784539.png">
    <link rel="stylesheet" href="./src/bootstrap/css/bootstrap.min2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link href="./src/bootstrap/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        .login-dark {
            min-height: 659px;
            width: 100%;
            background: whitesmoke;
            background-size: cover;
            background-repeat: no-repeat;
            background-image: url('./src/image/background.jpg');
            position: relative;
        }

        .login-dark form {
            max-width: 495px;
            width: 90%;
            background-color: white;
            padding: 40px;
            border-radius: 4px;
            transform: translate(-50%, -50%);
            position: absolute;
            top: 50%;
            left: 50%;
            color: #fff;
            box-shadow: 3px 3px 4px rgba(0, 0, 0, 0.2);
        }

        .login-dark .illustration {
            text-align: center;
            padding: 15px 0 20px;
            font-size: 100px;
            color: #2980ef;
        }

        .login-dark form .form-control {
            background: none;
            border: none;
            border-bottom: 1px solid #434a52;
            border-radius: 0;
            box-shadow: none;
            outline: none;
        }

        .login-dark form .btn-primary {
            background: #214a80;
            border: none;
            border-radius: 4px;
            padding: 11px;
            box-shadow: none;
            margin-top: 26px;
            text-shadow: none;
            outline: none;
        }

        .login-dark form .btn-primary:hover,
        .login-dark form .btn-primary:active {
            background: #214a80;
            outline: none;
        }

        .login-dark form .forgot {
            display: block;
            text-align: center;
            font-size: 12px;
            color: #6f7a85;
            opacity: 0.9;
            text-decoration: none;
        }

        .login-dark form .forgot:hover,
        .login-dark form .forgot:active {
            opacity: 1;
            text-decoration: none;
        }

        .login-dark form .btn-primary:active {
            transform: translateY(1px);
        }

        body {}
    </style>
</head>

<body>
    <div class="login-dark">
        <form action="login.php" method="post" class="form-login login-form">
            <div class="illustration"><i class="icon ion-ios-locked-outline"></i></div>
            <div class="text-dark h5 text-center w-100">Perpustakaan SD Negeri 1 Mersi</div>
            <?php if (isset($_POST["btn_login"])) if ($login == -1) { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        *Username atau Password Salah, Mohon Tulis dengan Benar!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
            <?php } ?>
            <div class="form-group"><input class="form-control username" autocomplete="off" type="text" name="username"
                    placeholder="Username" required></div>
            <div class="form-group"><input class="form-control password" autocomplete="off" type="password"
                    name="password" placeholder="Password" required>
            </div>
            <div class="form-group"><button class="btn btn-primary btn-block" type="submit" name="btn_login">Log
                    In</button></div>
        </form>

    </div>
    <script src="./src/bootstrap/js/popper.min.js" crossorigin="anonymous"></script>
    <script src="./src/bootstrap/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="./src/js/login.js"></script>
</body>

</html>