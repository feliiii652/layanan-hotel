<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}
include '../../../config/koneksi.php';
include '../../../layout/header.php';
?>

<style>
    .card-tipe {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none !important;
        border-radius: 25px !important;
    }

    .card-tipe:hover {
        transform: translateY(-12px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }

    .header-lux {
        background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
        padding: 30px;
    }

    .price-tag {
        background: rgba(59, 130, 246, 0.1);
        color: #2563eb;
        font-weight: 800;
        padding: 8px 15px;
        border-radius: 12px;
        display: inline-block;
    }

    .fasilitas-scroll {
        font-size: 0.85rem;
        height: 45px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        color: #64748b;
    }

    .btn-action {
        border-radius: 12px !important;
        font-weight: 600;
    }
</style>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark mb-0">Manajemen Kategori Kamar</h3>
            <p class="text-muted small">Kelola standar kualitas dan tarif unit Grand Luminary.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary shadow-sm px-4 btn-action" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-layer-group me-2"></i>Tambah Tipe
            </button>
        </div>
    </div>

    <div class="row g-4">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM tipe_kamar ORDER BY id_tipe DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) :
        ?>
                <div class="col-xl-4 col-md-6">
                    <div class="card card-tipe shadow-sm h-100 overflow-hidden">
                        <div class="header-lux position-relative text-white" style="background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%); padding: 25px; border-radius: 20px 20px 0 0;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-white bg-opacity-10 rounded-pill mb-2 small" style="letter-spacing: 1px;">
                                        <i class="fas fa-fingerprint me-1"></i> ID: <?= $row['id_tipe']; ?>
                                    </span>
                                    <h4 class="fw-bold mb-0 text-white" style="letter-spacing: -0.5px;"><?= $row['nama_tipe']; ?></h4>
                                </div>

                                <div class="bg-white bg-opacity-10 p-3 rounded-4 shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border: 1px solid rgba(255,255,255,0.1);">
                                    <i class="fas fa-crown fa-2x text-white opacity-75"></i>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <div class="mb-3">
                                <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">Harga / Malam</small>
                                <div>
                                    <span class="price-tag">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">Fasilitas</small>
                                <p class="fasilitas-scroll mt-1 mb-0">
                                    <i class="fas fa-check-circle text-primary me-2"></i>
                                    <?= $row['fasilitas'] ? $row['fasilitas'] : 'Fasilitas standar premium tersedia.'; ?>
                                </p>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="edit.php?id=<?= $row['id_tipe']; ?>" class="btn btn-outline-primary w-100 btn-action py-2">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                </div>
                                <div class="col-6">
                                    <button onclick="konfirmasiHapus(<?= $row['id_tipe']; ?>, '<?= $row['nama_tipe']; ?>')" class="btn btn-outline-danger w-100 btn-action py-2">
                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile;
        } else { ?>
            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm border mx-2">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-3 opacity-25">
                <p class="text-muted fw-bold">Belum ada tipe kamar yang dikonfigurasi.</p>
            </div>
        <?php } ?>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 30px;">
            <form action="proses_simpan.php" method="POST">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="modal-title fw-bold">Konfigurasi Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3 text-center">
                        <div class="bg-primary bg-opacity-10 p-4 d-inline-block rounded-circle mb-3">
                            <i class="fas fa-hotel fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA TIPE</label>
                        <input type="text" name="nama_tipe" class="form-control bg-light border-0 py-3 rounded-4" placeholder="Contoh: Royal Suite" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">HARGA / MALAM</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-4 text-muted">Rp</span>
                            <input type="number" name="harga" class="form-control bg-light border-0 py-3 rounded-end-4" placeholder="0" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">FASILITAS</label>
                        <textarea name="fasilitas" class="form-control bg-light border-0 rounded-4" rows="3" placeholder="WiFi, AC, Breakfast, dll..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiHapus(id, nama) {
        Swal.fire({
            title: 'Hapus Tipe Kamar?',
            html: "Anda akan menghapus kategori <b>" + nama + "</b>.<br><span class='text-danger small'>Aksi ini berdampak pada unit kamar yang terkait!</span>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-4 border-0',
                confirmButton: 'rounded-pill px-4 py-2',
                cancelButton: 'rounded-pill px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Folder diarahkan ke tipe_kamar/hapus.php
                window.location.href = 'hapus.php?id=' + id;
            }
        })
    }
</script>

<?php include '../../../layout/footer.php'; ?>