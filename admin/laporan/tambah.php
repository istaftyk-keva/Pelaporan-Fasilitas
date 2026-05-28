<?php

include '../../config/database.php';

if(isset($_POST['simpan'])){

    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,'../../assets/uploads/laporan/'.$foto);

    mysqli_query($conn,"
        INSERT INTO laporan
        VALUES(
            NULL,
            '1',
            '$kategori',
            '$judul',
            '$deskripsi',
            '$foto',
            '$latitude',
            '$longitude',
            '',
            'menunggu',
            NOW()
        )
    ");

    header('Location:index.php');

}

include '../../includes/header.php';

?>

<div class="container mt-5">

    <div class="card card-modern p-4">

        <h3 class="mb-4">Tambah Laporan</h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="text"
            name="judul"
            class="form-control mb-3"
            placeholder="Judul laporan">

            <textarea
            name="deskripsi"
            class="form-control mb-3"></textarea>

            <select name="kategori" class="form-select mb-3">

                <?php

                $kategori = mysqli_query($conn,"
                    SELECT * FROM kategori
                ");

                while($k = mysqli_fetch_array($kategori)){

                ?>

                <option value="<?= $k['id'] ?>">
                    <?= $k['nama_kategori'] ?>
                </option>

                <?php } ?>

            </select>

            <input type="file"
            name="foto"
            class="form-control mb-3">

            <input type="hidden" id="latitude" name="latitude">
            <input type="hidden" id="longitude" name="longitude">

            <button class="btn btn-primary" name="simpan">
                Simpan
            </button>

        </form>

    </div>

</div>

<script>

navigator.geolocation.getCurrentPosition(function(position){

    document.getElementById('latitude').value =
    position.coords.latitude;

    document.getElementById('longitude').value =
    position.coords.longitude;

});

</script>