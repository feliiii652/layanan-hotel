<?php
session_start();
include '../../../config/koneksi.php';

// Tampilkan HTML dasar agar SweetAlert bisa muncul di layar yang bersih
echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: "Plus Jakarta Sans", sans-serif; 
            background: #f8fafc; 
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
    </style>
</head>
<body>';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Proses Hapus Data Tamu
    $delete = mysqli_query($conn, "DELETE FROM tamu WHERE id_tamu = '$id'");

    if ($delete) {
        echo "
        <script>
            Swal.fire({
                title: 'Terhapus!',
                text: 'Data tamu telah berhasil dibersihkan dari database.',
                icon: 'success',
                confirmButtonColor: '#0f172a',
                confirmButtonText: 'Selesai',
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'rounded-pill px-4 py-2 fw-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'index.php';
                }
            });
        </script>";
    } else {
        // Jika gagal hapus karena ada relasi database (foreign key constraint)
        echo "
        <script>
            Swal.fire({
                title: 'Gagal Hapus',
                text: 'Data tidak bisa dihapus karena masih terkait dengan transaksi reservasi.',
                icon: 'error',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Kembali',
                customClass: {
                    popup: 'rounded-4 border-0 shadow-lg',
                    confirmButton: 'rounded-pill px-4 py-2 fw-bold'
                }
            }).then(() => { window.location.href = 'index.php'; });
        </script>";
    }
} else {
    header("Location: index.php");
}

echo '</body></html>';
?>