<?php
session_start();

// Ambil Nama atau Role sebelum dihancurkan untuk pesan personal
$nama_user = isset($_SESSION['user']) ? $_SESSION['user'] : 'User';
$role_user = isset($_SESSION['role']) ? strtoupper($_SESSION['role']) : 'STAFF';

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session
session_destroy();

echo "
<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='UTF-8'>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <link href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap' rel='stylesheet'>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #0f172a; 
            margin: 0;
            height: 100vh;
        }
    </style>
</head>
<body>
    <script>
        Swal.fire({
            icon: 'success',
            title: '<span style=\"color: #0f172a; font-weight: 800; letter-spacing: 1px;\">SESI DIAKHIRI</span>',
            html: 'Terima kasih atas dedikasi Anda, <br><b style=\"color: #c5a059;\">$role_user ($nama_user)</b>.<br>Sistem telah diamankan.',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            background: '#ffffff',
            iconColor: '#c5a059',
            customClass: {
                popup: 'rounded-5 shadow-lg',
            },
            backdrop: `rgba(15, 23, 42, 0.95)`
        }).then(() => {
            window.location.href = 'login.php';
        });
    </script>
</body>
</html>
";
exit;
?>