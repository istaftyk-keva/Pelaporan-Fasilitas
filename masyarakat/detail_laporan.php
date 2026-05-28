<?php
include '../config/masyarakat.php';
include '../config/database.php';

if(!isset($_GET['id'])){
    header('Location:laporan_saya.php');
    exit;
}

$id = (int)$_GET['id'];
$id_user = $_SESSION['id'];

$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT laporan.*, kategori.nama_kategori
FROM laporan
LEFT JOIN kategori ON laporan.kategori_id=kategori.id
WHERE laporan.id='$id' AND laporan.user_id='$id_user'
"));

if(!$data){
    header('Location:laporan_saya.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover{ background:#2563eb; color:white; }
        .main{ margin-left:260px; padding:30px; }
        .card-modern{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
        #map{ height:350px; border-radius:15px; }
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
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="laporan_saya.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <h4 class="fw-bold mb-0">Detail Laporan</h4>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card card-modern p-4 mb-4">
                <h5 class="fw-bold"><?= htmlspecialchars($data['judul']) ?></h5>
                <hr>
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="140">Kategori</th>
                        <td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php
                            if($data['status']=='menunggu') echo "<span class='badge bg-warning fs-6'>Menunggu</span>";
                            elseif($data['status']=='diproses') echo "<span class='badge bg-primary fs-6'>Diproses</span>";
                            else echo "<span class='badge bg-success fs-6'>Selesai</span>";
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td><?= date('d F Y, H:i', strtotime($data['created_at'])) ?> WIB</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td><?= nl2br(htmlspecialchars($data['deskripsi'])) ?></td>
                    </tr>
                </table>
            </div>

            <?php if(!empty($data['latitude']) && !empty($data['longitude'])){ ?>
            <div class="card card-modern p-4">
                <h6 class="fw-bold mb-3"><i class="fa fa-location-dot"></i> Lokasi Kerusakan</h6>
                <div id="map"></div>
            </div>
            <?php } ?>
        </div>

        <div class="col-md-4">
            <div class="card card-modern p-4">
                <h6 class="fw-bold mb-3"><i class="fa fa-camera"></i> Foto Bukti</h6>
                <?php if(!empty($data['foto']) && file_exists('../uploads/laporan/'.$data['foto'])){ ?>
                    <img src="../uploads/laporan/<?= $data['foto'] ?>" class="img-fluid rounded-3">
                <?php } else { ?>
                    <div class="text-center text-muted py-5 bg-light rounded-3">
                        <i class="fa fa-image fa-3x mb-2"></i>
                        <p class="mb-0">Tidak ada foto</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php if(!empty($data['latitude']) && !empty($data['longitude'])){ ?>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var lat = <?= floatval($data['latitude']) ?>;
var lng = <?= floatval($data['longitude']) ?>;
var map = L.map('map').setView([lat, lng], 16);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'OpenStreetMap'}).addTo(map);
L.marker([lat, lng]).addTo(map)
    .bindPopup('<b><?= addslashes(htmlspecialchars($data['judul'])) ?></b><br>Status: <?= $data['status'] ?>')
    .openPopup();
</script>
<?php } ?>

</body>
</html>
