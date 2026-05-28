<?php
include '../config/masyarakat.php';
include '../config/database.php';

$id_user = $_SESSION['id'];

$total = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan WHERE user_id='$id_user'
"));

$proses = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan WHERE status='diproses' AND user_id='$id_user'
"));

$selesai = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan WHERE status='selesai' AND user_id='$id_user'
"));

$menunggu = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan WHERE status='menunggu' AND user_id='$id_user'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover, .sidebar a.active{ background:#2563eb; color:white; }
        .main{ margin-left:260px; padding:30px; }
        .card-stat{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
        .icon-box{ width:60px; height:60px; border-radius:15px; display:flex; justify-content:center; align-items:center; font-size:24px; color:white; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">
        <h4 class="text-white mb-0"><i class="fa fa-city"></i> SIPERUM</h4>
        <small class="text-secondary">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></small>
    </div>
    <div class="mt-2">
        <a href="dashboard.php" class="active"><i class="fa fa-home"></i> Dashboard</a>
        <a href="buat_laporan.php"><i class="fa fa-plus-circle"></i> Buat Laporan</a>
        <a href="laporan_saya.php"><i class="fa fa-file-alt"></i> Laporan Saya</a>
        <a href="../auth/logout.php" class="mt-3"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">
    <h4 class="fw-bold mb-1">Dashboard</h4>
    <p class="text-muted mb-4">Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</p>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-stat p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary me-3"><i class="fa fa-file"></i></div>
                    <div>
                        <div class="text-muted small">Total Laporan</div>
                        <h3 class="fw-bold mb-0"><?= $total ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-warning me-3"><i class="fa fa-clock"></i></div>
                    <div>
                        <div class="text-muted small">Menunggu</div>
                        <h3 class="fw-bold mb-0"><?= $menunggu ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-info me-3"><i class="fa fa-spinner"></i></div>
                    <div>
                        <div class="text-muted small">Diproses</div>
                        <h3 class="fw-bold mb-0"><?= $proses ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat p-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success me-3"><i class="fa fa-check-circle"></i></div>
                    <div>
                        <div class="text-muted small">Selesai</div>
                        <h3 class="fw-bold mb-0"><?= $selesai ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-stat p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Laporan Terbaru</h5>
            <a href="buat_laporan.php" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> Buat Laporan
            </a>
        </div>
        <?php
        $recent = mysqli_query($conn,"
        SELECT laporan.*, kategori.nama_kategori
        FROM laporan
        LEFT JOIN kategori ON laporan.kategori_id=kategori.id
        WHERE laporan.user_id='$id_user'
        ORDER BY laporan.id DESC LIMIT 5
        ");

        if(mysqli_num_rows($recent) > 0){
        ?>
        <table class="table table-hover">
            <thead><tr>
                <th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            <?php while($r = mysqli_fetch_array($recent)){ ?>
            <tr>
                <td><?= htmlspecialchars($r['judul']) ?></td>
                <td><?= htmlspecialchars($r['nama_kategori'] ?? '-') ?></td>
                <td>
                    <?php
                    if($r['status']=='menunggu') echo "<span class='badge bg-warning'>Menunggu</span>";
                    elseif($r['status']=='diproses') echo "<span class='badge bg-primary'>Diproses</span>";
                    else echo "<span class='badge bg-success'>Selesai</span>";
                    ?>
                </td>
                <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                <td><a href="detail_laporan.php?id=<?= $r['id'] ?>" class="btn btn-info btn-sm">Detail</a></td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
            <div class="text-center text-muted py-4">
                <i class="fa fa-inbox fa-3x mb-3"></i>
                <p>Belum ada laporan. <a href="buat_laporan.php">Buat laporan sekarang</a></p>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
