<?php
include '../../config/admin.php';
include '../../config/database.php';

$query = mysqli_query($conn,"SELECT laporan.*, kategori.nama_kategori FROM laporan LEFT JOIN kategori ON laporan.kategori_id=kategori.id");
$rows = [];
while($d = mysqli_fetch_assoc($query)){
    $rows[] = $d;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Laporan - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover{ background:#2563eb; color:white; }
        .section-label{ color:#475569; font-size:11px; font-weight:600; padding:15px 20px 5px; text-transform:uppercase; letter-spacing:1px; }
        .main{ margin-left:260px; padding:30px; }
        .card-modern{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
        #map{ height:550px; border-radius:15px; }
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
        <a href="index.php" style="background:#2563eb;color:white"><i class="fa fa-map"></i> Peta</a>
        <a href="../grafik/index.php"><i class="fa fa-chart-pie"></i> Grafik</a>
        <div class="section-label">Akun</div>
        <a href="../../auth/logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>
<div class="main">
    <h4 class="fw-bold mb-4">Peta Laporan Kerusakan</h4>
    <div class="card card-modern p-4">
        <div id="map"></div>
    </div>
</div>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([-6.7320,108.5523],13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'OpenStreetMap'}).addTo(map);

var markerData = <?= json_encode($rows) ?>;

markerData.forEach(function(d){
    if(!d.latitude || !d.longitude) return;
    var color = d.status === 'selesai' ? '#22c55e' : (d.status === 'diproses' ? '#3b82f6' : '#f59e0b');
    var icon = L.divIcon({
        className:'',
        html:'<div style="background:'+color+';width:14px;height:14px;border-radius:50%;border:2px solid white;box-shadow:0 2px 5px rgba(0,0,0,0.3)"></div>',
        iconSize:[14,14]
    });
    L.marker([parseFloat(d.latitude), parseFloat(d.longitude)], {icon:icon})
    .addTo(map)
    .bindPopup('<b>'+d.judul+'</b><br>Kategori: '+(d.nama_kategori||'-')+'<br>Status: <b>'+d.status+'</b>');
});
</script>
</body>
</html>
