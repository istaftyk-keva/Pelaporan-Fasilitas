<?php
include '../config/admin.php';
include '../config/database.php';

$total_laporan  = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan"));
$total_menunggu = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan WHERE status='menunggu'"));
$total_diproses = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan WHERE status='diproses'"));
$total_selesai  = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan WHERE status='selesai'"));
$total_users    = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='masyarakat'"));
$total_kategori = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM kategori"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; overflow-y:auto; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover, .sidebar a.active{ background:#2563eb; color:white; }
        .sidebar .section-label{ color:#475569; font-size:11px; font-weight:600; padding:15px 20px 5px; text-transform:uppercase; letter-spacing:1px; }
        .main{ margin-left:260px; padding:30px; }
        .card-stat{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); transition:0.2s; }
        .card-stat:hover{ transform:translateY(-3px); }
        .icon-box{ width:60px; height:60px; border-radius:15px; display:flex; justify-content:center; align-items:center; font-size:24px; color:white; }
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
        <a href="dashboard.php" class="active"><i class="fa fa-home"></i> Dashboard</a>

        <div class="section-label">Data</div>
        <a href="laporan/index.php"><i class="fa fa-file-alt"></i> Laporan</a>
        <a href="kategori/index.php"><i class="fa fa-list"></i> Kategori</a>
        <a href="users/index.php"><i class="fa fa-users"></i> Users</a>

        <div class="section-label">Laporan</div>
        <a href="maps/index.php"><i class="fa fa-map"></i> Peta</a>
        <a href="grafik/index.php"><i class="fa fa-chart-pie"></i> Grafik</a>

        <div class="section-label">Akun</div>
        <a href="../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">
    <h4 class="fw-bold mb-1">Dashboard Admin</h4>
    <p class="text-muted mb-4">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>

    <div class="row g-4 mb-4">
        <div class="col-md-2 col-sm-6">
            <div class="card card-stat p-4">
                <div class="icon-box bg-primary mb-3"><i class="fa fa-file"></i></div>
                <div class="text-muted small">Total Laporan</div>
                <h3 class="fw-bold"><?= $total_laporan ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card card-stat p-4">
                <div class="icon-box bg-warning mb-3"><i class="fa fa-clock"></i></div>
                <div class="text-muted small">Menunggu</div>
                <h3 class="fw-bold"><?= $total_menunggu ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card card-stat p-4">
                <div class="icon-box bg-info mb-3"><i class="fa fa-spinner"></i></div>
                <div class="text-muted small">Diproses</div>
                <h3 class="fw-bold"><?= $total_diproses ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card card-stat p-4">
                <div class="icon-box bg-success mb-3"><i class="fa fa-check-circle"></i></div>
                <div class="text-muted small">Selesai</div>
                <h3 class="fw-bold"><?= $total_selesai ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card card-stat p-4">
                <div class="icon-box bg-purple mb-3" style="background:#7c3aed"><i class="fa fa-users"></i></div>
                <div class="text-muted small">Users</div>
                <h3 class="fw-bold"><?= $total_users ?></h3>
            </div>
        </div>
        <div class="col-md-2 col-sm-6">
            <div class="card card-stat p-4">
                <div class="icon-box mb-3" style="background:#0891b2"><i class="fa fa-list"></i></div>
                <div class="text-muted small">Kategori</div>
                <h3 class="fw-bold"><?= $total_kategori ?></h3>
            </div>
        </div>
    </div>

    <div class="card card-stat p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Laporan Terbaru</h5>
            <a href="laporan/index.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <?php
        $recent = mysqli_query($conn,"
        SELECT laporan.*, users.nama as nama_user, kategori.nama_kategori
        FROM laporan
        LEFT JOIN users ON laporan.user_id=users.id
        LEFT JOIN kategori ON laporan.kategori_id=kategori.id
        ORDER BY laporan.id DESC LIMIT 10
        ");
        ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php if(mysqli_num_rows($recent) > 0){
                while($r = mysqli_fetch_array($recent)){ ?>
            <tr>
                <td><?= htmlspecialchars($r['judul']) ?></td>
                <td><?= htmlspecialchars($r['nama_user'] ?? '-') ?></td>
                <td><?= htmlspecialchars($r['nama_kategori'] ?? '-') ?></td>
                <td>
                    <?php
                    if($r['status']=='menunggu') echo "<span class='badge bg-warning'>Menunggu</span>";
                    elseif($r['status']=='diproses') echo "<span class='badge bg-primary'>Diproses</span>";
                    else echo "<span class='badge bg-success'>Selesai</span>";
                    ?>
                </td>
                <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                <td>
                    <a href="laporan/edit.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Edit Status</a>
                </td>
            </tr>
            <?php } } else { ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan</td></tr>
            <?php } ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

</body>
</html>
