<?php
// Database.php

class Database {
    // Properti konfigurasi database sesuai nama database di Tahap 1
    private $host     = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "DB_latihan_pbo_ti1c_muhammadparsa";
    
    // Properti untuk menampung link koneksi
    public $conn;

    // Constructor: Otomatis berjalan saat objek dibuat
    public function __construct() {
        // Membuat koneksi ke MySQL menggunakan OOP MySQLi
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Memeriksa apakah koneksi gagal
        if ($this->conn->connect_error) {
            die("Koneksi basis data gagal: " . $this->conn->connect_error);
        }

        // Pesan sukses jika berhasil terhubung
        echo "Pesan: Berhasil terhubung ke basis data '{$this->database}";
    }
}

// Pengujian Koneksi (Opsional, bisa dihapus jika nanti di-include ke file lain)
$db = new Database();
?>