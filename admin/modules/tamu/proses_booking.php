<?php
session_start();
include '../../../config/koneksi.php';

echo '<!DOCTYPE html><html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    body { font-family: "Poppins", sans-serif; background-color: #f8fafc; }
</style>
</head><body>';

if (isset($_POST['pesan'])) {
    // Sanitize Input
    $id_tipe      = mysqli_real_escape_string($conn, $_POST['id_tipe']);
    $check_in     = mysqli_real_escape_string($conn, $_POST['check_in']);
    $check_out    = mysqli_real_escape_string($conn, $_POST['check_out']);
    $metode_bayar = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);
    $kode_promo   = mysqli_real_escape_string($conn, strtoupper($_POST['kode_promo'] ?? ''));

    // 1. CARI UNIT KAMAR YANG TERSEDIA SECARA OTOMATIS
    $cari_unit = mysqli_query($conn, "SELECT id_kamar, nomor_kamar FROM kamar WHERE id_tipe = '$id_tipe' AND status = 'Tersedia' LIMIT 1");
    $data_kamar = mysqli_fetch_assoc($cari_unit);

    if (!$data_kamar) {
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Maaf, Kamar Penuh!',
                text: 'Seseorang baru saja memesan unit terakhir. Silakan pilih tipe kamar lain.',
                confirmButtonColor: '#0f172a'
            }).then(() => { window.location='booking.php'; });
        </script>";
        exit;
    }
    $id_kamar_final = $data_kamar['id_kamar'];
    $no_kamar_final = $data_kamar['nomor_kamar'];

    // 2. AMBIL ID TAMU DARI SESSION
    $nama_asli = mysqli_real_escape_string($conn, $_SESSION['nama_asli'] ?? '');
    $query_tamu = mysqli_query($conn, "SELECT id_tamu FROM tamu WHERE LOWER(TRIM(nama_tamu)) = LOWER(TRIM('$nama_asli')) LIMIT 1");
    $data_tamu = mysqli_fetch_assoc($query_tamu);

    if (!$data_tamu) {
        echo "<script>Swal.fire('Error', 'Sesi login habis, silakan login ulang.', 'error').then(() => { window.location='../../../login.php'; });</script>";
        exit;
    }
    $id_tamu = $data_tamu['id_tamu'];

    // 3. HITUNG DURASI & HARGA
    $tgl1 = new DateTime($check_in);
    $tgl2 = new DateTime($check_out);
    $durasi = $tgl1->diff($tgl2)->days;
    if ($durasi < 1) $durasi = 1;

    $q_harga = mysqli_query($conn, "SELECT harga FROM tipe_kamar WHERE id_tipe = '$id_tipe'");
    $h = mysqli_fetch_assoc($q_harga);
    $total_asli = $durasi * $h['harga'];

    // 4. CEK PROMO
    $potongan = 0;
    if ($kode_promo == 'NEWGUEST20') { $potongan = $total_asli * 0.20; } 
    elseif ($kode_promo == 'WEEKENDSERU') { $potongan = $total_asli * 0.15; }
    $total_final = $total_asli - $potongan;

    // 5. PENENTUAN STATUS DB (Sebelum Insert)
    // Jika ada kata 'Tempat' atau 'Resepsionis', status bayar = Pending
    $status_bayar_db = "Pending"; // Default awal selalu Pending

if (stripos($metode_bayar, 'Tempat') !== false || stripos($metode_bayar, 'Resepsionis') !== false) {
    $status_bayar_db = "Pending"; 
} else {
    // Jika lewat Transfer/QRIS, statusnya tetep Pending sampai admin verifikasi
    $status_bayar_db = "Pending";
    } 

    // 6. EKSEKUSI RESERVASI
    $query = "INSERT INTO reservasi (id_tamu, id_kamar, tgl_checkin, tgl_checkout, total_bayar, metode_bayar, status_bayar, status_reservasi) 
              VALUES ('$id_tamu', '$id_kamar_final', '$check_in', '$check_out', '$total_final', '$metode_bayar', '$status_bayar_db', 'Booking')";


    if (mysqli_query($conn, $query)) {
        // 1. Ambil ID Kamar & Update status kamar jadi Terisi
        mysqli_query($conn, "UPDATE kamar SET status = 'Terisi' WHERE id_kamar = '$id_kamar_final'");

        // 2. Langsung lempar ke riwayat.php dengan membawa pesan sukses di URL
        echo "<script>
            window.location.href = 'riwayat.php?pesan=booking_berhasil';
        </script>";
        exit;
    }
        // 7. LOGIKA POP-UP DINAMIS (Anti-Gagal)
        if (stripos($metode_bayar, 'Tempat') !== false || stripos($metode_bayar, 'Resepsionis') !== false) {
            // POP-UP UNTUK BAYAR LANGSUNG
            echo "<script>
                Swal.fire({
                    title: 'Pemesanan Berhasil!',
                    text: 'Kamar No. $no_kamar_final sudah aman. Silakan lakukan pembayaran tunai saat Anda tiba di hotel (Check-in).',
                    icon: 'info',
                    confirmButtonColor: '#0f172a',
                    confirmButtonText: 'Lihat Tiket Saya'
                }).then(() => { 
                    window.location.href = 'cetak_tiket.php?id=$id_res_baru'; 
                });
            </script>";
        } else {
            // POP-UP UNTUK TRANSFER / QRIS
            echo "<script>
                Swal.fire({
                    title: 'Pembayaran Berhasil!',
                    text: 'Dana telah diterima secara otomatis. Kamar No. $no_kamar_final telah dikonfirmasi.',
                    icon: 'success',
                    confirmButtonColor: '#0f172a',
                    confirmButtonText: 'Lihat Tiket Saya'
                }).then(() => { 
                    window.location.href = 'cetak_tiket.php?id=$id_res_baru'; 
                });
            </script>";
        }
    } else {
        echo "<script>Swal.fire('Error Database', '" . mysqli_error($conn) . "', 'error');</script>";
    }

echo '</body></html>';
?>