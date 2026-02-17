<?php
session_start();
include '../../../config/koneksi.php'; // Keluar 3x ke folder config

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // CEK VALIDASI: Jangan hapus jika tipe ini sedang dipakai di tabel kamar
    $cek = mysqli_query($conn, "SELECT * FROM kamar WHERE id_tipe = '$id'");
    
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
                alert('Gagal Hapus! Kategori ini masih digunakan oleh beberapa unit kamar.');
                window.location.href = 'index.php';
              </script>";
    } else {
        // Jalankan perintah hapus dari database
        $hapus = mysqli_query($conn, "DELETE FROM tipe_kamar WHERE id_tipe = '$id'");
        
        if ($hapus) {
            echo "<script>
                    alert('Kategori Berhasil Dihapus!');
                    window.location.href = 'index.php';
                  </script>";
        }
    }
}
?>