<?php
session_start();
include '../../../config/koneksi.php';

// Pastikan ada header HTML agar SweetAlert bisa muncul dengan rapi
echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: "Plus Jakarta Sans", sans-serif; background: #f8fafc; }
        .swal2-popup { border-radius: 25px !important; padding: 2rem !important; }
        .swal2-title { font-weight: 800 !important; color: #0f172a !important; }
        .swal2-confirm { border-radius: 12px !important; padding: 12px 35px !important; font-weight: 600 !important; }
    </style>
</head>
<body>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tamu      = mysqli_real_escape_string($conn, $_POST['id_tamu']);
    $id_kamar     = mysqli_real_escape_string($conn, $_POST['id_kamar']);
    $tgl_checkin  = mysqli_real_escape_string($conn, $_POST['tgl_checkin']);
    $tgl_checkout = mysqli_real_escape_string($conn, $_POST['tgl_checkout']);
    $total_bayar  = mysqli_real_escape_string($conn, $_POST['total_bayar']);

    // 1. Simpan data ke tabel reservasi
    // Kita tambahkan status_bayar = 'Lunas' karena ini diproses langsung oleh Admin/Resepsionis
    $query_res = "INSERT INTO reservasi (id_tamu, id_kamar, tgl_checkin, tgl_checkout, total_bayar, status_bayar, metode_bayar) 
                  VALUES ('$id_tamu', '$id_kamar', '$tgl_checkin', '$tgl_checkout', '$total_bayar', 'Lunas', 'Resepsionis')";

    if (mysqli_query($conn, $query_res)) {
        // 2. Update status kamar menjadi 'Terisi'
        mysqli_query($conn, "UPDATE kamar SET status = 'Terisi' WHERE id_kamar = '$id_kamar'");

        // Tampilan Pop-up Mewah
        echo "
        <script>
            Swal.fire({
                title: 'Check-In Berhasil!',
                text: 'Data tamu telah berhasil diproses. Kamar kini berstatus Terisi.',
                icon: 'success',
                iconColor: '#c5a059',
                confirmButtonColor: '#0f172a',
                confirmButtonText: 'Kembali ke Dashboard',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        </script>";
    } else {
        $error = mysqli_error($conn);
        echo "
        <script>
            Swal.fire({
                title: 'Gagal Simpan',
                text: 'Terjadi kesalahan: $error',
                icon: 'error',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
}

echo '</body></html>';
?>