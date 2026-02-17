<?php
include "../../../config/koneksi.php";

$id = $_GET['id'];

// 1. Ambil ID Kamar dulu supaya bisa kita "kosongkan" nanti
$data_res = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_reservasi = '$id'");
$row = mysqli_fetch_assoc($data_res);
$id_kamar = $row['id_kamar'];

// 2. Balikkan status kamar jadi 'Tersedia'
mysqli_query($conn, "UPDATE kamar SET status = 'Tersedia' WHERE id_kamar = '$id_kamar'");

// 3. Hapus data reservasi
$delete = mysqli_query($conn, "DELETE FROM reservasi WHERE id_reservasi = '$id'");

?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script>
    <?php if ($delete) : ?>
        Swal.fire({
            title: 'DATA DIHAPUS',
            text: 'Reservasi telah dibatalkan/dihapus dan kamar sudah tersedia kembali.',
            icon: 'success',
            confirmButtonColor: '#0f172a'
        }).then(() => {
            window.location.href = 'index.php';
        });
    <?php else : ?>
        window.location.href = 'index.php';
    <?php endif; ?>
    </script>
</body>
</html>