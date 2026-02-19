<?php
session_start();
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
include "koneksi.php";
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="./css/login.css">
    <title>Login</title>
</head>

<body>
    <div class="container">
        <div class="form">
            <!-- <h3 class="login text-center">LOGIN</h3> -->
            <div class="logo text-center text-danger">
                <style>
                    h3 {
                        text-shadow: 2px 2px #000000;
                    }

                    hr {
                        border: 1px solid black;
                    }
                </style>
                <h3></h3>
                <hr>
            </div>

            <div class="form-login text-center">
                <form action="" method="post">
                    <div class="input">
                        <input type="text" placeholder="Username" name="username" required>
                        <i class="bi bi-person icon"></i>
                    </div>
                    <div class="input">
                        <input type="password" class="password" placeholder="Password" name="password" required>
                        <i class="bi bi-eye-slash-fill showHidePw"></i>
                    </div>
                    <div class="input button">
                        <input type="submit" value="Login" name="login">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php



    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        // $level = $_POST['level'];
        $sql = $koneksi->query("select * from users where username='$username' ");
        $dapat = $sql->num_rows;
        $data = $sql->fetch_assoc();

        if ($dapat >= 1) {


            $password_verify = password_verify($password, $data['password']);

            if ($password_verify == true) {
                if ($data['level'] == 'Staff Sparepart') {
                    $_SESSION['Staff Sparepart'] = $data['id_user'];
                    $_SESSION['role'] = "Staff Sparepart";
                    header("location:index.php");
                } else if ($data['level'] == 'Staff Teknisi') {
                    $_SESSION['Staff Teknisi'] = $data['id_user'];
                    $_SESSION['role'] = "Staff Teknisi";
                    header("location:index2.php");
                }
            } else {
                echo '<script type ="text/JavaScript">';
                echo 'alert("Password salah!!!")';
                echo '</script>';
            }
        } else {
            echo '<script type ="text/JavaScript">';
            echo 'alert("Username dan password belum terdaftar!!!")';
            echo '</script>';
        }
    }

    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="./js/login.js"></script>
</body>

</html>