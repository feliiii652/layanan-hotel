<?php
session_start();
include '../../../config/koneksi.php';

// Header minimal untuk SweetAlert
echo '<!DOCTYPE html><html><head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>body { font-family: "Plus Jakarta Sans", sans-serif; background: #f8fafc; }</style>
</head><body>';

if (isset($_POST['save_profile'])) {
    $nama_session = $_SESSION['user']; // Kunci penghubung kita
    $nik   = mysqli_real_escape_string($conn, $_POST['nik']);
    $telp  = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // 1. Validasi NIK (Wajib 16 angka)
    if (!ctype_digit($nik) || strlen($nik) !== 16) {
        echo "<script>
            Swal.fire({
                title: 'NIK Tidak Valid',
                text: 'NIK harus berisi tepat 16 digit angka.',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            }).then(() => { window.history.back(); });
        </script>";
        exit;
    }

    // 2. Validasi Nomor Telepon (Minimal 10 angka)
    if (!ctype_digit($telp) || strlen($telp) < 10) {
        echo "<script>
            Swal.fire({
                title: 'Nomor Telepon Salah',
                text: 'Harap masukkan nomor WhatsApp yang valid (hanya angka).',
                icon: 'warning',
                confirmButtonColor: '#f59e0b'
            }).then(() => { window.history.back(); });
        </script>";
        exit;
    }

    // 3. Proses Cek & Simpan (Gunakan nama_tamu sebagai filter)
    $cek = mysqli_query($conn, "SELECT id_tamu FROM tamu WHERE nama_tamu = '$nama_session' LIMIT 1");

    if (mysqli_num_rows($cek) > 0) {
        // Jika data tamu sudah ada, lakukan UPDATE
        $query = "UPDATE tamu SET nik='$nik', no_telp='$telp', email='$email' WHERE nama_tamu='$nama_session'";
    } else {
        // Jika belum ada, lakukan INSERT
        $query = "INSERT INTO tamu (nik, nama_tamu, no_telp, email) VALUES ('$nik', '$nama_session', '$telp', '$email')";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>
            Swal.fire({
                title: 'Profil Diperbarui',
                text: 'Identitas Anda telah berhasil disinkronkan dengan sistem.',
                icon: 'success',
                confirmButtonColor: '#0f172a',
                confirmButtonText: 'Selesai'
            }).then(() => { window.location.href='profil.php'; });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                title: 'Gagal Menyimpan',
                text: '" . mysqli_error($conn) . "',
                icon: 'error'
            }).then(() => { window.history.back(); });
        </script>";
    }
}

echo '</body></html>';