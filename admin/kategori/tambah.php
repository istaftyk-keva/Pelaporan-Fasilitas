<?php
include '../../config/admin.php';
include '../../config/database.php';

if(isset($_POST['simpan'])){

    $kategori = $_POST['kategori'];

    mysqli_query($conn,"
    INSERT INTO kategori(nama_kategori)
    VALUES('$kategori')
    ");

    header('Location:index.php');

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow border-0">

        <div class="card-body">

            <h3 class="mb-4">
                Tambah Kategori
            </h3>

            <form method="POST">

                <div class="mb-3">

                    <label>
                        Nama Kategori
                    </label>

                    <input type="text"
                    name="kategori"
                    class="form-control"
                    required>

                </div>

                <button class="btn btn-primary"
                name="simpan">

                    Simpan

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>