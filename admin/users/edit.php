<?php
include '../../config/admin.php';
include '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id'
"));

if(isset($_POST['update'])){

    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $role  = $_POST['role'];

    mysqli_query($conn,"
    UPDATE users
    SET
    nama='$nama',
    email='$email',
    role='$role'
    WHERE id='$id'
    ");

    header('Location:index.php');

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow rounded-4">

        <div class="card-body p-4">

            <h3 class="mb-4">
                Edit User
            </h3>

            <form method="POST">

                <div class="mb-3">

                    <label>Nama</label>

                    <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="<?= $data['nama'] ?>"
                    required>

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="<?= $data['email'] ?>"
                    required>

                </div>

                <div class="mb-3">

                    <label>Role</label>

                    <select
                    name="role"
                    class="form-select">

                        <option value="admin"
                        <?= $data['role']=='admin' ? 'selected' : '' ?>>

                            Admin

                        </option>

                        <option value="masyarakat"
                        <?= $data['role']=='masyarakat' ? 'selected' : '' ?>>

                            Masyarakat

                        </option>

                    </select>

                </div>

                <button
                class="btn btn-primary"
                name="update">

                    Update

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>