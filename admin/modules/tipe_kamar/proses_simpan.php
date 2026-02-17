<?php
session_start();
// Cek login
if (!isset($_SESSION['login'])) { header("Location: ../../../login.php"); exit; }

include '../../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan bersihkan data dari form
    $nama_tipe = mysqli_real_escape_string($conn, $_POST['nama_tipe']);
    $harga     = mysqli_real_escape_string($conn, $_POST['harga']);
    $fasilitas = mysqli_real_escape_string($conn, $_POST['fasilitas']);

    // Query simpan ke database
    $query = "INSERT INTO tipe_kamar (nama_tipe, harga, fasilitas) VALUES ('$nama_tipe', '$harga', '$fasilitas')";

    if (mysqli_query($conn, $query)) {
        // Berhasil: Alihkan kembali ke halaman utama tipe_kamar
        echo "<script>
                alert('Kategori Kamar Berhasil Ditambahkan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        // Gagal: Tampilkan pesan error
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
} else {
    // Jika diakses tanpa method POST, balikkan ke index
    header("Location: index.php");
    exit;
}
?>