<?php
include '../../config/admin.php';
include '../../config/database.php';

$menunggu = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan WHERE status='menunggu'"));
$diproses = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan WHERE status='diproses'"));
$selesai  = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM laporan WHERE status='selesai'"));

// Laporan per kategori
$per_kategori = mysqli_query($conn,"
SELECT kategori.nama_kategori, COUNT(laporan.id) as jumlah
FROM laporan
LEFT JOIN kategori ON laporan.kategori_id=kategori.id
GROUP BY laporan.kategori_id
");
$label_kat = []; $data_kat = [];
while($k = mysqli_fetch_array($per_kategori)){
    $label_kat[] = $k['nama_kategori'] ?? 'Tidak Ada';
    $data_kat[]  = (int)$k['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Grafik - SIPERUM</title>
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
        <a href="../users/index.php"><i class="fa fa-users"></i> Users</a>
        <div class="section-label">Laporan</div>
        <a href="../maps/index.php"><i class="fa fa-map"></i> Peta</a>
        <a href="index.php" style="background:#2563eb;color:white"><i class="fa fa-chart-pie"></i> Grafik</a>
        <div class="section-label">Akun</div>
        <a href="../../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>
<div class="main">
    <h4 class="fw-bold mb-4">Grafik Laporan</h4>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-modern p-4">
                <h6 class="fw-bold mb-3">Status Laporan</h6>
                <canvas id="chartStatus" style="max-height:300px"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-modern p-4">
                <h6 class="fw-bold mb-3">Laporan per Kategori</h6>
                <canvas id="chartKategori" style="max-height:300px"></canvas>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Menunggu','Diproses','Selesai'],
        datasets: [{
            data: [<?= $menunggu ?>,<?= $diproses ?>,<?= $selesai ?>],
            backgroundColor: ['#f59e0b','#3b82f6','#22c55e']
        }]
    },
    options:{ plugins:{ legend:{ position:'bottom' } } }
});
new Chart(document.getElementById('chartKategori'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($label_kat) ?>,
        datasets: [{
            label: 'Jumlah Laporan',
            data: <?= json_encode($data_kat) ?>,
            backgroundColor: '#3b82f6'
        }]
    },
    options:{ plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true } } }
});
</script>
</body>
</html>
