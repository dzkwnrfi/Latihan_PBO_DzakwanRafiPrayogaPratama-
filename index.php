<?php
// Mengaktifkan pelaporan error untuk mempermudah debugging jika koneksi bermasalah
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include file abstract class dan file subclass pewarisan
require_once 'tiket.php';
require_once 'pewarisan.php';

// 1. Konfigurasi Koneksi Database
$host     = "localhost";
$username = "root";
$password = "";
$database = "DB_LATAIHAN_PBO_TI_1D_Dzakwan_Rafi_Prayoga_Pratama";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// 2. Mengambil data dari tabel_tiket
$sql = "SELECT * FROM tabel_tiket";
$result = $conn->query($sql);

// Wadah tampungan array objek terpolimorfisme
$daftar_tiket = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Melakukan Mapping data relational database menjadi Object Oriented sesuai jenis studio
        if ($row['jenis_studio'] === 'regular') {
            $daftar_tiket[] = new TiketRegular(
                $row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], 
                $row['jumlah_kursi'], $row['harga_dasar_tiket'], 
                $row['tipe_audio'], $row['lokasi_baris']
            );
        } elseif ($row['jenis_studio'] === 'IMAX') {
            $daftar_tiket[] = new TiketIMAX(
                $row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], 
                $row['jumlah_kursi'], $row['harga_dasar_tiket'], 
                $row['kacamata_3d_id'], $row['efek_gerak_fitur']
            );
        } elseif ($row['jenis_studio'] === 'Velvet') {
            $daftar_tiket[] = new TiketVelvet(
                $row['id_tiket'], $row['nama_film'], $row['jadwal_tayang'], 
                $row['jumlah_kursi'], $row['harga_dasar_tiket'], 
                $row['bantal_selimut_pack'], $row['layanan_butler']
            );
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tiket Penonton - Sistem Bioskop PBO</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 30px; background-color: #f5f6fa; color: #333; }
        h1 { text-align: center; color: #2c3e50; margin-bottom: 30px; }
        h2 { color: #2980b9; border-bottom: 2px solid #2980b9; padding-bottom: 8px; margin-top: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 20px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 5px; overflow: hidden; }
        th { background-color: #2c3e50; color: #ffffff; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #dddddd; }
        tr:hover { background-color: #f1f2f6; }
        .harga { text-align: right; font-weight: bold; }
        .text-center { text-align: center; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; }
        .bg-regular { background-color: #7f8c8d; }
        .bg-imax { background-color: #e67e22; }
        .bg-velvet { background-color: #9b59b6; }
    </style>
</head>
<body>

    <h1>Daftar Tiket Penonton Terpesan (Dinamis Database)</h1>

    <?php
    // Kelompokkan cetakan data berdasarkan kategori studio menggunakan perulangan array objek
    $kategori_studio = ['regular' => 'Studio Regular', 'IMAX' => 'Studio IMAX', 'Velvet' => 'Studio Velvet'];

    foreach ($kategori_studio as $key => $nama_kategori) {
        echo "<h2>" . $nama_kategori . "</h2>";
        echo "<table>
                <thead>
                    <tr>
                        <th width='5%' class='text-center'>ID</th>
                        <th width='25%'>Nama Film</th>
                        <th width='12%'>Jadwal Tayang</th>
                        <th width='10%' class='text-center'>Jumlah Kursi</th>
                        <th width='33%'>Spesifikasi & Info Fasilitas Polimorfik</th>
                        <th width='15%' class='harga'>Total Harga</th>
                    </tr>
                </thead>
                <tbody>";

        $counter = 0;
        foreach ($daftar_tiket as $tiket) {
            // Memanfaatkan refleksi class atau pencocokan tipe objek untuk pengelompokan view
            if (($key === 'regular' && $tiket instanceof TiketRegular) ||
                ($key === 'IMAX' && $tiket instanceof TiketIMAX) ||
                ($key === 'Velvet' && $tiket instanceof TiketVelvet)) {
                
                $counter++;
                echo "<tr>";
                echo "<td class='text-center'>" . $tiket->getIdTiket() . "</td>";
                echo "<td><strong>" . $tiket->getNamaFilm() . "</strong></td>";
                echo "<td>" . date('d M Y', strtotime($tiket->getJadwalTayang())) . "</td>";
                echo "<td class='text-center'>" . $tiket->getJumlahKursi() . "</td>";
                
                // Pemanfaatan metode polimorfik untuk mencetak atribut unik sub-class masing-masing
                echo "<td>" . $tiket->tampilkanInfoFasilitas() . "</td>";
                
                // Pemanfaatan metode polimorfik untuk mencetak total harga hasil overriding logic
                echo "<td class='harga'>Rp " . number_format($tiket->hitungTotalHarga(), 0, ',', '.') . "</td>";
                echo "</tr>";
            }
        }

        if ($counter === 0) {
            echo "<tr><td colspan='6' class='text-center' style='color: #7f8c8d; font-style: italic;'>Tidak ada pemesanan tiket untuk kategori ini.</td></tr>";
        }

        echo "</tbody></table>";
    }
    ?>

</body>
</html>