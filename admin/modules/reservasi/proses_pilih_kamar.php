<?php
include '../../../config/koneksi.php';

$id_res = $_POST['id_reservasi'];
$id_kamar_fisik = $_POST['id_kamar_fisik'];

// 1. Update status reservasi menjadi Lunas dan pasangkan dengan ID Kamar Fisik
$update_res = mysqli_query($conn, "UPDATE reservasi SET 
    status_bayar = 'Lunas', 
    id_kamar = '$id_kamar_fisik' 
    WHERE id_reservasi = '$id_res'");

// 2. Update status kamar fisik tersebut menjadi 'Terisi'
mysqli_query($conn, "UPDATE kamar SET status = 'Terisi' WHERE id_kamar = '$id_kamar_fisik'");

if($update_res) {
    header("Location: index.php?status=success");
}
?>