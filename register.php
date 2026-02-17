<?php
include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_pilihan = $_POST['role'];

    // Ambil input tambahan khusus Tamu
    $nik     = isset($_POST['nik']) ? mysqli_real_escape_string($conn, $_POST['nik']) : '';
    $telepon = isset($_POST['telepon']) ? mysqli_real_escape_string($conn, $_POST['telepon']) : '';
    $alamat  = isset($_POST['alamat']) ? mysqli_real_escape_string($conn, $_POST['alamat']) : '';

    // LOGIKA VALIDASI ROLE:
    if ($role_pilihan == 'resepsionis') {
        $role = 'resepsionis';
        $status = '0'; // Butuh validasi admin
    } else {
        $role = 'tamu';
        $status = '1'; // Langsung aktif
    }

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username = '$user'");
    if (mysqli_num_rows($cek) > 0) {
        $error_msg = "Username sudah dipakai orang lain!";
    } else {
        // 1. Simpan ke Tabel USER (Untuk Login)
        $query_user = "INSERT INTO user (nama_lengkap, username, password, role, is_active) 
                       VALUES ('$nama', '$user', '$pass', '$role', '$status')";

        if (mysqli_query($conn, $query_user)) {
            // 2. KHUSUS TAMU: Langsung buatkan record di tabel TAMU agar bisa booking
            if ($role == 'tamu') {

                // Ganti no_hp menjadi no_telp sesuai gambar phpMyAdmin kamu
                mysqli_query($conn, "INSERT INTO tamu (nama_tamu, nik, alamat, no_telp) VALUES ('$nama', '$nik', '$alamat', '$telepon')");
            }
            $success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luminary | Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .reg-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .form-control,
        .form-select {
            background: #1e293b;
            border: 1px solid #334155;
            color: white;
            border-radius: 10px;
            padding: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #1e293b;
            color: white;
            border-color: #c5a059;
            box-shadow: none;
        }

        .btn-gold {
            background: #c5a059;
            color: #0f172a;
            font-weight: 800;
            border-radius: 10px;
            padding: 15px;
            transition: 0.3s;
            border: none;
        }

        .btn-gold:hover {
            background: #d4b477;
            transform: translateY(-2px);
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-size: 0.9rem;
        }

        #form-tamu-tambahan {
            transition: all 0.5s ease;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="reg-card">
                    <div class="text-center mb-4">
                        <h3 class="fw-800" style="color:#c5a059; letter-spacing: 2px;">JOIN LUMINARY</h3>
                        <p class="text-muted small">Mewujudkan pengalaman menginap berkelas</p>
                    </div>

                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger border-0 small py-2"><?= $error_msg; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Role Pendaftaran</label>
                            <select name="role" id="roleSelect" class="form-select" onchange="toggleTamuFields()">
                                <option value="tamu">Tamu</option>
                                <option value="resepsionis">Staff Resepsionis </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Nama Lengkap (Sesuai KTP)</label>
                            <input type="text"
                                name="nama_lengkap"
                                class="form-control"
                                placeholder="Contoh: Felicia Nurul"
                                oninput="this.value = this.value.replace(/[0-9]/g, '');"
                                required>
                            <small class="text-muted" style="font-size: 10px;">Hanya boleh huruf, tanpa angka.</small>
                        </div>
                        <div class="mb-3">
                            <label>Alamat Email</label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                placeholder="contoh@mail.com"
                                value="<?= isset($_POST['email']) ? $_POST['email'] : ''; ?>"
                                required>
                            <small class="text-muted" style="font-size: 10px;">Pastikan email aktif untuk konfirmasi booking.</small>
                        </div>

                        <div id="form-tamu-tambahan">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>NIK (16 Digit)</label>
                                    <input type="text"
                                        name="nik"
                                        id="nikInput"
                                        class="form-control"
                                        placeholder="Masukkan 16 digit NIK"
                                        maxlength="16"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                        required>
                                    <small id="nikHelp" class="text-muted" style="font-size: 10px;">Harus 16 angka</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>No. Telepon</label>
                                    <input type="text"
                                        name="telepon"
                                        id="telpInput"
                                        class="form-control"
                                        placeholder="Maks 13 digit"
                                        maxlength="13"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                        required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Alamat Lengkap</label>
                                <textarea name="alamat" id="alamatInput" class="form-control" rows="2" placeholder="Alamat saat ini" required></textarea>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Untuk login" required>
                        </div>

                        <div class="mb-4">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>

                        <button type="submit" name="register" class="btn btn-gold w-100 shadow">BUAT AKUN SEKARANG</button>

                        <div class="text-center mt-4">
                            <a href="login.php" class="text-decoration-none small text-muted">Sudah member? <span style="color:#c5a059">Login di sini</span></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk menyembunyikan/menampilkan form NIK jika role yang dipilih bukan Tamu
        function toggleTamuFields() {
            const role = document.getElementById('roleSelect').value;
            const tamuFields = document.getElementById('form-tamu-tambahan');
            const inputs = [
                document.getElementById('nikInput'),
                document.getElementById('telpInput'),
                document.getElementById('alamatInput')
            ];

            if (role === 'tamu') {
                tamuFields.style.display = 'block';
                inputs.forEach(input => input.required = true);
            } else {
                tamuFields.style.display = 'none';
                inputs.forEach(input => input.required = false);
            }
        }

        <?php if (isset($success)): ?>
            Swal.fire({
                icon: 'success',
                title: 'Registrasi Berhasil!',
                text: '<?= ($role == "resepsionis") ? "Akun Staff sedang menunggu verifikasi." : "Akun Tamu siap digunakan."; ?>',
                confirmButtonColor: '#c5a059'
            }).then(() => {
                window.location = 'login.php';
            });
        <?php endif; ?>
    </script>
</body>

</html>