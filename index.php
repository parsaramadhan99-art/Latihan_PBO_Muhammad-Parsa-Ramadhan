<?php
// index.php

// 1. Panggil file koneksi dan file class OOP Anda
require_once 'koneksi_database.php';
require_once 'classAnak.php';

// 2. Ambil data dari tabel tiket di database
$db = new Database();
$query = "SELECT * FROM tabel_tiket"; // Pastikan nama tabel sesuai dengan di MySQL Anda
$result = $db->conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi UAS - Daftar Tiket Bioskop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f6f9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ccd1d9; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .total-harga { font-weight: bold; color: #d9534f; }
    </style>
</head>
<body>

    <h2>Daftar Transaksi Tiket Bioskop - Polimorfisme PBO</h2>

    <table>
        <thead>
            <tr>
                <th>ID Tiket</th>
                <th>Nama Film</th>
                <th>Jadwal Tayang</th>
                <th>Jumlah Kursi</th>
                <th>Harga Dasar</th>
                <th>Jenis Studio</th>
                <th>Total Harga (Hasil Overriding)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    
                    // 3. Proses Polimorfisme: Instansiasi objek berdasarkan Jenis Studio
                    if ($row['jenis_studio'] == 'Regular') {
                        $tiket = new Regular($row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], $row['jumlah_kursi'], $row['harga_dasar_tiket'], $row['jenis_studio'], $row['tipe_audio'], $row['lokasi_baris']);
                    } elseif ($row['jenis_studio'] == 'IMAX') {
                        $tiket = new Imax($row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], $row['jumlah_kursi'], $row['harga_dasar_tiket'], $row['jenis_studio'], $row['tipe_audio'], $row['lokasi_baris'], $row['kacamata_3d_id'], $row['efek_gerak_fitur']);
                    } elseif ($row['jenis_studio'] == 'Velvet') {
                        $tiket = new Velvet($row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], $row['jumlah_kursi'], $row['harga_dasar_tiket'], $row['jenis_studio'], $row['bantal_selimut_pack'], $row['layanan_butler']);
                    }

                    // 4. Tampilkan data ke baris tabel HTML
                    echo "<tr>";
                    echo "<td>" . $row['id_tiket'] . "</td>";
                    echo "<td>" . $row['nama_film'] . "</td>";
                    echo "<td>" . $row['jadwal_tayang'] . "</td>";
                    echo "<td>" . $row['jumlah_kursi'] . "</td>";
                    echo "<td>Rp " . number_format($row['harga_dasar_tiket'], 0, ',', '.') . "</td>";
                    echo "<td>" . $row['jenis_studio'] . "</td>";
                    // Memanggil fungsi hitungTotalHarga() hasil overriding dari class anak
                    echo "<td class='total-harga'>Rp " . number_format($tiket->hitungTotalHarga(), 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Tidak ada data dalam database.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>