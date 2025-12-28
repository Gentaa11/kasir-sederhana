<?php
  class database{
    private $hostname= "localhost";
    private $username= "root";
    private $password= "";
    private $dbname= "kasir";
    private $conn;
    public function __construct(){
      $this->connect();
    }
    // buat koneski ke database
    public function connect(){
      $this->conn = new mysqli(
        $this->hostname,
        $this->username,
        $this->password,
        $this->dbname
      );
      // mengecek koneksi
      if ($this->conn->connect_error) {
        die("Koneksi gagal: ".$this->conn->connect_error);
      }
      $this->conn->set_charset('utf8mb4');
    }
    // buat ngambil konksi
    public function getConnection() {
      return $this->conn;
    }
    // buat tutup koneksi
    public function close(){
      if ($this->conn) {
        $this->conn->close();
      }
    }
  }
?>