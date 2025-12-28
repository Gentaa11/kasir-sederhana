<?php
require_once 'config.php';

// ===== CLASS KASIR - untuk operasi CRUD tabel produk =====
class kasir {
  private $conn;
  
  // Constructor menerima koneksi database
  public function __construct($db){
    $this->conn = $db;
  }

  // Method untuk menambahkan produk baru ke database
  public function insert($kategori_id,$nama,$harga,$stok){
    $stmt = $this->conn->prepare(
      "INSERT INTO produk (kategori_id,nama,harga,stok) VALUES (?,?,?,?)"
    );
    $stmt->bind_param("isii",$kategori_id,$nama,$harga,$stok);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
  }

  // Method untuk mengambil semua data produk dari database
  public function getAll(){
    $result = $this->conn->query("SELECT * FROM produk ORDER BY kode_barang DESC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    return $data;
  }

  // Method untuk mengambil satu data produk berdasarkan kode_barang
  public function getById($kode_barang){
    $stmt = $this->conn->prepare("SELECT * FROM produk WHERE kode_barang=?");
    $stmt->bind_param("i",$kode_barang);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();
    $stmt->close();
    return $data;
  }

  // Method untuk menghapus produk berdasarkan kode_barang
  public function delete($kode_barang){
    $stmt = $this->conn->prepare("DELETE FROM produk WHERE kode_barang=?");
    $stmt->bind_param("i",$kode_barang);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
  }

  // Method untuk mengupdate data produk berdasarkan kode_barang
  public function update($kode_barang,$kategori_id,$nama,$harga,$stok){
    $stmt = $this->conn->prepare(
      "UPDATE produk SET kategori_id=?, nama=?, harga=?, stok=? WHERE kode_barang=?"
    );
    $stmt->bind_param("isiii",$kategori_id,$nama,$harga,$stok,$kode_barang);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
  }
}

// ===== CLASS PELANGGAN - untuk operasi CRUD tabel pelanggan =====
class Pelanggan {
  private $conn;
  
  // Constructor menerima koneksi database
  public function __construct($db){
    $this->conn = $db;
  }

  // Method untuk menambahkan pelanggan baru ke database
  public function insert($nama_pelanggan, $no_hp){
    $stmt = $this->conn->prepare(
      "INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES (?, ?)"
    );
    $stmt->bind_param("ss",$nama_pelanggan, $no_hp);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
  }

  // Method untuk mengambil semua data pelanggan dari database
  public function getAll(){
    $result = $this->conn->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    return $data;
  }

  // Method untuk mengambil satu data pelanggan berdasarkan id_pelanggan
  public function getById($id_pelanggan){
    $stmt = $this->conn->prepare("SELECT * FROM pelanggan WHERE id_pelanggan=?");
    $stmt->bind_param("i",$id_pelanggan);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();
    $stmt->close();
    return $data;
  }

  // Method untuk menghapus pelanggan berdasarkan id_pelanggan
  public function delete($id_pelanggan){
    $stmt = $this->conn->prepare("DELETE FROM pelanggan WHERE id_pelanggan=?");
    $stmt->bind_param("i",$id_pelanggan);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
  }

  // Method untuk mengupdate data pelanggan berdasarkan id_pelanggan
  public function update($id_pelanggan,$nama_pelanggan,$no_hp){
    $stmt = $this->conn->prepare(
      "UPDATE pelanggan SET nama_pelanggan=?, no_hp=? WHERE id_pelanggan=?"
    );
    $stmt->bind_param("ssi",$nama_pelanggan,$no_hp,$id_pelanggan);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
  }
}

/*
 Handler untuk operasi CRUD - hanya dijalankan ketika file ini dipanggil langsung
*/
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {

  // ===== HANDLER PRODUK =====
  
  // INSERT PRODUK
  if (isset($_POST['submit'])) {
    $kategori_id = $_POST['kategori_id'];
    $nama        = trim($_POST['nama'] ?? '');
    $harga       = (int)($_POST['harga'] ?? 0);
    $stok        = (int)($_POST['stok'] ?? 0);

    $db    = new database();
    $conn  = $db->getConnection();
    $kasir = new kasir($conn);

    // Validasi input
    if ($kategori_id === '' || $nama === '' || $harga <= 0 || $stok < 0) {
      echo "<script>alert('Semua kolom harus diisi dengan benar!'); window.location='produk.php';</script>";
    } else {
      if ($kasir->insert((int)$kategori_id,$nama,$harga,$stok)) {
        header("Location: produk.php?success=add");
      } else {
        echo "<script>alert('Gagal menyimpan data!'); window.location='produk.php';</script>";
      }
    }
    exit;
  }

  // UPDATE PRODUK
  if (isset($_POST['update'])) {
    $kode_barang = (int)($_POST['kode_barang'] ?? 0);
    $kategori_id = $_POST['kategori_id'] ?? '';
    $nama        = trim($_POST['nama'] ?? '');
    $harga       = (int)($_POST['harga'] ?? 0);
    $stok        = (int)($_POST['stok'] ?? 0);

    $db    = new database();
    $conn  = $db->getConnection();
    $kasir = new kasir($conn);

    // Validasi input
    if ($kode_barang <= 0 || $kategori_id === '' || $nama === '' || $harga <= 0 || $stok < 0) {
      echo "<script>alert('Input tidak valid!'); window.location='produk.php';</script>";
    } else {
      if ($kasir->update($kode_barang,(int)$kategori_id,$nama,$harga,$stok)) {
        echo "<script>alert('Data produk berhasil diupdate!'); window.location='produk.php';</script>";
      } else {
        echo "<script>alert('Gagal update data!'); window.location='produk.php';</script>";
      }
    }
    exit;
  }

  // DELETE PRODUK
  if (isset($_GET['delete'])) {
    $kode_barang = (int)$_GET['delete'];
    $db     = new database();
    $conn   = $db->getConnection();
    $produk = new kasir($conn);
    
    if ($produk->delete($kode_barang)){
      header("Location: produk.php?success=delete");
    } else {
      echo "<script>alert('Gagal menghapus data!'); window.location='produk.php';</script>";
    }
    exit;
  }

  // ===== HANDLER PELANGGAN =====
  
  // INSERT PELANGGAN
  if (isset($_POST['submit_pelanggan'])) {
    $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $no_hp          = trim($_POST['no_hp'] ?? '');

    $db        = new database();
    $conn      = $db->getConnection();
    $pelanggan = new Pelanggan($conn);

    // Validasi input
    if ($nama_pelanggan === '' || $no_hp === '') {
      echo "<script>alert('Nama pelanggan dan nomor HP harus diisi!'); window.location='pelanggan.php';</script>";
    } else {
      if ($pelanggan->insert($nama_pelanggan, $no_hp)) {
        header("Location: pelanggan.php?success=add");
      } else {
        echo "<script>alert('Gagal menyimpan data!'); window.location='pelanggan.php';</script>";
      }
    }
    exit;
  }

  // UPDATE PELANGGAN
  if (isset($_POST['update_pelanggan'])) {
    $id_pelanggan   = (int)($_POST['id_pelanggan'] ?? 0);
    $nama_pelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $no_hp          = trim($_POST['no_hp'] ?? '');

    $db        = new database();
    $conn      = $db->getConnection();
    $pelanggan = new Pelanggan($conn);

    // Validasi input
    if ($id_pelanggan <= 0 || $nama_pelanggan === '' || $no_hp === '') {
      echo "<script>alert('Input tidak valid!'); window.location='pelanggan.php';</script>";
    } else {
      if ($pelanggan->update($id_pelanggan,$nama_pelanggan,$no_hp)) {
        echo "<script>alert('Data pelanggan berhasil diupdate!'); window.location='pelanggan.php';</script>";
      } else {
        echo "<script>alert('Gagal update data!'); window.location='pelanggan.php';</script>";
      }
    }
    exit;
  }

  // DELETE PELANGGAN
  if (isset($_GET['delete_pelanggan'])) {
    $id_pelanggan = (int)$_GET['delete_pelanggan'];
    $db           = new database();
    $conn         = $db->getConnection();
    $pelanggan    = new Pelanggan($conn);
    
    if ($pelanggan->delete($id_pelanggan)){
      header("Location: pelanggan.php?success=delete");
    } else {
      echo "<script>alert('Gagal menghapus data!'); window.location='pelanggan.php';</script>";
    }
    exit;
  }
}
?>