<?php
include "../../../config/koneksi.php";

$id = $_GET['id'];

// Update status reservasi jadi Check-In
$query = mysqli_query($conn, "UPDATE reservasi SET 
    status_reservasi = 'Check-In', 
    status_bayar = 'Lunas' 
    WHERE id_reservasi = '$id'");

?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body>
    <script>
    <?php if ($query) : ?>
        Swal.fire({
            title: 'CHECK-IN BERHASIL!',
            text: 'Tamu resmi terdaftar di kamar dan status pembayaran telah divalidasi.',
            icon: 'success',
            iconColor: '#10b981',
            confirmButtonText: 'OKE, LANJUTKAN',
            confirmButtonColor: '#0f172a', // Warna Navy Luminary
            showClass: { popup: 'animate__animated animate__fadeInUp animate__faster' },
            hideClass: { popup: 'animate__animated animate__fadeOutDown animate__faster' },
            customClass: {
                popup: 'rounded-4 border-0 shadow-lg',
                title: 'fw-bold text-dark',
                confirmButton: 'rounded-pill px-5 py-2 fw-bold'
            }
        }).then(() => {
            window.location.href = 'index.php';
        });
    <?php else : ?>
        Swal.fire({
            title: 'GAGAL PROSES',
            text: 'Terjadi kesalahan sistem saat mencoba Check-In.',
            icon: 'error',
            confirmButtonText: 'KEMBALI',
            confirmButtonColor: '#ef4444'
        }).then(() => {
            window.location.href = 'index.php';
        });
    <?php endif; ?>
    </script>
</body>
</html>