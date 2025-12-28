<?php
  // Menghubungkan file config dan action
  require_once 'config.php';
  require_once 'action.php';

  // Membuat koneksi database
  $db    = new database();
  $conn  = $db->getConnection();
  $produk= new kasir($conn);

  // Mengambil semua data produk dari database
  $dataProduk = $produk->getAll();

  // Cek apakah ada pesan sukses dari operasi sebelumnya
  $successMessage = '';
  if (isset($_GET['success'])) {
    if ($_GET['success'] == 'add') {
      $successMessage = 'Data produk berhasil ditambahkan!';
    } elseif ($_GET['success'] == 'delete') {
      $successMessage = 'Data produk berhasil dihapus!';
    }
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Produk - Toko Murah Jaya</title>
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
            <a class="nav-link active" href="produk.php">Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pelanggan.php">Pelanggan</a>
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
    <h1 class="text-center mb-4">Kelola Produk</h1>

    <!-- Section: Form Tambah Produk -->
    <div class="form-section">
      <h2>Tambah Produk Baru</h2>
      <form action="action.php" method="post">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="kategori_id" class="form-label">Kategori</label>
            <select name="kategori_id" id="kategori_id" class="form-select" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="1">Makanan dan Minuman</option>
              <option value="2">Keperluan Rumah Tangga</option>
              <option value="3">Elektronik</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="nama" class="form-label">Nama Produk</label>
            <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: Indomie Goreng" required>
          </div>
          <div class="col-md-6">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control" min="1" placeholder="Contoh: 3000" required>
          </div>
          <div class="col-md-6">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" min="0" placeholder="Contoh: 100" required>
          </div>
        </div>
        <div class="mt-3">
          <button type="submit" name="submit" class="btn btn-primary">
            <span><img src="tambah.svg" width="25px"></span> Tambah Produk
          </button>
        </div>
      </form>
    </div>

    <!-- Section: Daftar Produk -->
    <div class="table-section">
      <h2>Daftar Produk</h2>
      <?php if (!empty($dataProduk)): ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>Kode Barang</th>
              <th>Kategori</th>
              <th>Nama Produk</th>
              <th>Harga</th>
              <th>Stok</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $no = 1; 
              // Array untuk mapping kategori_id ke nama kategori
              $kategori = [
                1 => 'Makanan dan Minuman',
                2 => 'Keperluan Rumah Tangga',
                3 => 'Elektronik'
              ];
              
              foreach ($dataProduk as $row): 
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['kode_barang']) ?></td>
              <td><?= $kategori[$row['kategori_id']] ?? 'Unknown' ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
              <td><?= htmlspecialchars($row['stok']) ?></td>
              <td class="text-center">
                <!-- Tombol Update mengarah ke halaman update_produk.php -->
                <a href="update_produk.php?id=<?= $row['kode_barang'] ?>" class="btn btn-warning btn-sm btn-action">
                  <img src="edit.svg" width="20px"> Edit
                </a>
                <!-- Tombol Delete dengan konfirmasi JavaScript -->
                <a href="action.php?delete=<?= $row['kode_barang'] ?>" 
                  class="btn btn-danger btn-sm btn-action" 
                  onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                  <img src="hapus.svg" width="20px"> Hapus
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <div class="alert alert-info">
        <strong>Info:</strong> Belum ada data produk. Silakan tambahkan produk baru.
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