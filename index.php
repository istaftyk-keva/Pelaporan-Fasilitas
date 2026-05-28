<?php
include 'config/database.php';

// ==========================
// TOTAL DATA
// ==========================

$total_laporan = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan
"));

$total_selesai = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan
WHERE status='selesai'
"));

$total_diproses = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM laporan
WHERE status='diproses'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIPERUM - Sistem Pelaporan Fasilitas Umum Rusak</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>

        body{
            font-family:Poppins,sans-serif;
            background:#f1f5f9;
        }

        html{
            scroll-behavior:smooth;
        }

        /* NAVBAR */

        .navbar{
            background:#0f172a;
        }

        .navbar-brand{
            font-size:24px;
        }

        /* HERO */

        .hero{
            min-height:100vh;

            background:
            linear-gradient(
                rgba(15,23,42,0.75),
                rgba(37,99,235,0.75)
            ),
            url('https://images.unsplash.com/photo-1480714378408-67cf0d13bc1');

            background-size:cover;
            background-position:center;

            display:flex;
            align-items:center;

            color:white;
        }

        .hero-title{
            font-size:60px;
            font-weight:700;
        }

        .hero-text{
            font-size:20px;
            line-height:1.8;
        }

        .btn-custom{
            background:#2563eb;
            border:none;
            border-radius:12px;
            padding:12px 25px;
            color:white;
            text-decoration:none;
            transition:0.3s;
        }

        .btn-custom:hover{
            background:#1d4ed8;
            color:white;
        }

        /* CARD */

        .card-modern{
            border:none;
            border-radius:20px;
            box-shadow:0 4px 15px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card-modern:hover{
            transform:translateY(-5px);
        }

        .statistik-card{
            transition:0.3s;
        }

        .statistik-card:hover{
            transform:translateY(-10px);
            box-shadow:0 10px 30px rgba(37,99,235,0.2);
        }

        .fitur-card{
            transition:0.3s;
        }

        .fitur-card:hover{
            transform:translateY(-10px);
            box-shadow:0 10px 30px rgba(37,99,235,0.2);
        }

        /* ICON */

        .icon-box{
            width:90px;
            height:90px;
            border-radius:25px;

            display:flex;
            justify-content:center;
            align-items:center;

            font-size:35px;
            color:white;
        }

        /* MAP */

        #map{
            height:500px;
            width:100%;
            border-radius:20px;
        }

        /* FOOTER */

        .footer-modern{
            background:#0f172a;
            color:white;
        }

        .footer-link{
            color:#cbd5e1;
            text-decoration:none;
            transition:0.3s;
        }

        .footer-link:hover{
            color:white;
            padding-left:5px;
        }

        .sosmed-icon{
            width:45px;
            height:45px;

            border-radius:50%;

            background:#1e293b;

            color:white;

            display:flex;
            justify-content:center;
            align-items:center;

            text-decoration:none;

            transition:0.3s;
        }

        .sosmed-icon:hover{
            background:#2563eb;
            transform:translateY(-5px);
            color:white;
        }

        @media(max-width:768px){

            .hero-title{
                font-size:40px;
            }

            .hero-text{
                font-size:16px;
            }

        }

    </style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark shadow fixed-top">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            <i class="fa fa-city"></i> SIPERUM
        </a>

        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a href="#tentang" class="nav-link">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#fitur" class="nav-link">
                        Fitur
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#maps" class="nav-link">
                        Peta
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">

                    <a href="auth/login.php"
                    class="btn btn-primary rounded-pill px-4">

                        Login

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- HERO -->

<section class="hero" id="tentang">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <h1 class="hero-title">
                    Sistem Pelaporan Fasilitas Umum Rusak
                </h1>

                <p class="hero-text mt-4">

                    SIPERUM membantu masyarakat melaporkan
                    kerusakan fasilitas umum secara online
                    dengan fitur GPS otomatis, upload foto,
                    monitoring progress laporan,
                    dan peta interaktif realtime.

                </p>

                <div class="mt-4">

    <a href="auth/login.php"
    class="btn btn-custom btn-lg">

        <i class="fa fa-paper-plane"></i>
        Mulai Lapor

    </a>

</div>

            </div>

        </div>

    </div>

</section>

<!-- STATISTIK -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Statistik Laporan
            </h2>

            <p class="text-muted">
                Data laporan fasilitas umum terbaru
            </p>

        </div>

        <div class="row g-4">

            <!-- TOTAL -->

            <div class="col-md-4">

                <a href="admin/laporan/index.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 statistik-card">

                        <div class="d-flex align-items-center">

                            <div class="icon-box bg-primary me-4">
                                <i class="fa fa-file"></i>
                            </div>

                            <div>

                                <h5 class="text-dark mb-1">
                                    Total Laporan
                                </h5>

                                <h1 class="fw-bold text-dark">
                                    <?= $total_laporan ?>
                                </h1>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

            <!-- DIPROSES -->

            <div class="col-md-4">

                <a href="admin/laporan/index.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 statistik-card">

                        <div class="d-flex align-items-center">

                            <div class="icon-box bg-warning me-4">
                                <i class="fa fa-spinner"></i>
                            </div>

                            <div>

                                <h5 class="text-dark mb-1">
                                    Diproses
                                </h5>

                                <h1 class="fw-bold text-dark">
                                    <?= $total_diproses ?>
                                </h1>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

            <!-- SELESAI -->

            <div class="col-md-4">

                <a href="admin/laporan/index.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 statistik-card">

                        <div class="d-flex align-items-center">

                            <div class="icon-box bg-success me-4">
                                <i class="fa fa-check"></i>
                            </div>

                            <div>

                                <h5 class="text-dark mb-1">
                                    Selesai
                                </h5>

                                <h1 class="fw-bold text-dark">
                                    <?= $total_selesai ?>
                                </h1>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

        </div>

    </div>

</section>

<!-- FITUR -->

<section class="py-5 bg-white" id="fitur">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Fitur Sistem
            </h2>

            <p class="text-muted">
                Fitur unggulan aplikasi SIPERUM
            </p>

        </div>

        <div class="row g-4">

            <!-- GPS -->

            <div class="col-md-3">

                <a href="masyarakat/buat_laporan.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 text-center h-100 fitur-card">

                        <i class="fa fa-location-dot fa-3x text-primary mb-3"></i>

                        <h4 class="text-dark">
                            GPS Otomatis
                        </h4>

                        <p class="text-muted">
                            Lokasi kerusakan otomatis terdeteksi.
                        </p>

                    </div>

                </a>

            </div>

            <!-- FOTO -->

            <div class="col-md-3">

                <a href="masyarakat/buat_laporan.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 text-center h-100 fitur-card">

                        <i class="fa fa-camera fa-3x text-danger mb-3"></i>

                        <h4 class="text-dark">
                            Upload Foto
                        </h4>

                        <p class="text-muted">
                            Upload bukti kerusakan fasilitas umum.
                        </p>

                    </div>

                </a>

            </div>

            <!-- MAP -->

            <div class="col-md-3">

                <a href="admin/maps/index.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 text-center h-100 fitur-card">

                        <i class="fa fa-map fa-3x text-success mb-3"></i>

                        <h4 class="text-dark">
                            Peta Interaktif
                        </h4>

                        <p class="text-muted">
                            Monitoring lokasi kerusakan realtime.
                        </p>

                    </div>

                </a>

            </div>

            <!-- GRAFIK -->

            <div class="col-md-3">

                <a href="admin/grafik/index.php"
                class="text-decoration-none">

                    <div class="card card-modern p-4 text-center h-100 fitur-card">

                        <i class="fa fa-chart-column fa-3x text-warning mb-3"></i>

                        <h4 class="text-dark">
                            Grafik Laporan
                        </h4>

                        <p class="text-muted">
                            Statistik laporan berbasis dashboard.
                        </p>

                    </div>

                </a>

            </div>

        </div>

    </div>

</section>

<!-- MAPS -->

<section class="py-5" id="maps">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Peta Kerusakan Fasilitas
            </h2>

            <p class="text-muted">
                Lokasi laporan kerusakan fasilitas umum realtime
            </p>

        </div>

        <div class="card card-modern border-0 overflow-hidden">

            <div id="map"></div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer class="footer-modern pt-5 pb-4">

    <div class="container">

        <div class="row g-4">

            <!-- BRAND -->

            <div class="col-md-4">

                <h3 class="fw-bold mb-3">
                    <i class="fa fa-city"></i>
                    SIPERUM
                </h3>

                <p class="text-light">

                    Sistem Pelaporan Fasilitas Umum Rusak
                    berbasis web untuk membantu masyarakat
                    melaporkan kerusakan fasilitas umum
                    secara cepat dan realtime.

                </p>

            </div>

            <!-- MENU -->

            <div class="col-md-4">

                <h5 class="fw-bold mb-3">
                    Menu
                </h5>

                <ul class="list-unstyled">

                    <li class="mb-2">
                        <a href="#tentang" class="footer-link">
                            Tentang
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="#fitur" class="footer-link">
                            Fitur
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="#maps" class="footer-link">
                            Peta Kerusakan
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="auth/login.php" class="footer-link">
                            Login
                        </a>
                    </li>

                </ul>

            </div>

            <!-- SOSMED -->

            <div class="col-md-4">

                <h5 class="fw-bold mb-3">
                    Sosial Media
                </h5>

                <div class="d-flex gap-3">

                    <a href="#" class="sosmed-icon">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="#" class="sosmed-icon">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="#" class="sosmed-icon">
                        <i class="fab fa-youtube"></i>
                    </a>

                    <a href="#" class="sosmed-icon">
                        <i class="fab fa-whatsapp"></i>
                    </a>

                </div>

            </div>

        </div>

        <hr class="border-secondary my-4">

        <div class="text-center">

            <p class="mb-0 text-light">
                © <?= date('Y') ?> SIPERUM - Sistem Pelaporan Fasilitas Umum Rusak
            </p>

        </div>

    </div>

</footer>

<!-- JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

    // INIT MAP

    var map = L.map('map').setView([-6.7320,108.5523],13);

    // TILE

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{
        attribution:'OpenStreetMap'
    }).addTo(map);

    // MARKER DATA

    <?php

    $query = mysqli_query($conn,"
    SELECT * FROM laporan
    ");

    while($d = mysqli_fetch_array($query)){

    ?>

    L.marker([
        <?= $d['latitude'] ?>,
        <?= $d['longitude'] ?>
    ]).addTo(map)
    .bindPopup(`
        <b><?= $d['judul'] ?></b><br>
        Status : <?= $d['status'] ?>
    `);

    <?php } ?>

</script>

</body>
</html>