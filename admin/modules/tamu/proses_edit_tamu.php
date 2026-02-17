<?php
session_start();
include '../../../config/koneksi.php';

if (isset($_POST['update'])) {
    $id_tamu   = $_POST['id_tamu'];
    $nik       = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_tamu']);
    $no_telp   = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "UPDATE tamu SET 
                nik = '$nik', 
                nama_tamu = '$nama', 
                no_telp = '$no_telp', 
                email = '$email' 
              WHERE id_tamu = '$id_tamu'";

              

    if (mysqli_query($conn, $query)) {
        $_SESSION['success_msg'] = "Data tamu berhasil diperbarui!";
        header("Location: index.php");
    } else {
        die("Gagal update: " . mysqli_error($conn));
    }
    exit;
}
?>