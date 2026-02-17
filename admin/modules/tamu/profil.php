<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

// 1. Deteksi Identitas dari Session
$user_logged = $_SESSION['user'];
$role_logged = $_SESSION['role'];

// 2. Query Fleksibel dengan Proteksi Error
if ($role_logged == 'admin' || $role_logged == 'resepsionis') {
    $query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$user_logged'");
    $data = mysqli_fetch_assoc($query);
    $display_name = $data['nama_lengkap'] ?? $user_logged;
    $sub_text = ($role_logged == 'admin') ? "Sovereign System Controller" : "Executive Front Office";
    $theme_color = "#0f172a"; // Navy Dark
    $accent_color = "#3b82f6"; // Blue
} else {
    // Cari di tabel tamu, jika tidak ada, beri nilai default agar tidak putih/error
    $query = mysqli_query($conn, "SELECT * FROM tamu WHERE nama_tamu = '$user_logged' OR nik = '$user_logged'");
    $data = mysqli_fetch_assoc($query);
    $display_name = $data['nama_tamu'] ?? $user_logged;
    $sub_text = "Loyalty Member: Elite Gold";
    $theme_color = "#b45309"; // Gold/Amber
    $accent_color = "#fbbf24";
}
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f1f5f9;
    }

    .card-profile {
        border-radius: 30px;
        border: none;
        transition: transform 0.3s ease;
    }

    .btn-save {
        background: #0f172a;
        color: white;
        border-radius: 15px;
        border: none;
        padding: 12px 30px;
    }

    .btn-save:hover {
        background: #1e293b;
        transform: translateY(-2px);
        color: white;
    }

    .form-control-mewah {
        border-radius: 15px;
        border: 1.5px solid #e2e8f0;
        padding: 13px 20px;
        transition: 0.3s;
    }

    .form-control-mewah:focus {
        background-color: #fff;
        border-color: #0f172a;
        box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.1);
    }

    .avatar-ring {
        padding: 5px;
        background: linear-gradient(45deg, #0f172a, <?= $theme_color ?>);
        border-radius: 50%;
    }
</style>

<div class="container-fluid py-5 animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card card-profile shadow-lg p-4 mb-4 text-center bg-white">
                <div class="d-flex justify-content-center mb-4">
                    <div class="avatar-ring shadow-lg">
                        <img src="https://ui-avatars.com/api/?name=<?= $user_logged; ?>&background=0f172a&color=fff&size=128&bold=true"
                            class="rounded-circle border border-4 border-white" width="130">
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= $display_name; ?></h3>
                <div class="mb-3">
                    <span class="badge px-4 py-2 rounded-pill" style="background: <?= $theme_color ?>; color: white; font-size: 11px; letter-spacing: 1px;">
                        <i class="fas fa-crown me-2"></i><?= strtoupper($role_logged); ?>
                    </span>
                </div>
                <p class="text-muted small mb-0 px-4"><?= $sub_text; ?></p>

                <hr class="my-4 opacity-10">

                <div class="d-flex justify-content-around">
                    <div class="text-center">
                        <h6 class="fw-bold mb-0 text-dark">Verified</h6>
                        <small class="text-success fw-bold"><i class="fas fa-check-circle"></i> ID Card</small>
                    </div>
                    <div class="text-center border-start ps-3">
                        <h6 class="fw-bold mb-0 text-dark">Status</h6>
                        <small class="text-primary fw-bold">Active Account</small>
                    </div>
                </div>
            </div>

            <div class="card card-profile shadow-sm p-4 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #334155 100%);">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3 me-3">
                        <i class="fas fa-gem text-warning"></i>
                    </div>
                    <h6 class="fw-bold mb-0">Grand Luminary Rewards</h6>
                </div>
                <p class="small opacity-75 mb-3">Nikmati fasilitas eksklusif dan diskon member di setiap reservasi Anda.</p>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px; background: rgba(255,255,255,0.1);">
                    <div class="progress-bar bg-warning" style="width: 75%"></div>
                </div>
                <small class="opacity-75">75% Menuju Member Platinum</small>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card card-profile shadow-lg border-0 bg-white">
                <div class="card-header bg-white border-0 pt-5 px-5">
                    <h4 class="fw-bold text-dark mb-0">Personal Settings</h4>
                    <p class="text-muted small">Kelola informasi identitas Anda untuk keamanan layanan.</p>
                </div>
                <div class="card-body p-5 pt-4">
                    <form action="proses_update_profil.php" method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="small fw-bold text-dark mb-2">USERNAME ID</label>
                                <input type="text" class="form-control form-control-mewah bg-light" value="<?= $user_logged; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-dark mb-2">NOMOR IDENTITAS (NIK)</label>
                                <input type="text" name="nik" class="form-control form-control-mewah"
                                    value="<?= $data['nik'] ?? ''; ?>"
                                    maxlength="16"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                    placeholder="Masukkan 16 digit NIK" required>
                                <small class="text-muted" style="font-size: 10px;">*Wajib 16 digit angka</small>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-dark mb-2">PHONE / WHATSAPP</label>
                                <input type="text" name="no_telp" class="form-control form-control-mewah"
                                    value="<?= $data['no_telp'] ?? ''; ?>"
                                    placeholder="08xxxxxxxx"
                                    maxlength="13"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                    required>
                                <small class="text-muted" style="font-size: 10px;">*Wajib angka (Max 13 digit)</small>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-dark mb-2">EMAIL ADDRESS</label>
                                <input type="email" name="email" class="form-control form-control-mewah"
                                    value="<?= $data['email'] ?? ''; ?>" placeholder="example@mail.com" required>
                            </div>
                            <div class="col-12 mt-5 text-end">
                                <button type="submit" name="save_profile" class="btn btn-save shadow-lg fw-bold">
                                    Update Profile <i class="fas fa-check ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">Last security check: <?= date('d M Y, H:i'); ?> • Grand Luminary Security System</small>
            </div>
        </div>
    </div>
</div>

<?php include '../../../layout/footer.php'; ?>