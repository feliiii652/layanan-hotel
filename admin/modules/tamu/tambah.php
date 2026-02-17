<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}
?>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h4 class="fw-bold text-primary"><i class="fas fa-user-plus me-2"></i>Tambah Tamu Baru</h4>
                    <p class="text-muted small">Daftarkan identitas tamu ke dalam database sistem.</p>
                </div>
                <div class="card-body p-4">
                    <form action="proses_simpan.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NOMOR INDUK KEPENDUDUKAN (NIK)</label>
                            <input type="number" name="nik" class="form-control bg-light border-0" placeholder="Contoh: 3271XXXXXXXXXXXX" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                            <input type="text" name="nama_tamu" class="form-control bg-light border-0" placeholder="Nama sesuai identitas" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">ALAMAT LENGKAP</label>
                            <textarea name="alamat" class="form-control bg-light border-0" rows="3" placeholder="Alamat domisili saat ini..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">NO. TELEPON / WHATSAPP</label>
                            <input type="number" name="no_telp" class="form-control bg-light border-0" placeholder="Contoh: 0812XXXXXXXX" required>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="index.php" class="btn btn-light px-4 flex-fill rounded-pill">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-primary px-4 flex-fill shadow-sm fw-bold rounded-pill">SIMPAN DATA</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../../layout/footer.php'; ?>