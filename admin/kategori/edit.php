<?php
include '../../config/admin.php';
include '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT * FROM kategori
WHERE id='$id'
"));

if(isset($_POST['update'])){

    $kategori = $_POST['kategori'];

    mysqli_query($conn,"
    UPDATE kategori
    SET nama_kategori='$kategori'
    WHERE id='$id'
    ");

    header('Location:index.php');

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <h3 class="mb-4">
                Edit Kategori
            </h3>

            <form method="POST">

                <div class="mb-3">

                    <label>
                        Nama Kategori
                    </label>

                    <input
                    type="text"
                    name="kategori"
                    class="form-control"
                    value="<?= $data['nama_kategori'] ?>"
                    required>

                </div>

                <button
                class="btn btn-primary"
                name="update">

                    Update

                </button>

                <a href="index.php"
                class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>