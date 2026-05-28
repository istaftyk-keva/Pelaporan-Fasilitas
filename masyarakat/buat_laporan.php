<?php
include '../config/masyarakat.php';
include '../config/database.php';

$error = '';
$success = '';

if(isset($_POST['kirim'])){

    $judul     = htmlspecialchars($_POST['judul']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $kategori  = $_POST['kategori'];
    $latitude  = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $id_user   = $_SESSION['id'];

    // Upload foto
    $foto = '';
    if(!empty($_FILES['foto']['name'])){
        $ext      = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $namaFile = time().'_'.rand(100,999).'.'.$ext;
        $target   = '../uploads/laporan/'.$namaFile;

        $allowed = ['jpg','jpeg','png','gif','webp'];
        if(!in_array(strtolower($ext), $allowed)){
            $error = "Format foto tidak didukung. Gunakan JPG, PNG, atau GIF.";
        } else {
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $target)){
                $foto = $namaFile;
            } else {
                $error = "Gagal upload foto. Pastikan folder uploads/laporan ada dan bisa ditulis.";
            }
        }
    }

    if($error == ''){
        $result = mysqli_query($conn,"
        INSERT INTO laporan (user_id,kategori_id,judul,deskripsi,foto,latitude,longitude,alamat,status,created_at)
        VALUES ('$id_user','$kategori','$judul','$deskripsi','$foto','$latitude','$longitude','','menunggu',NOW())
        ");

        if($result){
            header('Location:laporan_saya.php?success=1');
            exit;
        } else {
            $error = "Gagal menyimpan laporan: ".mysqli_error($conn);
        }
    }
}

// Ambil data kategori
$kategori_list = mysqli_query($conn,"SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - SIPERUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <style>
        body{ background:#f1f5f9; font-family:Poppins,sans-serif; }
        .sidebar{ width:260px; min-height:100vh; background:#0f172a; position:fixed; top:0; left:0; }
        .sidebar .brand{ padding:25px 20px; border-bottom:1px solid #1e293b; }
        .sidebar a{ display:flex; align-items:center; gap:10px; color:#94a3b8; text-decoration:none; padding:12px 20px; transition:0.2s; }
        .sidebar a:hover, .sidebar a.active{ background:#2563eb; color:white; }
        .main{ margin-left:260px; padding:30px; }
        .card-form{ border:none; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.08); }
        #map{ height:300px; border-radius:15px; }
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
        <a href="buat_laporan.php" class="active"><i class="fa fa-plus-circle"></i> Buat Laporan</a>
        <a href="laporan_saya.php"><i class="fa fa-file-alt"></i> Laporan Saya</a>
        <a href="../auth/logout.php" class="mt-3"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="main">
    <h4 class="fw-bold mb-4">Buat Laporan Baru</h4>

    <?php if($error != ''){ ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <div class="card card-form p-4">
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Laporan <span class="text-danger">*</span></label>
                <input type="text" name="judul" class="form-control" placeholder="Contoh: Jalan Berlubang di Jl. Sudirman" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while($k = mysqli_fetch_array($kategori_list)){ ?>
                    <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                    <?php } ?>
                </select>
                <?php if(mysqli_num_rows(mysqli_query($conn,"SELECT * FROM kategori")) == 0){ ?>
                    <small class="text-warning"><i class="fa fa-exclamation-triangle"></i> Belum ada kategori. Admin perlu menambahkan kategori terlebih dahulu.</small>
                <?php } ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan kerusakan yang terjadi..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Bukti</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <small class="text-muted">Format: JPG, PNG, GIF. Maks 5MB.</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi GPS</label>
                <div class="d-flex gap-2 mb-2">
                    <input type="text" id="lat_display" class="form-control" placeholder="Latitude" readonly>
                    <input type="text" id="lng_display" class="form-control" placeholder="Longitude" readonly>
                    <button type="button" class="btn btn-outline-primary" onclick="getLocation()">
                        <i class="fa fa-location-dot"></i> Deteksi
                    </button>
                </div>
                <div id="map" class="mb-2"></div>
                <div id="loc_status" class="text-muted small"></div>
            </div>

            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">

            <div class="d-flex gap-2">
                <button type="submit" name="kirim" class="btn btn-primary px-4">
                    <i class="fa fa-paper-plane"></i> Kirim Laporan
                </button>
                <a href="laporan_saya.php" class="btn btn-secondary">Batal</a>
            </div>

        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var map = L.map('map').setView([-6.7320, 108.5523], 13);
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'OpenStreetMap'}).addTo(map);
var marker = null;

function setMarker(lat, lng){
    if(marker) map.removeLayer(marker);
    marker = L.marker([lat, lng]).addTo(map);
    map.setView([lat, lng], 16);
    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;
    document.getElementById('lat_display').value = lat.toFixed(6);
    document.getElementById('lng_display').value = lng.toFixed(6);
}

function getLocation(){
    var status = document.getElementById('loc_status');
    status.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mendeteksi lokasi...';
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(function(pos){
            setMarker(pos.coords.latitude, pos.coords.longitude);
            status.innerHTML = '<i class="fa fa-check text-success"></i> Lokasi berhasil dideteksi';
        }, function(err){
            status.innerHTML = '<i class="fa fa-times text-danger"></i> Gagal deteksi GPS. Klik peta untuk set lokasi manual.';
        });
    } else {
        status.innerHTML = 'GPS tidak didukung browser ini. Klik peta untuk set lokasi manual.';
    }
}

// Klik peta = set lokasi manual
map.on('click', function(e){
    setMarker(e.latlng.lat, e.latlng.lng);
    document.getElementById('loc_status').innerHTML = '<i class="fa fa-check text-success"></i> Lokasi dipilih dari peta';
});

// Auto detect saat halaman load
getLocation();
</script>

</body>
</html>
