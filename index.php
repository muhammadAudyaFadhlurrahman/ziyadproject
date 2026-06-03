<?php
session_start();
include 'koneksi.php';

$login = isset($_SESSION['user_id']);

$products = mysqli_query(
  $conn,
  "SELECT * FROM products
  WHERE status='aktif'"
)

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ziyad Store</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg navbar-bg shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            🎮 Ziyad Store
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Transaksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Promo
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Hadiahku
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        Affiliate
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">

                <?php if($login): ?>

                    <?php if($_SESSION['role'] == 'admin'): ?>

                        <li class="nav-item">
                            <a class="nav-link text-danger" href="admin/dashboard.php">
                                Admin
                            </a>
                        </li>

                    <?php endif; ?>

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">

                            <i class="fa-solid fa-circle-user"></i>
                            <?= htmlspecialchars($_SESSION['nama']); ?>

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="#">
                                    Profil Saya
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="logout.php">
                                    Logout
                                </a>
                            </li>

                        </ul>

                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a
                            class="nav-link d-flex align-items-center gap-2"
                            href="login.php">
                            <i class="fa-solid fa-circle-user"></i>
                            Login
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>
</nav>

<!-- ================= WELCOME ================= -->

<?php if($login): ?>

<section class="py-3">
    <div class="container">

        <div class="alert alert-success mb-0">

            Selamat datang kembali,
            <strong>
                <?= htmlspecialchars($_SESSION['nama']); ?>
            </strong>

        </div>

    </div>
</section>

<?php endif; ?>

<!-- ================= HERO ================= -->

<section class="hero-section section-bg py-5">

    <div class="container">

        <div
            id="heroCarousel"
            class="carousel slide"
            data-bs-ride="carousel"
            data-bs-interval="3000">

            <div class="carousel-indicators custom-indicators">

                <button
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide-to="0"
                    class="active">
                </button>

                <button
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide-to="1">
                </button>

                <button
                    type="button"
                    data-bs-target="#heroCarousel"
                    data-bs-slide-to="2">
                </button>

            </div>

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="hero-card">
                        <img src="./media/img/valorant.jpg" alt="Valorant">
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="hero-card">
                        <img src="./media/img/mobile-legends.jpg" alt="Mobile Legends">
                    </div>
                </div>

                <div class="carousel-item">
                    <div class="hero-card">
                        <img src="./media/img/pubg.jpg" alt="PUBG">
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= CATEGORY ================= -->

<section id="category-list">

    <div class="category-wrapper py-4">

        <a href="#" class="category-chip active">
            🔥 Lagi Populer
        </a>

        <a href="#" class="category-chip">
            Voucher
        </a>

        <a href="#" class="category-chip">
            Top Up Langsung
        </a>

        <a href="#" class="category-chip">
            ✨ Baru Rilis
        </a>

        <a href="#" class="category-chip">
            Pulsa
        </a>

        <a href="#" class="category-chip">
            Entertainment
        </a>

    </div>

</section>

<!-- ================= PRODUK ================= -->

<section class="category-section section-bg py-5">

    <div class="container">

        <h2 class="mb-4">
            🔥 Lagi Populer
        </h2>

        <div class="row g-4">

<?php while($product = mysqli_fetch_assoc($products)) : ?>

<div class="col-lg-2 col-md-3 col-6">

    <a
        href="detail_produk.php?id=<?= $product['id']; ?>"
        class="text-decoration-none text-dark">

        <div class="card h-100 shadow-sm">

            <img
                src="media/img/<?= $product['gambar']; ?>"
                class="card-img-top"
                alt="<?= $product['nama_produk']; ?>">

            <div class="card-body text-center">

                <h6 class="card-title mb-0">
                    <?= $product['nama_produk']; ?>
                </h6>

            </div>

        </div>

    </a>

</div>

<?php endwhile; ?>

        </div>

        <div class="text-center mt-4">

            <button class="btn btn-outline-primary">
                Tampilkan Lebih Banyak
            </button>

        </div>

    </div>

</section>

<!-- ================= FOOTER ================= -->

<footer class="bg-dark text-white text-center py-3">
    © <?= date('Y'); ?> Ziyad Store
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>