<?php
session_start();
include '../../../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nomor = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
    $id_tipe = mysqli_real_escape_string($conn, $_POST['id_tipe']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // Cek apakah nomor kamar sudah ada agar tidak duplikat
    $cek = mysqli_query($conn, "SELECT * FROM kamar WHERE nomor_kamar = '$nomor'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor kamar sudah terdaftar!'); window.history.back();</script>";
        exit;
    }

    $query = mysqli_query($conn, "INSERT INTO kamar (nomor_kamar, id_tipe, status) 
                                 VALUES ('$nomor', '$id_tipe', '$status')");

    if ($query) {
        echo "<script>alert('Unit Kamar Berhasil Ditambahkan!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah data.'); window.history.back();</script>";
    }
}
?>