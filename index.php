<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toko Murah Jaya - Beranda</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Navigasi -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">Toko Murah Jaya</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="index.php">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="produk.php">Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pelanggan.php">Pelanggan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container text-center">
      <h1 class="display-4 fw-bold mb-3">Selamat Datang di Toko Murah Jaya</h1>
      <p class="lead mb-4 fw-bold">Kualitas Terbaik untuk Hidup Lebih Baik</p>
      <div class="d-flex justify-content-center gap-3">
        <a href="produk.php" class="btn btn-light btn-lg">Kelola Produk</a>
        <a href="pelanggan.php" class="btn btn-outline-light btn-lg text-dark">Kelola Pelanggan</a>
      </div>
    </div>
  </div>

  <!-- Info Section -->
  <div class="container my-5">
    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <div class="feature-icon mb-3"><img src="produk.svg" width="70px"></div>
            <h5 class="card-title">Produk Lengkap & Terkurasi</h5>
            <p class="card-text">Temukan berbagai pilihan produk terbaik yang sudah dipilih secara cermat untuk memastikan kualitas dan kenyamanan berbelanja.</p>
          </div>
        </div>
      </div>
      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <div class="feature-icon mb-3"><img src="harga.svg" width="70px"></div>
            <h5 class="card-title">Harga Terjangkau</h5>
            <p class="card-text">Nikmati harga ramah di kantong tanpa mengurangi kualitas produk yang kamu dapatkan.</p>
          </div>
        </div>
      </div>
      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body text-center">
            <div class="feature-icon mb-3"><img src="pembayaran.svg" width="70px"></div>
            <h5 class="card-title">Metode Pembayaran Mudah</h5>
            <p class="card-text">Dukung pembayaran via transfer bank, e-wallet, QRIS, dan metode lainnya untuk memudahkan transaksi.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- About Section -->
  <div class="bg-light py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h2 class="mb-4">Tentang Toko MurahJaya</h2>
          <p class="text-muted">Toko Murah Jaya adalah toko retail yang menyediakan berbagai macam produk berkualitas untuk kebutuhan sehari-hari Anda. Dari makanan dan minuman, keperluan rumah tangga, hingga elektronik.</p>
          <p class="text-muted">Menjadi toko yang terpercaya dan terlengkap yang memberikan kemudahan, kenyamanan, serta pengalaman belanja terbaik bagi setiap pelanggan.</p>
        </div>
        <div class="col-lg-6">
          <div class="info-box p-4">
            <h5 class="mb-3">Informasi Kontak</h5>
            <p class="mb-2">Alamat: Jl. Ringroad Barat No. 123, Gamping</p>
            <p class="mb-2">Telepon: (021) 1234-5678</p>
            <p class="mb-2">Email: info@tokomurahjaya.com</p>
            <p class="mb-0">Jam Buka: Senin - Sabtu, 08:00 - 20:00</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
      <p class="mb-1">&copy; 2025 Toko Murah Jaya</p>
      <p class="mb-1">Sistem Kasir Sederhana - Project Akhir Mata Kuliah</p>
      <p class="mb-1">Pengembang Jaharuddin</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
