<?php
if(session_status()==PHP_SESSION_NONE) session_start();
include '../config/database.php';

/*
|--------------------------------------------------------------------------
| CAPTCHA RANDOM
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['captcha'])) {

    $_SESSION['captcha'] = rand(1000,9999);

}

/*
|--------------------------------------------------------------------------
| LOGIN PROCESS
|--------------------------------------------------------------------------
*/

$error = "";

if(isset($_POST['login'])){

    $email    = htmlspecialchars($_POST['email']);
    $password = md5($_POST['password']);
    $captcha  = $_POST['captcha'];

    /*
    |--------------------------------------------------------------------------
    | VALIDASI CAPTCHA
    |--------------------------------------------------------------------------
    */

    if($captcha != $_SESSION['captcha']){

        $error = "Captcha salah!";

        $_SESSION['captcha'] = rand(1000,9999);

    }else{

        $query = mysqli_query($conn,"
        SELECT * FROM users
        WHERE email='$email'
        AND password='$password'
        ");

        $cek = mysqli_num_rows($query);

        if($cek > 0){

            $data = mysqli_fetch_array($query);

            $_SESSION['login'] = true;
            $_SESSION['id']    = $data['id'];
            $_SESSION['nama']  = $data['nama'];
            $_SESSION['role']  = $data['role'];

            if($data['role'] == 'admin'){

                header('Location:../admin/dashboard.php');

            }else{

                header('Location:../masyarakat/dashboard.php');

            }

        }else{

            $error = "Email atau password salah!";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Login SIPERUM</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <!-- Font Awesome -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    rel="stylesheet">

    <style>

        body{

            min-height:100vh;

            background:
            linear-gradient(
                135deg,
                rgba(37,99,235,0.9),
                rgba(15,23,42,0.95)
            ),
            url('https://images.unsplash.com/photo-1519389950473-47ba0277781c');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;

            font-family:Poppins,sans-serif;
        }

        .login-card{

            width:100%;
            max-width:450px;

            background:rgba(255,255,255,0.1);

            backdrop-filter:blur(20px);

            border-radius:25px;

            padding:40px;

            box-shadow:0 8px 32px rgba(0,0,0,0.3);

            color:white;
        }

        .logo{

            width:90px;
            height:90px;

            background:white;

            border-radius:50%;

            display:flex;
            justify-content:center;
            align-items:center;

            margin:auto;

            color:#2563eb;

            font-size:35px;
        }

        .form-control{

            height:50px;

            border:none;

            border-radius:12px;
        }

        .btn-login{

            height:50px;

            border:none;

            border-radius:12px;

            background:#2563eb;

            font-weight:bold;

            transition:0.3s;
        }

        .btn-login:hover{

            background:#1d4ed8;
            transform:translateY(-2px);

        }

        .captcha-box{

            background:white;

            color:#0f172a;

            border-radius:12px;

            padding:12px;

            font-size:25px;

            font-weight:bold;

            letter-spacing:5px;

            text-align:center;
        }

        a{
            color:white;
            text-decoration:none;
        }

        .input-group-text{
            border:none;
            background:white;
        }

    </style>

</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">

        <div class="logo mb-3">
            <i class="fa fa-city"></i>
        </div>

        <h2 class="fw-bold">
            SIPERUM
        </h2>

        <p>
            Sistem Pelaporan Fasilitas Umum Rusak
        </p>

    </div>

    <?php if($error != ""){ ?>

        <div class="alert alert-danger">
            <?= $error ?>
        </div>

    <?php } ?>

    <form method="POST">

        <!-- EMAIL -->

        <div class="mb-3">

            <label class="mb-2">
                Email
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa fa-envelope"></i>
                </span>

                <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                required>

            </div>

        </div>

        <!-- PASSWORD -->

        <div class="mb-3">

            <label class="mb-2">
                Password
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    <i class="fa fa-lock"></i>
                </span>

                <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>

            </div>

        </div>

        <!-- CAPTCHA -->

        <div class="mb-3">

            <label class="mb-2">
                Captcha
            </label>

            <div class="captcha-box mb-3">

                <?= $_SESSION['captcha'] ?>

            </div>

            <input
            type="text"
            name="captcha"
            class="form-control"
            placeholder="Masukkan captcha"
            required>

        </div>

        <!-- BUTTON -->

        <button
        type="submit"
        name="login"
        class="btn btn-primary btn-login w-100">

            <i class="fa fa-right-to-bracket"></i>
            Login

        </button>

    </form>

    <div class="text-center mt-4">

        Belum punya akun?

        <a href="register.php" class="fw-bold">
            Register
        </a>

    </div>

</div>

</body>
</html>