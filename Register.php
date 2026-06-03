<?php
session_start();
include 'koneksi.php';

$message = "";

if(isset($_POST['register'])){

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // Cek email sudah ada atau belum
    $cekEmail = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email = '$email'"
    );

    if(mysqli_num_rows($cekEmail) > 0){

        $message = "
        <div class='alert alert-danger'>
            Email sudah terdaftar!
        </div>";

    }elseif($password != $konfirmasi){

        $message = "
        <div class='alert alert-danger'>
            Konfirmasi password tidak cocok!
        </div>";

    }else{

        $hashPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $query = mysqli_query(
            $conn,
            "INSERT INTO users
            (nama, email, password)
            VALUES
            (
                '$nama',
                '$email',
                '$hashPassword'
            )"
        );

        if($query){

            header("Location: login.php");
            exit;

        }else{

            $message = "
            <div class='alert alert-danger'>
                Gagal mendaftarkan akun!
            </div>";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Ziyad Store</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >
</head>
<body class="bg-light">

<div class="container">

    <div class="row justify-content-center min-vh-100 align-items-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="text-center mb-4">
                        🎮 Register Ziyad Store
                    </h2>

                    <?= $message ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                name="konfirmasi_password"
                                class="form-control"
                                required
                            >

                        </div>

                        <button
                            type="submit"
                            name="register"
                            class="btn btn-primary w-100"
                        >
                            Daftar
                        </button>

                    </form>

                    <div class="text-center mt-3">

                        Sudah punya akun?

                        <a href="login.php">
                            Login disini
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>