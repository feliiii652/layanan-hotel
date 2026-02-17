<?php
session_start();
include '../../../config/koneksi.php';

// Bagian ini wajib ada agar SweetAlert bisa tampil tanpa layar putih polos
echo '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: "Plus Jakarta Sans", sans-serif; 
            background-color: #f8fafc; 
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
    </style>
</head>
<body>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Menangkap data dari form dan melindunginya dari SQL Injection
    $nik       = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_tamu = mysqli_real_escape_string($conn, $_POST['nama_tamu']);
    $no_telp   = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']); // PERBAIKAN: Menambahkan kolom alamat

    // --- VALIDASI PREMIUM ---

    // 1. Cek apakah NIK hanya angka dan tepat 16 digit
    if (!ctype_digit($nik) || strlen($nik) !== 16) {
        $title = 'NIK Tidak Valid';
        $text  = 'NIK harus berisi tepat 16 digit angka.';
        $icon  = 'error';
        $redirect = 'window.history.back()';
    }
    // 2. Cek apakah No Telp hanya angka dan panjangnya masuk akal (10-13 digit)
    else if (!ctype_digit($no_telp) || strlen($no_telp) < 10 || strlen($no_telp) > 13) {
        $title = 'No. Telepon Salah';
        $text  = 'Pastikan nomor telepon hanya angka (10-13 digit).';
        $icon  = 'error';
        $redirect = 'window.history.back()';
    }
    // 3. Jika validasi lolos, lanjutkan cek duplikat dan simpan
    else {
        $cek_nik = mysqli_query($conn, "SELECT nik FROM tamu WHERE nik = '$nik'");
        if (mysqli_num_rows($cek_nik) > 0) {
            $title = 'Data Duplikat';
            $text  = 'NIK ini sudah terdaftar di sistem Grand Luminary.';
            $icon  = 'warning';
            $redirect = 'window.history.back()';
        } else {
            // PERBAIKAN: Menambahkan kolom 'alamat' ke dalam Query INSERT
            $email = mysqli_real_escape_string($conn, $_POST['email']);

            // Update query INSERT-nya biar email ikut kesimpen
            $query = "INSERT INTO tamu (nama_tamu, nik, alamat, no_telp, email) 
          VALUES ('$nama', '$nik', '$alamat', '$telepon', '$email')";

            if (mysqli_query($conn, $query)) {
                $title = 'Registrasi Berhasil';
                $text  = 'Profil tamu ' . $nama_tamu . ' telah tersimpan dengan aman.';
                $icon  = 'success';
                $redirect = "window.location.href = 'index.php'";
            } else {
                $title = 'Gagal Simpan';
                $text  = 'Terjadi kesalahan sistem: ' . mysqli_error($conn);
                $icon  = 'error';
                $redirect = 'window.history.back()';
            }
        }
    }

    // Eksekusi SweetAlert Mewah
    echo "<script>
        Swal.fire({
            title: '$title',
            text: '$text',
            icon: '$icon',
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Lanjutkan',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            }
        }).then(() => { $redirect; });
    </script>";
} else {
    header("Location: index.php");
}

echo '</body></html>';
