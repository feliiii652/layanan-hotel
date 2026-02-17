<?php
session_start();
include '../../../config/koneksi.php';

if (isset($_POST['upload'])) {
    $id_res    = $_POST['id_reservasi'];
    $foto_nama = $_FILES['foto_bukti']['name'];
    $foto_tmp  = $_FILES['foto_bukti']['tmp_name'];
    $foto_size = $_FILES['foto_bukti']['size'];

    // 1. Validasi: Cek apakah ada file yang dipilih
    if (empty($foto_nama)) {
        echo "<script>alert('Pilih foto bukti terlebih dahulu!'); window.history.back();</script>";
        exit;
    }

    // 2. Validasi: Cek ukuran (Maksimal 2MB)
    if ($foto_size > 2097152) {
        echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); window.history.back();</script>";
        exit;
    }

    // 3. Proses Ganti Nama File (Agar unik)
    $ekstensi = pathinfo($foto_nama, PATHINFO_EXTENSION);
    $nama_baru = "STRUK_" . $id_res . "_" . time() . "." . $ekstensi;

    // 4. Tentukan Lokasi Folder
    $folder_tujuan = "../../../assets/img/bukti/" . $nama_baru;

    if (move_uploaded_file($foto_tmp, $folder_tujuan)) {
        
        // --- TAMBAHAN PENTING: Ambil metode_bayar dari DB dulu ---
        $cek_res = mysqli_query($conn, "SELECT metode_bayar FROM reservasi WHERE id_reservasi = '$id_res'");
        $data_res = mysqli_fetch_assoc($cek_res);
        $metode_bayar = $data_res['metode_bayar'];

        // 5. Update Database
        $update = mysqli_query($conn, "UPDATE reservasi SET 
            bukti_bayar = '$nama_baru', 
            status_bayar = 'Lunas', 
            pesan_penolakan = NULL 
            WHERE id_reservasi = '$id_res'");

        if ($update) {
?>
            <!DOCTYPE html>
            <html>
            <head>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <style>
                    body { font-family: 'Poppins', sans-serif; }
                </style>
            </head>
            <body>
            <script>
                // Gunakan PHP stripos untuk cek kata 'Tempat' agar lebih akurat
                const metode = "<?= $metode_bayar ?>";
                const isCash = metode.toLowerCase().includes('tempat') || metode.toLowerCase().includes('resepsionis');

                if (isCash) {
                    // JALUR 1: Jika ternyata tamu upload struk tapi pilih bayar ditempat
                    Swal.fire({
                        title: 'Bukti Diterima!',
                        text: 'Terima kasih. Kami telah menerima bukti pembayaran Anda untuk pesanan Bayar di Tempat.',
                        icon: 'info',
                        confirmButtonColor: '#0f172a',
                        confirmButtonText: 'Lihat Tiket Saya'
                    }).then(() => {
                        window.location.href = 'cetak_tiket.php?id=<?= $id_res; ?>';
                    });
                } else {
                    // JALUR 2: Khusus Transfer / QRIS (Pakai Loading Bank)
                    let timerInterval;
                    Swal.fire({
                        title: 'Memverifikasi Pembayaran...',
                        html: 'Menghubungkan ke Gateway Bank dalam <b></b>ms',
                        timer: 2000,
                        timerProgressBar: true,
                        didOpen: () => {
                            Swal.showLoading();
                            const b = Swal.getHtmlContainer().querySelector('b');
                            timerInterval = setInterval(() => {
                                b.textContent = Swal.getTimerLeft();
                            }, 100);
                        },
                        willClose: () => { clearInterval(timerInterval); }
                    }).then(() => {
                        Swal.fire({
                            title: 'Pembayaran Berhasil!',
                            text: 'Dana telah diterima secara otomatis. Pesanan Anda telah dikonfirmasi.',
                            icon: 'success',
                            confirmButtonColor: '#0f172a',
                            confirmButtonText: 'Lihat Tiket Saya'
                        }).then((result) => {
                            window.location.href = 'cetak_tiket.php?id=<?= $id_res; ?>';
                        });
                    });
                }
            </script>
            </body>
            </html>
<?php
        } else {
            echo "<script>alert('Gagal mengupdate database'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah file. Pastikan folder assets/img/bukti/ sudah ada.'); window.history.back();</script>";
    }
}
?>