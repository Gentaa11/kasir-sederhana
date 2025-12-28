<?php
  // Menghubungkan file config dan action
  require_once 'config.php';
  require_once 'action.php';

  // Membuat koneksi database
  $db    = new database();
  $conn  = $db->getConnection();
  $pelanggan = new Pelanggan($conn);

  // Ambil data pelanggan berdasarkan ID yang dikirim melalui URL
  $editData = null;
  if (isset($_GET['id'])) {
    $editId = (int)$_GET['id'];
    if ($editId > 0) {
      $editData = $pelanggan->getById($editId);
    }
  }

  // Jika data tidak ditemukan, redirect ke halaman pelanggan
  if (!$editData) {
    header("Location: pelanggan.php");
    exit;
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Pelanggan - Toko Murah Jaya</title>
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
            <a class="nav-link" href="index.php">Beranda</a>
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

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="form-section">
          <h2>Update Data Pelanggan</h2>
          
          <!-- Form Update Pelanggan -->
          <form action="action.php" method="post">
            <!-- Hidden field untuk menyimpan id_pelanggan -->
            <input type="hidden" name="id_pelanggan" value="<?= htmlspecialchars($editData['id_pelanggan']) ?>">
            
            <div class="row g-3">
              <div class="col-md-6">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($editData['nama_pelanggan']) ?>" required>
              </div>
              <div class="col-md-6">
                <label for="no_hp" class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?= htmlspecialchars($editData['no_hp']) ?>" required>
              </div>
            </div>
            
            <div class="mt-4">
              <!-- Tombol Update -->
              <button type="submit" name="update_pelanggan" class="btn btn-primary">
                <span><img src="update.svg" width="20px"></span> Update Pelanggan
              </button>
              <!-- Tombol Batal kembali ke halaman pelanggan -->
              <a href="pelanggan.php" class="btn btn-secondary">
                <span><img src="batal.svg" width="20px"></span> Batal
              </a>
            </div>
          </form>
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
