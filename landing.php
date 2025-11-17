<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sinar Kencana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<style>
.hero {
    background-image: url('benang.jpg');
    height: 100vh;
    background-size: cover;
    background-position: center;
}
</style>

</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid">

    <a class="navbar-brand" href="landing.php"><h2><b>Toko Sinar Kencana</b></h2></a>


    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>


    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="landing.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero d-flex align-items-center">
    <div class="container text-center text-white">

        <h1 class="display-4 fw-bold">Toko Sinar Kencana</h1>
        <p class="lead">Tempat kebutuhan jahit lengkap dan terjangkau.</p>
        <a href="about.php" class="btn btn-outline-light btn-lg">Tentang Kami</a>

    </div>
</section>


<!-- FEATURE CARDS -->
<section class="features my-5">
    <div class="container">
        <h2 class="text-center mb-4">Kenapa Pilih Kami?</h2>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card shadow feature-card">
                    <img src="benang2.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="card-title">Barang Lengkap</h5>
                        <p class="card-text">Pilihan produk sangat variatif untuk kebutuhan harian.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow feature-card">
                    <img src="fotorandom.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="card-title">Harga Terbaik</h5>
                        <p class="card-text">Harga terjangkau tanpa mengorbankan kualitas.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow feature-card">
                    <img src="fotorandom2.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="card-title">Pelayanan Ramah</h5>
                        <p class="card-text">Dilayani dengan sopan, cepat, dan profesional.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow feature-card">
                    <img src="kain.jpg" class="card-img-top">
                    <div class="card-body text-center">
                        <h5 class="card-title">Bergaransi</h5>
                        <p class="card-text">Produk tertentu dilengkapi garansi toko.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- PRODUCT CATEGORY CARDS -->
<section class="categories py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">Kategori Produk</h2>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="category-card shadow">
                    <img src="kain2.jpg" class="category-img">
                    <h5>Benang dan Kain</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="category-card shadow">
                    <img src="fotorandom3.jpg" class="category-img">
                    <h5>Mesin Jahit</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="category-card shadow">
                    <img src="fotorandom4.jpg" class="category-img">
                    <h5>Elektronik Kecil</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="category-card shadow">
                    <img src="mesin.jpg" class="category-img">
                    <h5>Melayani Jahit</h5>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- IMAGE CAROUSEL / SLIDER -->
<section class="gallery py-5">
    <div class="container">
        <h2 class="text-center mb-4">Galeri Toko</h2>

        <div id="carouselExampleIndicators" class="carousel slide shadow-lg" data-bs-ride="carousel">

            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://picsum.photos/1200/500?random=11" class="d-block w-100">
                </div>
                <div class="carousel-item">
                    <img src="https://picsum.photos/1200/500?random=12" class="d-block w-100">
                </div>
                <div class="carousel-item">
                    <img src="https://picsum.photos/1200/500?random=13" class="d-block w-100">
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    </div>
</section>


<footer class="footer-custom">
    <div class="container">
        <p>© 2025 Toko Sinar Kencana. All Rights Reserved.</p>
        <p class="footer-links">
            <a href="landing.php">Home</a> |
            <a href="about.php">About Us</a> |
        </p>
    </div>
</footer>

</body>
</html>


