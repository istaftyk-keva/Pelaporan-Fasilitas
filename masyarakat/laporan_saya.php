<?php
include '../config/masyarakat.php';
include '../config/database.php';

$id_user = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT laporan.*, kategori.nama_kategori
FROM laporan
LEFT JOIN kategori ON laporan.kategori_id=kategori.id
WHERE laporan.user_id='$id_user'
ORDER BY laporan.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover, .sidebar a.active{ background:#2563eb; color:white; }
        .main{ margin-left:260px; padding:30px; }
        .card-modern{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
        .foto-thumb{ width:70px; height:70px; object-fit:cover; border-radius:10px; background:#e2e8f0; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">
        <h4 class="text-white mb-0"><i class="fa fa-city"></i> SIPERUM</h4>
        <small class="text-secondary">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></small>
    </div>
    <div class="mt-2">
        <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="buat_laporan.php"><i class="fa fa-plus-circle"></i> Buat Laporan</a>
        <a href="laporan_saya.php" class="active"><i class="fa fa-file-alt"></i> Laporan Saya</a>
        <a href="../auth/logout.php" class="mt-3"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">

    <?php if(isset($_GET['success'])){ ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa fa-check-circle"></i> Laporan berhasil dikirim!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Laporan Saya</h4>
        <a href="buat_laporan.php" class="btn btn-primary">
            <i class="fa fa-plus"></i> Buat Laporan Baru
        </a>
    </div>

    <div class="card card-modern">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    if(mysqli_num_rows($query) > 0){
                        while($data = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if(!empty($data['foto']) && file_exists('../uploads/laporan/'.$data['foto'])){ ?>
                                <img src="../uploads/laporan/<?= $data['foto'] ?>" class="foto-thumb">
                            <?php } else { ?>
                                <div class="foto-thumb d-flex align-items-center justify-content-center">
                                    <i class="fa fa-image text-muted"></i>
                                </div>
                            <?php } ?>
                        </td>
                        <td><?= htmlspecialchars($data['judul']) ?></td>
                        <td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td>
                        <td>
                            <?php
                            if($data['status']=='menunggu') echo "<span class='badge bg-warning'>Menunggu</span>";
                            elseif($data['status']=='diproses') echo "<span class='badge bg-primary'>Diproses</span>";
                            else echo "<span class='badge bg-success'>Selesai</span>";
                            ?>
                        </td>
                        <td><?= date('d M Y', strtotime($data['created_at'])) ?></td>
                        <td>
                            <a href="detail_laporan.php?id=<?= $data['id'] ?>" class="btn btn-info btn-sm">
                                <i class="fa fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php } } else { ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted">
                        <i class="fa fa-inbox fa-3x mb-3 d-block"></i>
                        Belum ada laporan. <a href="buat_laporan.php">Buat laporan sekarang</a>
                    </td></tr>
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
