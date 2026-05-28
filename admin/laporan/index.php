<?php
include '../../config/admin.php';
include '../../config/database.php';

$query = mysqli_query($conn,"
SELECT laporan.*, users.nama as nama_user, kategori.nama_kategori
FROM laporan
LEFT JOIN users ON laporan.user_id=users.id
LEFT JOIN kategori ON laporan.kategori_id=kategori.id
ORDER BY laporan.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Laporan - SIPERUM</title>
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
        <a href="index.php" style="background:#2563eb;color:white"><i class="fa fa-file-alt"></i> Laporan</a>
        <a href="../kategori/index.php"><i class="fa fa-list"></i> Kategori</a>
        <a href="../users/index.php"><i class="fa fa-users"></i> Users</a>
        <div class="section-label">Laporan</div>
        <a href="../maps/index.php"><i class="fa fa-map"></i> Peta</a>
        <a href="../grafik/index.php"><i class="fa fa-chart-pie"></i> Grafik</a>
        <div class="section-label">Akun</div>
        <a href="../../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>
<div class="main">
    <?php if(isset($_GET['updated'])){ ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa fa-check-circle"></i> Laporan berhasil diupdate!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <h4 class="fw-bold mb-4">Data Laporan</h4>
    <div class="card card-modern">
        <div class="card-body p-0">
            <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>No</th><th>Judul</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php $no=1; if(mysqli_num_rows($query)>0){ while($d = mysqli_fetch_array($query)){ ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['judul']) ?></td>
                    <td><?= htmlspecialchars($d['nama_user'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($d['nama_kategori'] ?? '-') ?></td>
                    <td>
                        <?php
                        if($d['status']=='menunggu') echo "<span class='badge bg-warning'>Menunggu</span>";
                        elseif($d['status']=='diproses') echo "<span class='badge bg-primary'>Diproses</span>";
                        else echo "<span class='badge bg-success'>Selesai</span>";
                        ?>
                    </td>
                    <td><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus laporan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } } else { ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada laporan</td></tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
