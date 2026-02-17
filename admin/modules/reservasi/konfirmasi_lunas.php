<?php
session_start();
include '../../../config/koneksi.php';

// Pastikan yang akses adalah Admin atau Resepsionis
if (!isset($_SESSION['login']) || $_SESSION['role'] == 'tamu') {
    header("Location: ../../../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_res = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil data reservasi untuk tahu ID Kamar
    $res = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_reservasi = '$id_res'");
    $data = mysqli_fetch_assoc($res);
    
    if ($data) {
        $id_kamar = $data['id_kamar'];

        // 2. Update status reservasi jadi Lunas
        $update_res = mysqli_query($conn, "UPDATE reservasi SET status_bayar = 'Lunas' WHERE id_reservasi = '$id_res'");

        // 3. Update status kamar jadi 'Terisi' agar tidak bisa dipesan orang lain
        $update_kmr = mysqli_query($conn, "UPDATE kamar SET status = 'Terisi' WHERE id_kamar = '$id_kamar'");

        if ($update_res && $update_kmr) {
            echo "<script>
                alert('Pembayaran Berhasil Diverifikasi! Status kamar telah diperbarui menjadi Terisi.');
                window.location.href = 'index.php'; 
            </script>";
        } else {
            echo "<script>alert('Gagal melakukan verifikasi.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Data reservasi tidak ditemukan.'); window.history.back();</script>";
    }
}
?>