<?php
// WAJIB: Tambahkan ini di baris paling atas agar $_SESSION terbaca
session_start();

// Cek Keamanan: Jika belum login, tendang ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

include '../../../config/koneksi.php';
include '../../../layout/header.php';
?>

<div class="container-fluid animate__animated animate__fadeIn py-4">
    <div class="mb-4">
        <h3 class="fw-800 text-dark">Laporan Riwayat</h3>
        <p class="text-muted small">Daftar seluruh tamu yang telah menyelesaikan kunjungan di Grand Luminary.</p>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
        <div class="card-header bg-white p-4 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-secondary mb-0">
                    <i class="fas fa-history me-2 text-primary"></i>Riwayat Check-Out
                </h5>
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="fas fa-print me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4 py-3">NAMA TAMU</th>
                            <th class="py-3">UNIT KAMAR</th>
                            <th class="py-3">TGL CHECK-IN</th>
                            <th class="py-3">TGL CHECK-OUT</th>
                            <th class="py-3">TOTAL BAYAR</th>
                            <th class="py-3 pe-4 text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Memanggil data tamu yang sudah berstatus Check-Out

                        // Query yang sudah diperbaiki agar urutan selalu yang paling baru
                        $query = mysqli_query($conn, "SELECT r.*, t.nama_tamu, k.nomor_kamar 
                              FROM reservasi r 
                              JOIN tamu t ON r.id_tamu = t.id_tamu 
                              JOIN kamar k ON r.id_kamar = k.id_kamar 
                              WHERE r.status_reservasi = 'Check-Out' 
                              ORDER BY r.id_reservasi DESC");

                        if (mysqli_num_rows($query) == 0) {
                            echo "<tr><td colspan='6' class='text-center py-5 text-muted'>Belum ada riwayat tamu yang keluar.</td></tr>";
                        }

                        while ($r = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><?= $r['nama_tamu']; ?></td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                                        <i class="fas fa-door-open me-1"></i> Kamar <?= $r['nomor_kamar']; ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($r['tgl_checkin'])); ?></td>
                                <td><?= date('d M Y', strtotime($r['tgl_checkout'])); ?></td>
                                <td class="fw-bold text-success">
                                    Rp <?= number_format($r['total_bayar'], 0, ',', '.'); ?>
                                </td>
                                <td class="pe-4 text-center">
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i> SELESAI
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 {
        font-weight: 800;
    }

    .table thead th {
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .table tbody td {
        font-size: 14px;
        color: #475569;
    }
</style>

<?php include '../../../layout/footer.php'; ?>