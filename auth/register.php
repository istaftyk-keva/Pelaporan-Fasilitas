<?php
if(session_status() == PHP_SESSION_NONE) session_start();
include '../config/database.php';

$error = '';
$success = '';

// Init captcha kalau belum ada
if(!isset($_SESSION['captcha'])){
    $_SESSION['captcha'] = rand(1000,9999);
}

if(isset($_POST['register'])){

    $nama     = htmlspecialchars($_POST['nama']);
    $email    = htmlspecialchars($_POST['email']);
    $password = md5($_POST['password']);
    $captcha  = $_POST['captcha'];

    if($captcha != $_SESSION['captcha']){
        $error = "Captcha salah!";
        $_SESSION['captcha'] = rand(1000,9999);
    }else{

        $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($cek) > 0){
            $error = "Email sudah digunakan!";
        }else{

            mysqli_query($conn,"
            INSERT INTO users (nama,email,password,role)
            VALUES ('$nama','$email','$password','masyarakat')
            ");

            $success = "Registrasi berhasil! Silakan login.";
        }
    }

    // Refresh captcha setelah submit
    $_SESSION['captcha'] = rand(1000,9999);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#2563eb,#0f172a);
            font-family:Poppins,sans-serif;
        }
        .register-box{
            width:450px;
            background:white;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }
        .register-header{
            background:#2563eb;
            padding:30px;
            text-align:center;
            color:white;
        }
        .form-control,.form-group input{
            height:50px;
            border-radius:12px;
        }
        .btn-register{
            background:#2563eb;
            border:none;
            height:50px;
            border-radius:12px;
            font-size:16px;
            font-weight:bold;
        }
        .captcha-box{
            background:#f1f5f9;
            border-radius:15px;
            padding:15px;
            font-size:35px;
            font-weight:bold;
            letter-spacing:10px;
            text-align:center;
        }
        .input-group-text{border:none;background:#f1f5f9;}
    </style>
</head>
<body>

<div class="register-box">

    <div class="register-header">
        <i class="fa fa-city fa-2x mb-2"></i>
        <h2 class="fw-bold">Register SIPERUM</h2>
        <p class="mb-0">Buat akun pelaporan masyarakat</p>
    </div>

    <div class="p-4">

        <?php if($error != ''){ ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <?php if($success != ''){ ?>
            <div class="alert alert-success">
                <?= $success ?>
                <a href="login.php" class="fw-bold">Klik di sini untuk login</a>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="mb-2">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="mb-2">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="mb-2">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="mb-2">Captcha</label>
                <div class="captcha-box mb-3"><?= $_SESSION['captcha'] ?></div>
                <input type="text" name="captcha" class="form-control" placeholder="Masukkan captcha" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary btn-register w-100">
                <i class="fa fa-user-plus"></i> Register
            </button>

        </form>

        <div class="text-center mt-4">
            Sudah punya akun?
            <a href="login.php" class="fw-bold text-decoration-none">Login</a>
        </div>

    </div>

</div>

</body>
</html>
