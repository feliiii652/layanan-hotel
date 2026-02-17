<?php
session_start();
include 'config/koneksi.php';

// Proteksi: Jika sudah login, langsung lempar ke index
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

// Inisialisasi variabel pesan
$error_type = "";

// Logika Login
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Kita panggil tabel 'user' (Tanpa S) sesuai perbaikan kita di database
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);

        // 1. CEK APAKAH AKUN SUDAH AKTIF (FITUR APPROVAL)
        if ($data['is_active'] == '0') {
            $error_type = 'pending';
            $error = true;
        } 
        // 2. CEK PASSWORD (MENGGUNAKAN HASH)
        else if (password_verify($password, $data['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama_user'] = $data['nama_lengkap'];
            $_SESSION['user'] = $data['username'];
            $_SESSION['nama_asli'] = $data['nama_lengkap']; // Simpen nama lengkapnya juga
            $_SESSION['role'] = $data['role'];

            header("Location: index.php");
            exit;
        } else {
            $error_type = 'wrong_password';
            $error = true;
        }
    } else {
        $error_type = 'not_found';
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luminary | Luxury Login Experience</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-gold: #c5a059;
            --dark-royal: #0f172a;
            --glass-bg: rgba(255, 255, 255, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.7) 100%);
            z-index: 1;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 35px;
            padding: 3.5rem 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            color: white;
            text-align: center;
        }

        .hotel-brand {
            font-family: 'Cinzel', serif;
            font-size: 32px;
            color: var(--primary-gold);
            letter-spacing: 4px;
            margin-bottom: 5px;
        }

        .tagline {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: rgba(255,255,255,0.6);
            margin-bottom: 40px;
        }

        .form-floating > .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 15px;
        }

        .form-floating > label { color: rgba(255,255,255,0.5); }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-gold);
            box-shadow: none;
            color: white;
        }

        .btn-luxury {
            background: var(--primary-gold);
            color: var(--dark-royal);
            border: none;
            padding: 16px;
            border-radius: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.4s;
            margin-top: 15px;
        }

        .btn-luxury:hover {
            background: #d4b477;
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.3);
        }

        .input-group-text {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-left: none;
            color: var(--primary-gold);
            border-radius: 0 15px 15px 0;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-wrapper animate__animated animate__fadeInDown">
    <div class="login-card">
        <div class="hotel-brand">GRAND LUMINARY</div>
        <div class="tagline">The Art of High Living</div>

        <form action="" method="POST" id="mainForm">
            <div class="form-floating mb-3 text-start">
                <input type="text" name="username" class="form-control" id="userInput" placeholder="Username" required>
                <label for="userInput"><i class="fas fa-user-crown me-2"></i>Username</label>
            </div>

            <div class="input-group mb-4">
                <div class="form-floating flex-grow-1 text-start">
                    <input type="password" name="password" class="form-control" id="passInput" placeholder="Password" style="border-top-right-radius: 0; border-bottom-right-radius: 0;" required>
                    <label for="passInput"><i class="fas fa-key-skeleton me-2"></i>Password</label>
                </div>
                <span class="input-group-text" onclick="toggleView()">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </span>
            </div>

            <button type="submit" name="login" class="btn btn-luxury w-100" id="btnSubmit">
                <span id="txtBtn">Authenticate</span>
            </button>
        </form>

        <div class="mt-4">
            <p class="small mb-0 text-muted">Belum punya akun? 
                <a href="register.php" class="text-decoration-none" style="color: var(--primary-gold);">Create Member Account</a>
            </p>
        </div>

        <div class="footer-credit mt-4 pt-3 border-top border-secondary">
            © 2026 Crafted with Excellence by <br>
            <span style="color: white; font-weight: 600;"></span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleView() {
        const pInput = document.getElementById('passInput');
        const icon = document.getElementById('eyeIcon');
        if(pInput.type === 'password') {
            pInput.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pInput.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // SweetAlert Feedback
    <?php if (isset($error)) : ?>
        let title = 'Access Denied';
        let msg = 'The credentials provided do not match our records.';
        let icon = 'error';

        <?php if($error_type == 'pending'): ?>
            title = 'Account Pending';
            msg = 'Your staff account is waiting for approval from Felicia.';
            icon = 'info';
        <?php elseif($error_type == 'not_found'): ?>
            msg = 'Username not registered in our luxury system.';
        <?php endif; ?>

        Swal.fire({
            icon: icon,
            title: title,
            text: msg,
            background: '#0f172a',
            color: '#fff',
            confirmButtonColor: '#c5a059'
        });
    <?php endif; ?>
</script>

</body>
</html>