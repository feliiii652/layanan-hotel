<?php
session_start();
include '../config/koneksi.php';
include '../layout/header.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// Pastikan variabel role tersedia (sesuaikan dengan nama session kamu, misal 'role' atau 'level')
$role = $_SESSION['role'] ?? $_SESSION['level'] ?? 'Tamu';

// --- DATA KHUSUS ADMIN ---
if ($role == 'Admin') {
    $sql_tersedia = mysqli_query($conn, "SELECT id_kamar FROM kamar WHERE status = 'Tersedia'");
    $sql_terisi   = mysqli_query($conn, "SELECT id_kamar FROM kamar WHERE status = 'Terisi'");
    $sql_kotor    = mysqli_query($conn, "SELECT id_kamar FROM kamar WHERE status = 'Kotor'");

    $count_tersedia = mysqli_num_rows($sql_tersedia);
    $count_terisi   = mysqli_num_rows($sql_terisi);
    $count_kotor    = mysqli_num_rows($sql_kotor);
}
?>

<div class="container-fluid py-4 animate__animated animate__fadeIn">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="fw-bold" style="color: #0f172a;">Selamat Datang, <?= $_SESSION['user']; ?>!</h3>
            <p class="text-muted">
                <?= ($role == 'Admin') ? 'Inilah ringkasan operasional <b>Grand Luminary Hotel</b> hari ini.' : 'Senang melihat Anda kembali. Mau menginap di mana hari ini?'; ?>
            </p>
        </div>
    </div>

    <?php if ($role == 'Admin') : ?>
        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h6 class="fw-bold text-dark mb-4 text-uppercase tracking-wider" style="font-size: 12px;">Live Room Status</h6>
                    <div style="max-width: 250px; margin: auto;">
                        <canvas id="chartKamar"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-success border-4">
                            <small class="text-muted fw-bold d-block" style="font-size: 10px;">READY TO CHECK-IN</small>
                            <h2 class="fw-bold mb-0 text-success"><?= $count_tersedia; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-danger border-4">
                            <small class="text-muted fw-bold d-block" style="font-size: 10px;">OCCUPIED NOW</small>
                            <h2 class="fw-bold mb-0 text-danger"><?= $count_terisi; ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-start border-warning border-4">
                            <small class="text-muted fw-bold d-block" style="font-size: 10px;">NEEDS CLEANING</small>
                            <h2 class="fw-bold mb-0 text-warning"><?= $count_kotor; ?></h2>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mt-4" style="background: #eff6ff;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-robot text-primary fs-3 me-3"></i>
                        <div>
                            <h6 class="fw-bold text-primary mb-1">AI Assistant Suggestion</h6>
                            <p class="text-dark small mb-0">
                                Ada <b><?= $count_kotor; ?></b> kamar yang perlu segera dibersihkan agar kapasitas penjualan optimal.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else : ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-5 overflow-hidden mb-4" style="background: linear-gradient(45deg, #0f172a, #2563eb);">
                    <div class="card-body p-5 text-white">
                        <h2 class="fw-bold">Diskon Member 20%!</h2>
                        <p class="opacity-75">Gunakan kode promo <b>LUMINARYPROMO</b> untuk pesanan kamar Deluxe hari ini.</p>
                        <a href="modules/tamu/pesan_kamar.php" class="btn btn-light rounded-pill px-4 fw-bold">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-5 p-4 bg-white h-100">
                    <h6 class="fw-bold mb-3"><i class="fas fa-concierge-bell me-2 text-primary"></i>Layanan Cepat</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-3"><i class="fas fa-wifi me-2"></i> Password WiFi: <b>GrandLumi2026</b></li>
                        <li class="mb-3"><i class="fas fa-utensils me-2"></i> Breakfast: 06.00 - 10.00</li>
                        <li class="mb-3"><i class="fas fa-phone me-2"></i> Resepsionis: Dial 0</li>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($role == 'Admin') : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartKamar').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Terisi', 'Kotor'],
            datasets: [{
                data: [<?= $count_tersedia; ?>, <?= $count_terisi; ?>, <?= $count_kotor; ?>],
                backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 25 } }
            }
        }
    });
</script>
<?php endif; ?>

<?php include '../layout/footer.php'; ?>