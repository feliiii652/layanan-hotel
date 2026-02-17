<?php
session_start();
// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

// Koneksi ke database
include '../../../config/koneksi.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Query hapus data kamar berdasarkan ID
    $query = "DELETE FROM kamar WHERE id_kamar = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Kamar Berhasil Dihapus!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($conn) . "');
                window.location.href = 'index.php';
              </script>";
    }
} else {
    // Jika tidak ada ID, kembalikan ke index
    header("Location: index.php");
    exit;
}
?>