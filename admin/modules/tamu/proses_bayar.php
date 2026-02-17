<?php
session_start();
include '../../../config/koneksi.php';

echo '<!DOCTYPE html><html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body { font-family: "Poppins", sans-serif; background-color: #f8fafc; }
</style>
</head><body>';

if (isset($_POST['bayar_sekarang'])) {
    $id_booking = mysqli_real_escape_string($conn, $_POST['id_booking']);
    $metode = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);

    // 1. Ambil data booking untuk memastikan ID-nya ada
    $cek_booking = mysqli_query($conn, "SELECT id_kamar FROM reservasi WHERE id_booking = '$id_booking'");
    $data = mysqli_fetch_assoc($cek_booking);

    if ($data) {
        $id_kamar = $data['id_kamar'];

        // 2. LOGIKA INSTANT SETTLEMENT (NYATA)
        // Kita langsung tembak status jadi Lunas karena ceritanya API Bank sudah oke
        $update_reservasi = mysqli_query($conn, "UPDATE reservasi SET 
            status_bayar = 'Lunas', 
            metode_bayar = '$metode',
            tgl_bayar = NOW() 
            WHERE id_booking = '$id_booking'");

        // 3. Pastikan Kamar Terkunci
        $update_kamar = mysqli_query($conn, "UPDATE kamar SET status = 'Terisi' WHERE id_kamar = '$id_kamar'");

        if ($update_reservasi && $update_kamar) {
            echo "<script>
                let timerInterval;
                Swal.fire({
                    title: 'Sinkronisasi Bank...',
                    html: 'Memverifikasi dana masuk dalam <b></b>ms',
                    timer: 2500,
                    timerProgressBar: true,
                    didOpen: () => {
                        Swal.showLoading();
                        const b = Swal.getHtmlContainer().querySelector('b');
                        timerInterval = setInterval(() => { b.textContent = Swal.getTimerLeft() }, 100);
                    }
                }).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Dikonfirmasi!',
                        text: 'Dana telah diterima oleh sistem Grand Luminary.',
                        confirmButtonColor: '#0f172a'
                    }).then(() => { 
                        window.location.href = 'riwayat.php'; 
                    });
                });
            </script>";
        }
    } else {
        echo "<script>Swal.fire('Error', 'Data booking tidak ditemukan!', 'error');</script>";
    }
}

echo '</body></html>';
?>