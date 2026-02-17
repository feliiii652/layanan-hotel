<?php
session_start();
include '../../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id_res = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil data reservasi untuk tahu ID Kamar
    $res = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_reservasi = '$id_res'");
    $data = mysqli_fetch_assoc($res);
    $id_kamar = $data['id_kamar'];

    // 2. Update status reservasi jadi Lunas
    $update_res = mysqli_query($conn, "UPDATE reservasi SET status_bayar = 'Lunas' WHERE id_reservasi = '$id_res'");

    // 3. Update status kamar jadi Terisi
    $update_kmr = mysqli_query($conn, "UPDATE kamar SET status = 'Terisi' WHERE id_kamar = '$id_kamar'");

    if ($update_res && $update_kmr) {
        echo "<script>alert('Pembayaran divalidasi! Kamar resmi terisi.'); window.location.href='index.php';</script>";
    }
}
?>