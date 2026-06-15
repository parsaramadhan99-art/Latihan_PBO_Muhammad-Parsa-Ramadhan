<?php
// ClassAnak.php
require_once 'Tiket.php';

// ==========================================
// 1. CLASS REGULAR
// ==========================================
class Regular extends Tiket {
    private $tipe_audio;
    private $lokasi_baris;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio, $tipe_audio, $lokasi_baris) {
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio);
        $this->tipe_audio = $tipe_audio;
        $this->lokasi_baris = $lokasi_baris;
    }

    // Overriding: Menghitung harga biasa
    public function hitungTotalHarga() {
        return $this->harga_dasar_tiket * $this->jumlah_kursi;
    }
}

// ==========================================
// 2. CLASS IMAX
// ==========================================
class Imax extends Tiket {
    private $tipe_audio;
    private $lokasi_baris;
    private $kacamata_3d_id;
    private $efek_gerak_fitur;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio, $tipe_audio, $lokasi_baris, $kacamata_3d_id, $efek_gerak_fitur) {
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio);
        $this->tipe_audio = $tipe_audio;
        $this->lokasi_baris = $lokasi_baris;
        $this->kacamata_3d_id = $kacamata_3d_id;
        $this->efek_gerak_fitur = $efek_gerak_fitur;
    }

    // Overriding: Ada tambahan biaya teknologi IMAX (misal 25.000 per kursi)
    public function hitungTotalHarga() {
        $biaya_tambahan = 25000;
        return ($this->harga_dasar_tiket + $biaya_tambahan) * $this->jumlah_kursi;
    }
}

// ==========================================
// 3. CLASS VELVET (Sesuai contoh petunjuk soal di gambar)
// ==========================================
class Velvet extends Tiket {
    private $bantal_selimut_pack;
    private $layanan_butler;

    public function __construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio, $bantal_selimut_pack, $layanan_butler) {
        parent::__construct($id_tiket, $nama_film, $jadwal_tayang, $jumlah_kursi, $harga_dasar_tiket, $jenis_studio);
        $this->bantal_selimut_pack = $bantal_selimut_pack;
        $this->layanan_butler = $layanan_butler;
    }

    // Overriding: Ada tambahan fasilitas premium Velvet (misal 50.000 per kursi)
    public function hitungTotalHarga() {
        $biaya_premium = 50000;
        return ($this->harga_dasar_tiket + $biaya_premium) * $this->jumlah_kursi;
    }
}
?>