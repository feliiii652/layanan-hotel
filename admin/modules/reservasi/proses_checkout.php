<?php
session_start();
include '../../../config/koneksi.php';

// Menampilkan struktur HTML minimal dengan font premium dan background halus
echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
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
        .rounded-4 { border-radius: 1.5rem !important; }
    </style>
</head>
<body>';

// Validasi ID untuk menghindari akses ilegal
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_res = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil ID Kamar dari data reservasi
    $get_res = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_reservasi = '$id_res'");
    $data_res = mysqli_fetch_assoc($get_res);
    
    if ($data_res) {
        $id_kamar = $data_res['id_kamar'];

        // 2. Jalankan Proses Update
        // status_bayar jadi Lunas
        // status_reservasi jadi Check-Out (Agar tidak muncul di daftar aktif tapi ada di riwayat)
        // status kamar jadi Tersedia (Agar bisa dipesan lagi)
        
        $update_res = mysqli_query($conn, "UPDATE reservasi SET 
            status_bayar = 'Lunas', 
            status_reservasi = 'Check-Out' 
            WHERE id_reservasi = '$id_res'");
            
        $update_kamar = mysqli_query($conn, "UPDATE kamar SET status = 'Tersedia' WHERE id_kamar = '$id_kamar'");

        if ($update_res && $update_kamar) {
            $status = 'success';
            $title  = 'Check-Out Berhasil';
            $text   = 'Tamu telah keluar. Unit kamar dibebaskan dan data dipindahkan ke Riwayat.';
            $btn    = '#0f172a'; // Navy Dark
            $target = "window.location.href = 'index.php'";
        } else {
            $status = 'error';
            $title  = 'Gagal Update';
            $text   = 'Terjadi kesalahan pada database: ' . mysqli_error($conn);
            $btn    = '#ef4444'; // Merah
            $target = "window.history.back()";
        }
    } else {
        $status = 'error';
        $title  = 'Data Tidak Ditemukan';
        $text   = 'ID Reservasi tidak valid atau sudah diproses.';
        $btn    = '#64748b';
        $target = "window.location.href = 'index.php'";
    }

    // Eksekusi SweetAlert Premium
    echo "
    <script>
    Swal.fire({
        title: '$title',
        text: '$text',
        icon: '$status',
        confirmButtonColor: '$btn',
        confirmButtonText: 'Lanjutkan',
        allowOutsideClick: false,
        customClass: {
            popup: 'rounded-4 border-0 shadow-lg',
            confirmButton: 'rounded-pill px-4 py-2 fw-bold'
        },
        showClass: {
            popup: 'animate__animated animate__zoomIn animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $target;
        }
    });
    </script>";
} else {
    header("Location: index.php");
}

echo '</body></html>';
?>