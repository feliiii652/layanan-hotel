<?php
session_start();
include '../../../config/koneksi.php';

// CSS & JS SweetAlert agar tampilan tetap estetik
echo '<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>body { font-family: "Plus Jakarta Sans", sans-serif; }</style>
</head>
<body>';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    // Tangkap alasan penolakan dari URL
    $alasan = isset($_GET['alasan']) ? mysqli_real_escape_string($conn, $_GET['alasan']) : 'Bukti pembayaran tidak sesuai atau tidak jelas.';

    // 1. Ambil nama file foto bukti lama dari database
    $cek = mysqli_query($conn, "SELECT bukti_bayar FROM reservasi WHERE id_reservasi = '$id'");
    $data = mysqli_fetch_assoc($cek);
    $foto_lama = $data['bukti_bayar'];

    // 2. Hapus file foto dari folder assets agar tidak memenuhi memori
    if ($foto_lama) {
        $path = "../../../assets/img/bukti/" . $foto_lama;
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // 3. Update database: Set bukti_bayar jadi NULL dan status tetap Pending
    // Kita juga bisa menyimpan alasan ini ke kolom catatan jika ada, tapi sementara kita kembalikan agar tamu bisa upload ulang.
    $query = mysqli_query($conn, "UPDATE reservasi SET 
    bukti_bayar = NULL, 
    status_bayar = 'Pending', 
    pesan_penolakan = '$alasan' 
    WHERE id_reservasi = '$id'");
    if ($query) {
        echo "<script>
            Swal.fire({
                title: 'Pembayaran Ditolak',
                html: 'Status pesanan dikembalikan ke Pending.<br>Alasan: <b>$alasan</b>',
                icon: 'success',
                confirmButtonColor: '#0f172a'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                title: 'Gagal!',
                text: 'Terjadi kesalahan sistem saat menolak pembayaran.',
                icon: 'error'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
}

echo '</body></html>';
