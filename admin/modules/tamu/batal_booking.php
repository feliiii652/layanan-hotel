<?php
session_start();
include '../../../config/koneksi.php';

// Header HTML untuk memanggil SweetAlert2 agar tampilannya estetik
echo '<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body { font-family: "Plus Jakarta Sans", sans-serif; background: #f8fafc; }
        .swal2-popup { border-radius: 25px !important; }
    </style>
</head>
<body>';

if (isset($_GET['id'])) {
    $id_res = mysqli_real_escape_string($conn, $_GET['id']);
    
    // PERBAIKAN: Mengambil alasan asli yang diketik user dari URL
    $alasan_user = isset($_GET['alasan']) ? mysqli_real_escape_string($conn, $_GET['alasan']) : 'Permintaan pengguna.';

    // Cek status sebelum hapus (Keamanan agar tidak asal hapus data lunas)
    $cek = mysqli_query($conn, "SELECT bukti_bayar, status_bayar FROM reservasi WHERE id_reservasi = '$id_res'");
    $data = mysqli_fetch_assoc($cek);

    if (empty($data['bukti_bayar']) && $data['status_bayar'] == 'Pending') {
        $query = mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi = '$id_res'");
        
        if ($query) {
            echo "<script>
                Swal.fire({
                    title: 'Pesanan Dibatalkan',
                    // Menampilkan alasan secara dinamis sesuai input user
                    html: 'Alasan: <b>" . htmlspecialchars($alasan_user) . "</b>',
                    icon: 'success',
                    confirmButtonColor: '#0f172a',
                    confirmButtonText: 'Kembali ke Riwayat',
                    showClass: { popup: 'animate__animated animate__fadeInUp' }
                }).then(() => { window.location.href='riwayat.php'; });
            </script>";
        }
    } else {
        // Jika gagal (misal sudah bayar tapi maksa klik batal via URL)
        echo "<script>
            Swal.fire({
                title: 'Gagal Membatalkan',
                text: 'Pesanan tidak bisa dibatalkan karena sudah dalam proses verifikasi atau lunas.',
                icon: 'error',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Tutup'
            }).then(() => { window.location.href='riwayat.php'; });
        </script>";
    }
} else {
    // Jika tidak ada ID, langsung balik ke riwayat
    header("Location: riwayat.php");
}

echo '</body></html>';
?>