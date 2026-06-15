<?php
// Tiket.php

// Menggunakan abstract class sesuai instruksi pengerjaan UAS
abstract class Tiket {
    // Properti Atribut Global (Induk) sesuai dengan struktur kolom di database
    protected $id_tiket;
    protected $nama_film;
    protected $jadwal_tayang;
    protected $jumlah_kursi;
    protected $harga_dasar_tiket;
    protected $jenis_studio;

    // Constructor untuk menginisialisasi atribut global saat objek dibuat
    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio) {
        $this->id_tiket          = $id_tiket;
        $this->nama_film         = $nama_film;
        $this->jadwal_tayang     = $jadwal_tayang;
        $this->jumlah_kursi      = $jumlah_kursi;
        $this->harga_dasar_tiket = $harga_dasar_tiket;
        $this->jenis_studio      = $jenis_studio;
    }

    // Abstract method untuk menghitung total harga (wajib di-override oleh class anak nanti)
    abstract public function hitungTotalHarga();
}
?>