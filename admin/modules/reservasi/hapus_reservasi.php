<?php
session_start();
include '../../../config/koneksi.php';

// Header mewah SweetAlert2
echo '<!DOCTYPE html><html><head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&display=swap" rel="stylesheet">
    <style>body { font-family: "Plus Jakarta Sans", sans-serif; }</style>
</head><body>';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil ID Kamar dari reservasi tersebut sebelum dihapus
    $cari_res = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_reservasi = '$id'");
    $data_res = mysqli_fetch_assoc($cari_res);
    $id_kamar = $data_res['id_kamar'];

    // 2. Hapus data reservasi (Proses Check-Out)
    $query_hapus = mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi = '$id'");

    if ($query_hapus) {
        // 3. PENTING: Ubah status kamar kembali menjadi 'Tersedia'
        mysqli_query($conn, "UPDATE kamar SET status = 'Tersedia' WHERE id_kamar = '$id_kamar'");

        echo "
        <script>
            Swal.fire({
                title: 'Check-Out Berhasil!',
                text: 'Tamu telah keluar dan status kamar kembali TERSEDIA.',
                icon: 'success',
                confirmButtonColor: '#0f172a'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
echo '</body></html>';