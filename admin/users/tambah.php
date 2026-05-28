<?php
include '../../config/admin.php';
include '../../config/database.php';

$error = '';

if(isset($_POST['simpan'])){
    $nama     = htmlspecialchars($_POST['nama']);
    $email    = htmlspecialchars($_POST['email']);
    $password = md5($_POST['password']);
    $role     = $_POST['role'];

    $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($cek) > 0){
        $error = "Email sudah digunakan!";
    } else {
        mysqli_query($conn,"INSERT INTO users (nama,email,password,role) VALUES ('$nama','$email','$password','$role')");
        header('Location:index.php?added=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover{ background:#2563eb; color:white; }
        .section-label{ color:#475569; font-size:11px; font-weight:600; padding:15px 20px 5px; text-transform:uppercase; letter-spacing:1px; }
        .main{ margin-left:260px; padding:30px; }
        .card-modern{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="brand">
        <h4 class="text-white mb-0"><i class="fa fa-city"></i> SIPERUM</h4>
        <small class="text-secondary">Admin Panel</small>
    </div>
    <div class="mt-2">
        <div class="section-label">Menu Utama</div>
        <a href="../dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <div class="section-label">Data</div>
        <a href="../laporan/index.php"><i class="fa fa-file-alt"></i> Laporan</a>
        <a href="../kategori/index.php"><i class="fa fa-list"></i> Kategori</a>
        <a href="index.php" style="background:#2563eb;color:white"><i class="fa fa-users"></i> Users</a>
        <div class="section-label">Akun</div>
        <a href="../../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>
<div class="main">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fa fa-arrow-left"></i> Kembali</a>
        <h4 class="fw-bold mb-0">Tambah User</h4>
    </div>
    <div class="card card-modern p-4" style="max-width:500px">
        <?php if($error){ ?><div class="alert alert-danger"><?= $error ?></div><?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="masyarakat">Masyarakat</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary w-100">
                <i class="fa fa-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
</body>
</html>
