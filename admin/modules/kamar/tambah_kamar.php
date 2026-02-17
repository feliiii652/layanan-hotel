<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="fw-bold mb-0">Tambah Unit Kamar Baru</h4>
                    <p class="text-muted small">Daftarkan nomor unit fisik ke dalam sistem.</p>
                </div>
                <div class="card-body p-4">
                    <form action="proses_tambah.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control rounded-pill px-3" placeholder="Contoh: #101" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Pilih Tipe Kamar</label>
                            <select name="id_tipe" class="form-select rounded-pill px-3" required>
                                <option value="">-- Pilih Tipe --</option>
                                <?php
                                $tipe = mysqli_query($conn, "SELECT * FROM tipe_kamar");
                                while($t = mysqli_fetch_assoc($tipe)) :
                                ?>
                                    <option value="<?= $t['id_tipe']; ?>"><?= $t['nama_tipe']; ?> - Rp <?= number_format($t['harga']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Status Awal</label>
                            <select name="status" class="form-select rounded-pill px-3">
                                <option value="Tersedia">Tersedia (Ready)</option>
                                <option value="Kotor">Kotor (Maintenance)</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="simpan" class="btn btn-primary rounded-pill px-4 fw-bold w-100">
                                <i class="fas fa-save me-2"></i>Simpan Unit
                            </button>
                            <a href="index.php" class="btn btn-light rounded-pill px-4 w-100 text-muted">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../../layout/header.php'; ?>