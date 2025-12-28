<?php
  // Menghubungkan file config dan action
  require_once 'config.php';
  require_once 'action.php';

  // Membuat koneksi database
  $db    = new database();
  $conn  = $db->getConnection();
  $pelanggan = new Pelanggan($conn);

  // Mengambil semua data pelanggan dari database
  $dataPelanggan = $pelanggan->getAll();

  // Cek apakah ada pesan sukses dari operasi sebelumnya
  $successMessage = '';
  if (isset($_GET['success'])) {
    if ($_GET['success'] == 'add') {
      $successMessage = 'Data pelanggan berhasil ditambahkan!';
    } elseif ($_GET['success'] == 'delete') {
      $successMessage = 'Data pelanggan berhasil dihapus!';
    }
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Pelanggan - Toko Murah Jaya</title>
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
            <a class="nav-link " href="index.php">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="produk.php">Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="pelanggan.php">Pelanggan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Alert Success Message -->
  <?php if ($successMessage): ?>
  <div class="alert alert-success alert-dismissible fade show alert-custom" role="alert">
    <?= $successMessage ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php endif; ?>

  <div class="container my-5">
    <h1 class="text-center mb-4">Kelola Pelanggan</h1>

    <!-- Section: Form Tambah Pelanggan -->
    <div class="form-section">
      <h2>Tambah Pelanggan Baru</h2>
      <form action="action.php" method="post">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" placeholder="Contoh: Budi Santoso" required>
          </div>
          <div class="col-md-6">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
          </div>
        </div>
        <div class="mt-3">
          <button type="submit" name="submit_pelanggan" class="btn btn-primary">
            <span><img src="tambah.svg" width="25px"></span> Tambah Pelanggan
          </button>
        </div>
      </form>
    </div>

    <!-- Section: Daftar Pelanggan -->
    <div class="table-section">
      <h2>Daftar Pelanggan</h2>
      <?php if (!empty($dataPelanggan)): ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>ID Pelanggan</th>
              <th>Nama Pelanggan</th>
              <th>Nomor HP</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $no = 1; 
              foreach ($dataPelanggan as $row): 
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['id_pelanggan']) ?></td>
              <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
              <td><?= htmlspecialchars($row['no_hp']) ?></td>
              <td class="text-center">
                <!-- Tombol Update mengarah ke halaman update_pelanggan.php -->
                <a href="update_pelanggan.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-warning btn-sm btn-action">
                  <img src="edit.svg" width="20px" alt="Edit"> Edit
                </a>
                <!-- Tombol Delete dengan konfirmasi JavaScript -->
                <a href="action.php?delete_pelanggan=<?= $row['id_pelanggan'] ?>" 
                   class="btn btn-danger btn-sm btn-action" 
                   onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                  <img src="hapus.svg" width="20px" alt="Hapus"> Hapus
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <div class="alert alert-info">
        <strong>Info:</strong> Belum ada data pelanggan. Silakan tambahkan pelanggan baru.
      </div>
      <?php endif; ?>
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
