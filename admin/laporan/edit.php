<?php
include '../../config/admin.php';
include '../../config/database.php';

if(!isset($_GET['id'])){
    header('Location:index.php');
    exit;
}

$id   = (int)$_GET['id'];
$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT laporan.*, users.nama as nama_user, kategori.nama_kategori
FROM laporan
LEFT JOIN users ON laporan.user_id=users.id
LEFT JOIN kategori ON laporan.kategori_id=kategori.id
WHERE laporan.id='$id'
"));

if(!$data){
    header('Location:index.php');
    exit;
}

$success = '';

if(isset($_POST['update'])){

    $judul     = htmlspecialchars($_POST['judul']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $status    = $_POST['status'];

    mysqli_query($conn,"
    UPDATE laporan SET
    judul='$judul',
    deskripsi='$deskripsi',
    status='$status'
    WHERE id='$id'
    ");

    header('Location:index.php?updated=1');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Laporan - SIPERUM</title>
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
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fa fa-arrow-left"></i> Kembali</a>
        <h4 class="fw-bold mb-0">Edit Laporan</h4>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card card-modern p-4">
                <h6 class="fw-bold mb-3">Info Laporan</h6>
                <table class="table table-borderless table-sm mb-3">
                    <tr><th width="130">Pelapor</th><td><?= htmlspecialchars($data['nama_user'] ?? '-') ?></td></tr>
                    <tr><th>Kategori</th><td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td></tr>
                    <tr><th>Tanggal</th><td><?= date('d F Y, H:i', strtotime($data['created_at'])) ?> WIB</td></tr>
                </table>
                <hr>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul</label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Update Status</label>
                        <select name="status" class="form-select">
                            <option value="menunggu"  <?= $data['status']=='menunggu'  ? 'selected':'' ?>>Menunggu</option>
                            <option value="diproses"  <?= $data['status']=='diproses'  ? 'selected':'' ?>>Diproses</option>
                            <option value="selesai"   <?= $data['status']=='selesai'   ? 'selected':'' ?>>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="fa fa-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-modern p-4">
                <h6 class="fw-bold mb-3"><i class="fa fa-camera"></i> Foto Bukti</h6>
                <?php if(!empty($data['foto']) && file_exists('../../uploads/laporan/'.$data['foto'])){ ?>
                    <img src="../../uploads/laporan/<?= $data['foto'] ?>" class="img-fluid rounded-3">
                <?php } else { ?>
                    <div class="text-center text-muted py-4 bg-light rounded-3">
                        <i class="fa fa-image fa-2x"></i><p class="mt-2">Tidak ada foto</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
