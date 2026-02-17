<?php
session_start();

// Gembok Keamanan
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

// --- LOGIKA PEMISAH DATA (RBAC) ---
// Tetap menjaga semua variabel asli kamu agar tidak ada fungsi yang rusak
$role = $_SESSION['role'];
$user_logged = $_SESSION['user'];

if ($role == 'tamu') {
    // Statistik khusus tamu
    $total_kamar_ready = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kamar WHERE status = 'Tersedia'"));
    $query_tamu = mysqli_query($conn, "SELECT id_tamu FROM tamu WHERE nama_tamu = '$user_logged' LIMIT 1");
    $data_tamu = mysqli_fetch_assoc($query_tamu);
    $id_tamu = $data_tamu['id_tamu'] ?? 0;

    $my_booking = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM reservasi WHERE id_tamu = '$id_tamu'"));
    $total_tipe  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tipe_kamar"));
} else {
    // Statistik untuk Admin & Resepsionis (Full Data)
    $total_kamar = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kamar"));
    $kamar_ready = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kamar WHERE status = 'Tersedia'"));
    $total_tamu  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu"));
    $total_tipe  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tipe_kamar"));

    // Statistik User Pending (Hanya untuk Admin)
    $user_pending = 0;
    if ($role == 'admin') {
        $user_pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user WHERE is_active = '0'"));
    }
}

include 'layout/header.php';
?>

<style>
    /* Menggabungkan semua style premium kamu */
    .dashboard-tamu {
        background: #f1f5f9;
        min-height: 100vh;
    }

    .hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 40px;
        padding: 80px 60px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .hero-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(197, 160, 89, 0.1);
        filter: blur(100px);
        border-radius: 50%;
    }

    .btn-reserve {
        background: #c5a059;
        color: #000;
        font-weight: 800;
        letter-spacing: 1px;
        padding: 16px 40px;
        border-radius: 18px;
        transition: 0.4s;
        border: none;
        text-transform: uppercase;
        font-size: 14px;
    }

    .btn-reserve:hover {
        background: #e2c08d;
        transform: scale(1.05);
        box-shadow: 0 15px 30px rgba(197, 160, 89, 0.3);
        color: #000;
    }

    .card-luxury {
        background: #ffffff;
        border-radius: 25px;
        border: none;
        transition: 0.3s;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
    }

    .card-luxury:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        background: #f8fafc;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        color: #c5a059;
    }

    .transition-hover {
        transition: 0.3s;
    }

    .transition-hover:hover {
        transform: translateY(-5px);
    }
</style>

<div class="container-fluid py-4 animate__animated animate__fadeIn">

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <?php if ($role == 'tamu') : ?>
                <h3 class="fw-bold mb-1 text-dark">Layanan Eksklusif Tamu</h3>
                <p class="text-muted small">Selamat datang kembali, <strong><?= $user_logged; ?></strong>.</p>
            <?php else : ?>
                <h3 class="fw-bold mb-1 text-dark">Dashboard Operasional</h3>
                <p class="text-muted small">Halo <strong><?= $user_logged; ?></strong>, berikut ringkasan hotel hari ini.</p>
            <?php endif; ?>
        </div>

        <?php if ($role == 'admin' && $user_pending > 0) : ?>
            <a href="admin/modules/user/approval.php" class="text-decoration-none">
                <div class="alert alert-warning border-0 shadow-sm mb-0 animate__animated animate__pulse animate__infinite">
                    <i class="fas fa-user-shield me-2"></i> <strong><?= $user_pending; ?></strong> Staff Menunggu Validasi!
                </div>
            </a>
        <?php endif; ?>
    </div>

    <?php if ($role == 'tamu') : ?>
        <div class="hero-banner shadow-sm mb-4" data-aos="fade-up">
            <div class="card border-0 shadow-sm rounded-5 text-white overflow-hidden"
                style="background: linear-gradient(45deg, #0f172a, #1e293b); min-height: 180px; max-height: 220px;">
                <div class="row align-items-center g-0">
                    <div class="col-md-8 py-3 ps-5">
                        <span class="badge bg-warning text-dark mb-2 fw-bold small" style="font-size: 0.7rem;">
                            <i class="fas fa-percentage me-1"></i> SPECIAL PROMO
                        </span>
                        <h3 class="fw-bold" style="font-size: 1.5rem; color: #0f172a;">Selamat Datang di</h3>
                        <h2 class="fw-bold text-warning mb-3" style="font-size: 2rem;">Grand Luminary</h2>

                        <div class="d-flex align-items-center gap-2">
                            <a href="admin/modules/tamu/booking.php" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold shadow-sm hover-scale">
                                Booking Sekarang
                            </a>
                            <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold hover-scale"
                                style="border-width: 2px;" data-bs-toggle="modal" data-bs-target="#modalPromo">
                                <i class="fas fa-tags me-1"></i> Lihat Promo
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4 text-center d-none d-md-block">
                        <img src="assets/img/hero_tamu.png"
                            style="max-height: 150px; width: auto; object-fit: contain; margin-top: 5px;"
                            class="img-fluid animate__animated animate__fadeInRight"
                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/3009/3009489.png'">
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <style>
        /* Efek halus saat tombol disentuh */
        .hover-scale {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-scale:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        }
    </style>

    <div class="row g-4 mb-4">
        <?php if ($role !== 'tamu') : ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 transition-hover">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stats-icon bg-primary bg-opacity-10 rounded-3 text-primary me-3 p-2"><i class="fas fa-door-open fa-lg"></i></div>
                        <small class="text-muted fw-bold">TOTAL UNIT</small>
                    </div>
                    <h2 class="fw-bold mb-0"><?= $total_kamar; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 transition-hover">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stats-icon bg-success bg-opacity-10 rounded-3 text-success me-3 p-2"><i class="fas fa-check-circle fa-lg"></i></div>
                        <small class="text-muted fw-bold">SIAP SEWA</small>
                    </div>
                    <h2 class="fw-bold mb-0 text-success"><?= $kamar_ready; ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 transition-hover">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stats-icon bg-info bg-opacity-10 rounded-3 text-info me-3 p-2"><i class="fas fa-user-friends fa-lg"></i></div>
                        <small class="text-muted fw-bold">TOTAL TAMU</small>
                    </div>
                    <h2 class="fw-bold mb-0"><?= $total_tamu; ?></h2>
                </div>
            </div>
        <?php else : ?>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 transition-hover">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stats-icon bg-warning bg-opacity-10 rounded-3 text-warning me-3 p-2"><i class="fas fa-star fa-lg"></i></div>
                        <small class="text-muted fw-bold">STATUS</small>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Elite Member</h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 transition-hover">
                    <div class="d-flex align-items-center mb-3">
                        <div class="stats-icon bg-primary bg-opacity-10 rounded-3 text-primary me-3 p-2"><i class="fas fa-calendar-check fa-lg"></i></div>
                        <small class="text-muted fw-bold">BOOKING SAYA</small>
                    </div>
                    <h2 class="fw-bold mb-0"><?= $my_booking; ?></h2>
                </div>
            </div>
        <?php endif; ?>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100 transition-hover">
                <div class="d-flex align-items-center mb-3">
                    <div class="stats-icon bg-dark bg-opacity-10 rounded-3 text-dark me-3 p-2"><i class="fas fa-tags fa-lg"></i></div>
                    <small class="text-muted fw-bold">TIPE KAMAR</small>
                </div>
                <h2 class="fw-bold mb-0"><?= $total_tipe; ?></h2>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <?php if ($role !== 'tamu') : ?>
                <div class="card border-0 shadow-sm p-4 rounded-4 h-100 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-th-large me-2 text-primary"></i>Status Kamar</h5>
                        <div class="small">
                            <span class="me-2"><i class="fas fa-circle text-success small"></i> Ready</span>
                            <span class="me-2"><i class="fas fa-circle text-danger small"></i> Occupied</span>
                        </div>
                    </div>
                    <div class="row g-3">
                        <?php
                        $rooms = mysqli_query($conn, "SELECT * FROM kamar ORDER BY nomor_kamar ASC");
                        while ($r = mysqli_fetch_assoc($rooms)) :
                            $st = $r['status'];
                            $bg = ($st == 'Tersedia') ? 'success' : (($st == 'Terisi') ? 'danger' : 'warning');
                        ?>
                            <div class="col-md-3 col-6 text-center">
                                <div class="p-3 border rounded-4 bg-<?= $bg; ?> bg-opacity-10 border-<?= $bg; ?> transition-hover">
                                    <i class="fas fa-bed fa-2x text-<?= $bg; ?> mb-2"></i>
                                    <div class="fw-bold text-<?= $bg; ?> small"><?= $r['nomor_kamar']; ?></div>
                                    <small class="text-muted text-uppercase" style="font-size: 8px;"><?= $st; ?></small>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php else : ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card card-luxury p-4 h-100">
                            <div class="icon-box"><i class="fas fa-history fa-2x"></i></div>
                            <h5 class="fw-bold">Riwayat Pesanan</h5>
                            <p class="text-muted small">Cek detail kunjungan Anda sebelumnya dan invoice.</p>
                            <a href="admin/modules/tamu/riwayat.php" class="text-dark fw-bold small text-decoration-none mt-auto">Lihat Detail <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-luxury p-4 h-100">
                            <div class="icon-box"><i class="fas fa-user-shield fa-2x"></i></div>
                            <h5 class="fw-bold">Keamanan Profil</h5>
                            <p class="text-muted small">Kelola data identitas dan NIK Anda agar tetap aman.</p>
                            <a href="admin/modules/tamu/profil.php" class="text-dark fw-bold small text-decoration-none mt-auto">Update Profil <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100 bg-white">
                <?php if ($role !== 'tamu') : ?>
                    <h5 class="fw-bold mb-4">Aktivitas Tamu Terakhir</h5>
                    <div class="list-group list-group-flush mb-4">
                        <?php
                        $tamu = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id_tamu DESC LIMIT 5");
                        while ($t = mysqli_fetch_assoc($tamu)) :
                        ?>
                            <div class="list-group-item px-0 border-0 mb-3 d-flex align-items-center">
                                <div class="bg-light rounded-circle p-2 me-3"><i class="fas fa-user text-secondary"></i></div>
                                <div>
                                    <div class="fw-bold small text-dark"><?= $t['nama_tamu']; ?></div>
                                    <small class="text-muted" style="font-size: 10px;">NIK: <?= substr($t['nik'], 0, 8); ?>****</small>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <a href="admin/modules/tamu/index.php" class="btn btn-outline-primary btn-sm w-100 rounded-pill py-2">Lihat Direktori Tamu</a>
                <?php else : ?>
                    <h5 class="fw-bold mb-4 text-dark">Layanan Fasilitas</h5>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item px-0 border-0 mb-3 bg-light rounded-4 p-3 d-flex align-items-center">
                            <i class="fas fa-swimming-pool text-primary me-3 fa-lg"></i>
                            <div class="small fw-bold">Infinity Pool & Lounge</div>
                        </div>
                        <div class="list-group-item px-0 border-0 mb-3 bg-light rounded-4 p-3 d-flex align-items-center">
                            <i class="fas fa-spa text-success me-3 fa-lg"></i>
                            <div class="small fw-bold">Wellness Spa</div>
                        </div>
                    </div>
                   
                <?php endif; ?>

            </div>
        </div>
    </div>

    <?php if (strtolower($role) == 'admin' || strtolower($role) == 'resepsionis') : ?>
        <div class="row g-4 pb-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <h6 class="fw-bold mb-4 text-dark"><?= ($role == 'admin') ? 'Tingkat Hunian Tahunan' : 'Statistik Kunjungan'; ?></h6>
                    <div style="position: relative; height: 280px;">
                        <canvas id="hotelChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 p-4 h-100 text-white"
                    style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1px solid rgba(255,255,255,0.05) !important;">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0" style="color: #94a3b8; letter-spacing: 1px;">TARGET CAPAIAN</h6>
                        <i class="fas fa-chart-line text-primary"></i>
                    </div>

                    <div class="mb-4 text-center py-3">
                        <small class="d-block mb-1" style="color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 10px;">Occupancy Rate</small>
                        <h1 class="fw-bold display-4 mb-0" style="color: #3b82f6;">82<span style="font-size: 1.5rem;">%</span></h1>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between small mb-2">
                            <span style="color: #94a3b8;">Efisiensi Layanan</span>
                            <span class="fw-bold" style="color: #3b82f6;">8.2 / 10</span>
                        </div>
                        <div class="progress shadow-sm" style="height: 8px; background: rgba(59, 130, 246, 0.1); border-radius: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                style="width: 82%; background: linear-gradient(to right, #3b82f6, #60a5fa); border-radius: 10px;"></div>
                        </div>
                    </div>

                    <div class="mt-auto d-flex align-items-center justify-content-between p-3 rounded-4"
                        style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                        <div class="d-flex align-items-center">
                            <div class="p-2 bg-success rounded-circle me-2 shadow-sm" style="width: 8px; height: 8px;"></div>
                            <small class="fw-bold" style="color: #cbd5e1;">Status Sistem</small>
                        </div>
                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                            <i class="fas fa-shield-alt me-1"></i> Terenkripsi
                        </span>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('hotelChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
            datasets: [{
                label: 'Hunian',
                data: [45, 60, 55, 80, 75, 90],
                borderColor: '<?= ($role == "tamu") ? "#f59e0b" : "#3b82f6"; ?>',
                backgroundColor: '<?= ($role == "tamu") ? "rgba(245, 158, 11, 0.1)" : "rgba(59, 130, 246, 0.1)"; ?>',
                fill: true,
                tension: 0.4,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
<div class="modal fade" id="modalPromo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="modal-header border-0 bg-dark text-white p-4">
                <div class="text-center w-100">
                    <h5 class="fw-bold mb-0">PROMO EKSKLUSIF HARI INI</h5>
                    <small class="opacity-75">Gunakan kode untuk mendapatkan potongan harga</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning p-4 text-center d-flex align-items-center justify-content-center" style="width: 100px; min-height: 100px;">
                            <h3 class="fw-bold mb-0 text-dark">20%</h3>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold mb-1">Diskon Member Baru</h6>
                            <p class="text-muted small mb-2">Potongan harga untuk booking pertama Anda.</p>
                            <span class="badge bg-light text-primary border border-primary border-dashed px-3 py-2 fw-bold">KODE: NEWGUEST20</span>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary p-4 text-center text-white d-flex align-items-center justify-content-center" style="width: 100px; min-height: 100px;">
                            <h3 class="fw-bold mb-0">15%</h3>
                        </div>
                        <div class="p-3">
                            <h6 class="fw-bold mb-1">Weekend Staycation</h6>
                            <p class="text-muted small mb-2">Khusus reservasi pada hari Sabtu & Minggu.</p>
                            <span class="badge bg-light text-primary border border-primary border-dashed px-3 py-2 fw-bold">KODE: WEEKENDSERU</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light pt-0 justify-content-center pb-4">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Style tambahan untuk kode promo agar terlihat seperti kupon */
    .border-dashed {
        border-style: dashed !important;
        letter-spacing: 1px;
    }

    .modal-content.rounded-5 {
        border-radius: 1.5rem !important;
    }
</style>

<?php include 'layout/footer.php'; ?>