<?php
include '../../config/admin.php';
include '../../config/database.php';

$query = mysqli_query($conn,"
SELECT * FROM users
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between mb-4">

        <h2>Data Users</h2>

        <a href="tambah.php"
        class="btn btn-primary">

            Tambah User

        </a>

    </div>

    <div class="card border-0 shadow rounded-4">

        <div class="card-body">

            <table class="table table-bordered">

                <tr class="table-dark">

                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>

                </tr>

                <?php
                $no = 1;

                while($d = mysqli_fetch_array($query)){
                ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $d['nama'] ?></td>

                    <td><?= $d['email'] ?></td>

                    <td><?= $d['role'] ?></td>

                    <td width="200">

                        <a href="edit.php?id=<?= $d['id'] ?>"
                        class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <a href="hapus.php?id=<?= $d['id'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus user?')">

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>