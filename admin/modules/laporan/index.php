<?php
session_start();
include '../../../config/koneksi.php';

// Proteksi Admin
if ($_SESSION['role'] != 'admin') {
    header("Location: ../../../index.php");
    exit;
}

include '../../../layout/header.php';

// --- 1. AMBIL DATA RINGKASAN ---
$income_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM reservasi WHERE status_bayar = 'Lunas' AND DATE(tgl_checkin) = CURDATE()"))['total'] ?? 0;
$total_income = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM reservasi WHERE status_bayar = 'Lunas'"))['total'] ?? 0;
$total_booking = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM reservasi"));

// --- 2. AMBIL DATA UNTUK GRAFIK (7 Hari Terakhir) ---
$chart_query = mysqli_query($conn, "
    SELECT 
        DATE(tgl_checkin) as tanggal, 
        SUM(total_bayar) as total 
    FROM reservasi 
    WHERE status_bayar = 'Lunas' 
    GROUP BY DATE(tgl_checkin) 
    ORDER BY DATE(tgl_checkin) ASC 
    LIMIT 7
");

$labels = [];
$data_pendapatan = [];

while ($row_chart = mysqli_fetch_assoc($chart_query)) {
    $labels[] = date('d M', strtotime($row_chart['tanggal']));
    $data_pendapatan[] = (int)$row_chart['total'];
}

$json_labels = json_encode($labels);
$json_data = json_encode($data_pendapatan);

// --- 3. QUERY DATA TABEL DETAIL ---

// Query untuk menarik Detail Transaksi Terbaru
$query = mysqli_query($conn, "SELECT r.*, t.nama_tamu, tk.nama_tipe 
                              FROM reservasi r 
                              LEFT JOIN tamu t ON r.id_tamu = t.id_tamu 
                              LEFT JOIN kamar k ON r.id_kamar = k.id_kamar 
                              LEFT JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe 
                              ORDER BY r.id_reservasi DESC LIMIT 5");
?>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">Laporan Keuangan & Reservasi</h4>
            <p class="text-muted small mb-0">Laporan data transaksi hotel secara real-time</p>
        </div>
        <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100">
                <div class="d-flex align-items-center mb-3 text-primary">
                    <div class="p-3 bg-primary bg-opacity-10 rounded-3 me-3">
                        <i class="fas fa-money-bill-wave fa-lg"></i>
                    </div>
                    <small class="fw-bold text-uppercase">Pendapatan Hari Ini</small>
                </div>
                <h3 class="fw-bold mb-0">Rp <?= number_format($income_today, 0, ',', '.'); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100">
                <div class="d-flex align-items-center mb-3 text-success">
                    <div class="p-3 bg-success bg-opacity-10 rounded-3 me-3">
                        <i class="fas fa-vault fa-lg"></i>
                    </div>
                    <small class="fw-bold text-uppercase">Total Pendapatan</small>
                </div>
                <h3 class="fw-bold mb-0">Rp <?= number_format($total_income, 0, ',', '.'); ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 bg-white rounded-4 h-100">
                <div class="d-flex align-items-center mb-3 text-info">
                    <div class="p-3 bg-info bg-opacity-10 rounded-3 me-3">
                        <i class="fas fa-clipboard-list fa-lg"></i>
                    </div>
                    <small class="fw-bold text-uppercase">Total Transaksi</small>
                </div>
                <h3 class="fw-bold mb-0"><?= $total_booking; ?> <span class="small fw-normal text-muted">Booking</span></h3>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Pendapatan (Real Data)</h6>
                <div style="height: 300px; position: relative;">
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-0">
                    <h6 class="fw-bold mb-0">Detail Transaksi Terbaru</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">TANGGAL</th>
                                <th>KODE BOOKING</th>
                                <th>NAMA TAMU</th>
                                <th>UNIT KAMAR</th>
                                <th>TOTAL BAYAR</th>
                                <th>METODE</th>
                                <th class="text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($query) > 0) : ?>
                                <?php while ($row = mysqli_fetch_assoc($query)) :
                                    $status = $row['status_bayar'];
                                    $badge = ($status == 'Lunas') ? 'success' : (($status == 'Pending') ? 'warning' : 'info');
                                ?>
                                    <tr>
                                        <td class="ps-4 small"><?= date('d/m/Y', strtotime($row['tgl_checkin'])); ?></td>
                                        <td class="fw-bold small text-dark">#<?= $row['kode_booking'] ?? 'RES-' . $row['id_reservasi']; ?></td>
                                        <td class="small"><?= $row['nama_tamu']; ?></td>
                                        <td class="small"><?= $row['nama_tipe']; ?></td>
                                        <td class="fw-bold text-primary small">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                        <td><span class="small badge bg-light text-dark"><?= $row['metode_bayar'] ?? '-'; ?></span></td>
                                        <td class="text-center">
                                            <span class="badge bg-<?= $badge; ?> bg-opacity-10 text-<?= $badge; ?> rounded-pill px-3 py-2">
                                                <?= strtoupper($status); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted small">Belum ada data transaksi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('incomeChart').getContext('2d');

    // Data Dinamis dari PHP
    const labels = <?= $json_labels; ?>;
    const dataPendapatan = <?= $json_data; ?>;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.length ? labels : ['No Data'],
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: dataPendapatan.length ? dataPendapatan : [0],
                backgroundColor: '#0d6efd',
                borderRadius: 10,
                barThickness: 25
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    grid: {
                        display: true,
                        color: '#f1f5f9',
                        drawBorder: false
                    },
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<?php include '../../../layout/footer.php'; ?>