<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

// Ambil ID Tamu dari URL
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tamu WHERE id_tamu = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 p-4" data-aos="fade-up">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4 me-3">
                        <i class="fas fa-user-edit text-primary"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Edit Data Tamu</h4>
                        <p class="text-muted small mb-0">Perbarui informasi identitas pelanggan</p>
                    </div>
                </div>

                <form action="proses_edit_tamu.php" method="POST">
                    <input type="hidden" name="id_tamu" value="<?= $data['id_tamu']; ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NIK / IDENTITAS (16 DIGIT)</label>
                        <input type="text" name="nik" class="form-control rounded-3"
                            pattern="\d{16}"
                            maxlength="16"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            placeholder="Contoh: 3201234567890123" required>
                        <small class="text-muted" style="font-size: 10px;">*Wajib 16 digit angka</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                        <input type="text" name="nama_tamu" class="form-control bg-light border-0"
                            placeholder="Nama sesuai KTP"
                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');"
                            required>
                        <small class="text-muted" style="font-size: 10px;">*Hanya boleh huruf</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NO. TELEPON</label>
                        <input type="text" name="no_telp" class="form-control rounded-3"
                            pattern="\d{10,13}"
                            maxlength="13"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            placeholder="Contoh: 081234567890" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">EMAIL</label>
                        <input type="email" name="email" class="form-control bg-light border-0 py-3" value="<?= $data['email']; ?>" required style="border-radius: 12px;">
                    </div>

                    <div class="d-flex gap-2">
                        <a href="index.php" class="btn btn-light rounded-pill px-4 py-2 fw-bold">Batal</a>
                        <button type="submit" name="update" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../../layout/footer.php'; ?>