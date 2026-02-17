<?php
session_start();
// Pastikan path include benar
include '../../../config/koneksi.php';
include '../../../layout/header.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

// Ambil data untuk Tabel
$query = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama_tamu ASC");

// Ambil data untuk Statistik Dashboard
$q_ready = mysqli_query($conn, "SELECT COUNT(*) as jml FROM kamar WHERE status = 'Tersedia'");
$ready = mysqli_fetch_assoc($q_ready)['jml'] ?? 0;
?>

<style>
    .fw-800 {
        font-weight: 800;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 25px !important;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
    }

    .hero-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 30px;
    }

    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
</style>

<div class="container-fluid animate__animated animate__fadeIn py-4">

    <div class="hero-gradient p-5 mb-5 shadow-lg text-white position-relative overflow-hidden">
        <div class="row align-items-center position-relative z-index-1">
            <div class="col-md-7">
                <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill fw-bold">EXECUTIVE DASHBOARD</span>
                <h1 class="display-5 fw-800 mb-2">Grand Luminary <span class="text-info">Management</span></h1>
                <p class="lead opacity-75">Pantau data tamu dan ketersediaan unit dalam satu kendali eksklusif.</p>
                <div class="mt-4 d-flex gap-2">
                    <a href="tambah.php" class="btn btn-info rounded-pill px-4 fw-bold shadow">
                        <i class="fas fa-user-plus me-2"></i> Tambah Tamu Baru
                    </a>
                    <a href="../reservasi/index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                        <i class="fas fa-list me-2"></i> Cek Reservasi
                    </a>
                </div>
            </div>
            <div class="col-md-5 d-none d-md-block text-end">
                <i class="fas fa-users-cog fa-10x opacity-10"></i>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card glass-card border-0 shadow-sm p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-4 rounded-4 me-4 text-primary">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1">DATABASE TAMU</h6>
                        <h3 class="fw-bold mb-0"><?= mysqli_num_rows($query); ?> <small class="h6 text-muted">Orang</small></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card glass-card border-0 shadow-sm p-3">
                <div class="card-body d-flex align-items-center text-center justify-content-center">
                    <div>
                        <h6 class="text-muted small mb-1">UNIT TERSEDIA SAAT INI</h6>
                        <h2 class="fw-800 text-primary mb-0"><?= $ready; ?> <small class="h5">Kamar</small></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card glass-card border-0 shadow-sm p-2">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-4 rounded-4 me-4 text-success">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small mb-1">SISTEM STATUS</h6>
                        <h3 class="fw-bold mb-0 text-success">Terproteksi</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h4 class="fw-800 text-dark"><i class="fas fa-table me-2 text-primary"></i>Rincian Database Pelanggan</h4>
    </div>
    <div class="card border-0 shadow-sm mb-5" style="border-radius: 25px; overflow: hidden;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4 py-3">NIK</th>
                            <th class="py-3">NAMA LENGKAP</th>
                            <th class="py-3">NO. TELEPON</th>
                            <th class="py-3 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><?= $row['nik']; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $row['nama_tamu']; ?></div>
                                    <small class="text-muted"><?= $row['email'] ?? '-'; ?></small>
                                </td>
                                <td><?= $row['no_telp']; ?></td>
                                <td class="text-center">
                                    <a href="detail_tamu.php?id=<?= $row['id_tamu']; ?>" class="btn btn-info btn-sm rounded-pill px-4 shadow-sm fw-bold">
                                        <i class="fa fa-eye me-1"></i> Lihat Profil
                                    </a>
                                    <a href="edit_tamu.php?id=<?= $row['id_tamu']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</a>
                                    <button onclick="konfirmasiHapus(<?= $row['id_tamu']; ?>, '<?= $row['nama_tamu']; ?>')" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalDetail<?= $row['id_tamu']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
                                        <div class="modal-header border-0 pt-4 px-4">
                                            <h5 class="fw-800 text-dark mb-0">Informasi Profil</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body px-4 pb-4">
                                            <div class="text-center mb-4">
                                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                                                    <i class="fas fa-id-card fa-2x text-primary"></i>
                                                </div>
                                                <h4 class="mt-3 fw-bold text-dark"><?= $row['nama_tamu']; ?></h4>
                                                <p class="text-muted small">ID Tamu: #<?= $row['id_tamu']; ?></p>
                                            </div>
                                            <div class="p-3 bg-light rounded-4">
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted small">NIK</div>
                                                    <div class="col-7 fw-bold text-dark"><?= $row['nik']; ?></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted small">Email</div>
                                                    <div class="col-7 fw-bold text-dark text-break"><?= $row['email'] ?? '-'; ?></div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted small">No. Telepon</div>
                                                    <div class="col-7 fw-bold text-dark"><?= $row['no_telp']; ?></div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-5 text-muted small">Alamat</div>
                                                    <div class="col-7 fw-bold text-dark small"><?= $row['alamat']; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pb-4 justify-content-center">
                                            <button type="button" class="btn btn-secondary rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card glass-card border-0 shadow-sm p-4 overflow-hidden position-relative" style="background: linear-gradient(to right, #ffffff, #f8fafc);">
                <div class="row align-items-center position-relative" style="z-index: 2;">
                    <div class="col-md-8">
                        <h4 class="fw-bold text-dark mb-1">Butuh Bantuan atau Layanan Khusus?</h4>
                        <p class="text-muted small">Layanan Concierge Grand Luminary siap melayani kebutuhan operasional Anda 24/7.</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-flex justify-content-md-end gap-3">
                            <a href="https://wa.me/6288223258270" target="_blank" class="btn btn-success rounded-pill px-4 py-2 shadow-sm border-0 fw-bold">
                                <i class="fab fa-whatsapp me-2"></i> WhatsApp Support
                            </a>
                            <a href="felisyanurulamalia@gmail.com" class="btn btn-dark rounded-pill px-4 py-2 shadow-sm fw-bold">
                                <i class="fas fa-envelope me-2"></i> Email Admin
                            </a>
                        </div>
                    </div>
                </div>
                <i class="fas fa-headset position-absolute end-0 top-50 translate-middle-y opacity-5" style="font-size: 150px; margin-right: -30px;"></i>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1 mb-5">
        <div class="col-md-4">
            <div class="d-flex align-items-center p-3 bg-white rounded-4 shadow-sm border border-light">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3 icon-shape">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div>
                    <small class="text-muted d-block small" style="font-size: 10px;">RESEPSIONIS</small>
                    <span class="fw-bold" style="font-size: 14px;">(021) 1234-5678</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center p-3 bg-white rounded-4 shadow-sm border border-light">
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle me-3 icon-shape">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <small class="text-muted d-block small" style="font-size: 10px;">LOKASI HOTEL</small>
                    <span class="fw-bold" style="font-size: 14px;">Lt. 5, Gedung Utama</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center p-3 bg-white rounded-4 shadow-sm border border-light">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3 icon-shape">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <small class="text-muted d-block small" style="font-size: 10px;">JAM KERJA</small>
                    <span class="fw-bold" style="font-size: 14px;">Aktif 24 Jam</span>
                </div>
            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiHapus(id, nama) {
        Swal.fire({
            title: 'Hapus Data Tamu?',
            html: "Profil <b>" + nama + "</b> akan dihapus permanen dari sistem!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-4 border-0 shadow-lg',
                confirmButton: 'rounded-pill px-4 py-2 fw-bold',
                cancelButton: 'rounded-pill px-4 py-2 fw-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus.php?id=' + id;
            }
        })
    }
</script>

<?php include '../../../layout/footer.php'; ?>