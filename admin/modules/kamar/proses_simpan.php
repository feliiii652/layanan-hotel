<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../../login.php"); exit; }
include '../../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_kamar = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
    $id_tipe     = mysqli_real_escape_string($conn, $_POST['id_tipe']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "INSERT INTO kamar (nomor_kamar, id_tipe, status) VALUES ('$nomor_kamar', '$id_tipe', '$status')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Unit Kamar Berhasil Disimpan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>