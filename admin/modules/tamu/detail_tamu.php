<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

$id = $_GET['id'];

// 1. Ambil Data Profil
$query = mysqli_query($conn, "SELECT * FROM tamu WHERE id_tamu = '$id'");
$tamu = mysqli_fetch_assoc($query);

// 2. Cek apakah dia sedang Check-In sekarang (Perbaikan: nomor_kamar)
$cek_status = mysqli_query($conn, "SELECT r.*, k.nomor_kamar FROM reservasi r 
              JOIN kamar k ON r.id_kamar = k.id_kamar 
              WHERE r.id_tamu = '$id' AND r.status_reservasi = 'Check-In' LIMIT 1");
$sedang_nginep = mysqli_fetch_assoc($cek_status);

// 3. Ambil Semua Riwayat (Perbaikan: nomor_kamar)
$riwayat = mysqli_query($conn, "SELECT r.*, k.nomor_kamar, tk.nama_tipe FROM reservasi r 
           JOIN kamar k ON r.id_kamar = k.id_kamar 
           JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe 
           WHERE r.id_tamu = '$id' ORDER BY r.tgl_checkin DESC");
?>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <a href="index.php" class="btn btn-light shadow-sm rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary shadow rounded-pill px-4 fw-bold">
            <i class="fas fa-print me-2"></i> Cetak Laporan Resmi
        </button>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" id="printableArea">
        
        <div class="p-5 text-white" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="fw-800 mb-0">GRAND LUMINARY</h1>
                    <p class="opacity-75 mb-0">Luxury Hotel & Resort Residence</p>
                    <small class="opacity-50">Jl. KH. Wahid Hasyim No. 80, Cirebon, Jawa Barat</small>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <h4 class="fw-bold mb-1">LAPORAN PROFIL TAMU</h4>
                    <p class="mb-0 small opacity-75">Tanggal Cetak: <?= date('d F Y'); ?></p>
                </div>
            </div>
        </div>

        <div class="card-body p-5">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="p-3 border-start border-primary border-4 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase">Total Menginap</small>
                        <h3 class="fw-bold mb-0"><?= mysqli_num_rows($riwayat); ?> Kali</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border-start border-success border-4 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase">Status Saat Ini</small>
                        <h3 class="fw-bold mb-0 text-success"><?= $sedang_nginep ? 'Aktif' : 'Selesai'; ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border-start border-warning border-4 bg-light rounded-3">
                        <small class="text-muted d-block text-uppercase">Member Sejak</small>
                        <h3 class="fw-bold mb-0">2025</h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">DATA IDENTITAS</h5>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Nama Lengkap</label>
                        <span class="fw-bold h5 text-dark"><?= $tamu['nama_tamu']; ?></span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Nomor Identitas (NIK)</label>
                        <span class="fw-bold"><?= $tamu['nik']; ?></span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Email & Kontak</label>
                        <span class="fw-bold"><?= $tamu['email'] ?? '-'; ?> / <?= $tamu['no_telp']; ?></span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Alamat Korespondensi</label>
                        <p class="fw-bold small"><?= $tamu['alamat']; ?></p>
                    </div>
                </div>

                <div class="col-md-8">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">LOG RIWAYAT RESERVASI</h5>
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr class="small">
                                <th>Periode Menginap</th>
                                <th>Unit Kamar</th>
                                <th class="text-end">Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($h = mysqli_fetch_assoc($riwayat)): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= date('d/m/Y', strtotime($h['tgl_checkin'])); ?></div>
                                    <small class="text-muted">s/d <?= date('d/m/Y', strtotime($h['tgl_checkout'])); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-outline-primary text-primary border border-primary px-3 rounded-pill">
                                        Room <?= $h['nomor_kamar']; ?> - <?= $h['nama_tipe']; ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-dark">
                                    Rp <?= number_format($h['total_bayar'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row mt-5 d-none d-print-flex justify-content-end">
                <div class="col-4 text-center">
                    <p class="mb-5">Cirebon, <?= date('d M Y'); ?><br>Manager Operasional,</p>
                    <br>
                    <h6 class="fw-bold text-decoration-underline">( ____________________ )</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling biar estetik */
    .fw-800 { font-weight: 800; }
    .rounded-4 { border-radius: 1.5rem !important; }
    
    @media print {
        body { background: white !important; }
        .d-print-none { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .p-5 { padding: 2rem !important; }
        .table-dark { background-color: #000 !important; color: #fff !important; }
        /* Paksa background muncul di PDF */
        header, .table-dark th { -webkit-print-color-adjust: exact; }
    }
</style>
<?php include '../../../layout/footer.php'; ?>