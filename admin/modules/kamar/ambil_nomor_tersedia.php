<?php
include '../../../config/koneksi.php';

$id_tipe = $_GET['id_tipe'];

// Tentukan lantai berdasarkan ID Tipe Kamar
// Misal: Tipe 1 = Lantai 1 (101-109), Tipe 2 = Lantai 2 (201-209), dst.
$lantai = $id_tipe; 
$nomor_tersedia = [];

// Ambil nomor yang sudah terpakai di database
$terpakai = [];
$query = mysqli_query($conn, "SELECT nomor_kamar FROM kamar");
while($row = mysqli_fetch_assoc($query)) {
    $terpakai[] = $row['nomor_kamar'];
}

// Generate nomor 1-9 untuk lantai tersebut
for ($i = 1; $i <= 9; $i++) {
    $nomor = $lantai . "0" . $i; // Hasilnya: 101, 102... 201, 202...
    if (!in_array($nomor, $terpakai)) {
        $nomor_tersedia[] = $nomor;
    }
}

echo json_encode($nomor_tersedia);
?>