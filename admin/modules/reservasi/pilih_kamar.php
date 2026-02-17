<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

// Ambil ID dan pastikan ada isinya
$id_res = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// QUERY PERBAIKAN: Kita harus lewat tabel KAMAR dulu untuk tahu tipe kamarnya
$query_res = mysqli_query($conn, "SELECT r.*, t.nama_tamu, tk.nama_tipe, tk.id_tipe 
                                  FROM reservasi r 
                                  JOIN tamu t ON r.id_tamu = t.id_tamu 
                                  JOIN kamar k ON r.id_kamar = k.id_kamar 
                                  JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe 
                                  WHERE r.id_reservasi = '$id_res'");

$data = mysqli_fetch_assoc($query_res);

// Jika data tidak ketemu, jangan langsung error, tapi kasih pesan rapi
if (!$data) {
    echo "
    <div class='container mt-5'>
        <div class='alert alert-danger rounded-4 shadow-sm border-0 p-4 animate__animated animate__shakeX'>
            <div class='d-flex align-items-center'>
                <i class='fas fa-exclamation-circle fa-2x me-3'></i>
                <div>
                    <h5 class='fw-bold mb-1'>Data Tidak Ditemukan</h5>
                    <p class='mb-0 opacity-75'>ID Reservasi #$id_res mungkin salah, sudah diproses, atau belum terhubung dengan tipe kamar yang benar.</p>
                </div>
            </div>
            <a href='index.php' class='btn btn-dark mt-3 rounded-pill px-4'>Kembali ke Reservasi</a>
        </div>
    </div>";
    include '../../../layout/footer.php';
    exit;
}
?>

<div class="container py-5 animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
                <div class="p-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary mb-2 rounded-pill px-3 py-2 text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">Receptionist Desk</span>
                            <h2 class="fw-800 mb-0">Check-In Verification</h2>
                        </div>
                        <i class="fas fa-hotel fa-3x opacity-25"></i>
                    </div>
                </div>

                <div class="card-body p-5">
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 bg-light border-start border-primary border-4">
                                <small class="text-muted fw-bold d-block mb-1" style="font-size: 10px;">GUEST NAME</small>
                                <h5 class="fw-bold text-dark mb-0"><?= $data['nama_tamu']; ?></h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 bg-light border-start border-info border-4">
                                <small class="text-muted fw-bold d-block mb-1" style="font-size: 10px;">ROOM CATEGORY</small>
                                <h5 class="fw-bold text-info mb-0"><?= $data['nama_tipe']; ?></h5>
                            </div>
                        </div>
                    </div>

                    <form action="proses_pilih_kamar.php" method="POST">
                        <input type="hidden" name="id_reservasi" value="<?= $id_res; ?>">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark mb-3">Pilih Unit Kamar yang Tersedia:</label>
                            <select name="id_kamar_fisik" class="form-select form-select-lg rounded-4 bg-light border-0 shadow-sm py-3 fw-bold" required>
                                <option value="" disabled selected>-- Scan Unit Kamar --</option>
                                <?php
                                $id_tipe = $data['id_tipe'];
                                $q_kamar = mysqli_query($conn, "SELECT * FROM kamar WHERE id_tipe = '$id_tipe' AND status = 'Tersedia' ORDER BY nomor_kamar ASC");
                                while($kmr = mysqli_fetch_assoc($q_kamar)) :
                                ?>
                                    <option value="<?= $kmr['id_kamar']; ?>">
                                        Unit #<?= $kmr['nomor_kamar']; ?> (Lantai <?= substr($kmr['nomor_kamar'], 0, 1); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="d-grid pt-3">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill py-3 fw-bold shadow-lg transform-hover">
                                KONFIRMASI KEDATANGAN TAMU <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            <a href="index.php" class="btn btn-link text-muted mt-3 text-decoration-none fw-bold">Batalkan Proses</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .transform-hover { transition: all 0.3s; }
    .transform-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2) !important; }
</style>