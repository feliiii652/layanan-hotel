<?php
session_start();

// 1. Proteksi & Koneksi
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}
include '../../../config/koneksi.php';
include '../../../layout/header.php';

// 2. Ambil data tipe kamar
$id_tipe = $_GET['id'];

// Query untuk ambil detail tipe kamar serta menghitung unit yang 'Tersedia'
$query = mysqli_query($conn, "SELECT tk.*, 
          (SELECT COUNT(*) FROM kamar WHERE id_tipe = tk.id_tipe AND status = 'Tersedia') as sisa_unit,
          (SELECT GROUP_CONCAT(nomor_kamar SEPARATOR ', ') FROM kamar WHERE id_tipe = tk.id_tipe AND status = 'Tersedia') as list_nomor
          FROM tipe_kamar tk 
          WHERE tk.id_tipe = '$id_tipe'");
$data = mysqli_fetch_assoc($query);

// Jika ID tidak ditemukan, kembalikan ke daftar
if (!$data) {
    echo "<script>window.location='booking.php'</script>";
    exit;
}
?>

<div class="container-fluid animate__animated animate__fadeIn py-4">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800" class="img-fluid w-100" style="height: 400px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 p-4 w-100" style="background: linear-gradient(transparent, rgba(0,0,0,0.8));">
                        <h2 class="text-white fw-bold mb-0"><?= $data['nama_tipe']; ?> Experience</h2>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 text-primary">Tentang Kamar Ini</h5>
                    <p class="text-muted small lh-lg">Rasakan kemewahan menginap di Grand Luminary. Setiap unit <?= $data['nama_tipe']; ?> dirancang khusus dengan sentuhan modern dan kenyamanan maksimal untuk mendukung istirahat berkualitas Anda.</p>

                    <div class="row g-3 mt-2">
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded-3 text-center bg-light bg-opacity-50">
                                <i class="fas fa-bed text-primary mb-2 d-block"></i>
                                <span class="small fw-bold">King Size Bed</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="p-3 border rounded-3 text-center bg-light bg-opacity-50">
                                <i class="fas fa-utensils text-primary mb-2 d-block"></i>
                                <span class="small fw-bold">Free Breakfast</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="p-3 border rounded-3 text-center bg-light bg-opacity-50">
                                <i class="fas fa-wifi text-primary mb-2 d-block"></i>
                                <span class="small fw-bold">High-Speed WiFi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-lg p-4 rounded-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-file-signature me-2 text-primary"></i>Detail Reservasi</h5>

                <div class="p-3 rounded-4 mb-4 border border-success border-opacity-25" style="background: rgba(25, 135, 84, 0.05);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="fw-bold text-muted" style="font-size: 10px; letter-spacing: 1px;">KETERSEDIAAN UNIT</small>
                        <?php if ($data['sisa_unit'] > 0) : ?>
                            <span class="badge bg-success rounded-pill px-3"><?= $data['sisa_unit']; ?> Unit Ready</span>
                        <?php else : ?>
                            <span class="badge bg-danger rounded-pill px-3">Fully Booked</span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex align-items-start mt-2">
                        <i class="fas fa-door-open text-success me-2 mt-1"></i>
                        <div>
                            <small class="text-muted d-block" style="font-size: 10px;">NOMOR UNIT TERSEDIA:</small>
                            <span class="fw-bold text-dark small">
                                <?= $data['list_nomor'] ?? '<span class="text-danger small italic">Menunggu Tamu Checkout</span>'; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <form action="proses_booking.php" method="POST">
                    <input type="hidden" name="id_tipe" value="<?= $id_tipe; ?>">
                    <input type="hidden" id="harga_input" value="<?= $data['harga']; ?>">
                    
                    <?php 
                        $q_kamar = mysqli_query($conn, "SELECT id_kamar FROM kamar WHERE id_tipe = '$id_tipe' AND status = 'Tersedia' LIMIT 1");
                        $kamar_pilih = mysqli_fetch_assoc($q_kamar);
                    ?>
                    <input type="hidden" name="id_kamar" value="<?= $kamar_pilih['id_kamar'] ?? ''; ?>">

                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">TANGGAL CHECK-IN</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-alt text-muted"></i></span>
                            <input type="date" name="check_in" id="check_in" class="form-control bg-light border-0 py-3" required style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2">TANGGAL CHECK-OUT</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-calendar-check text-muted"></i></span>
                            <input type="date" name="check_out" id="check_out" class="form-control bg-light border-0 py-3" required style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                    


                    <div class="p-4 rounded-4 mb-4 border border-primary border-opacity-10" style="background: rgba(13, 110, 253, 0.05);">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small text-muted">Harga / Malam</span>
                            <span class="fw-bold text-dark">
                                Rp <?= number_format($data['harga'], 0, ',', '.'); ?>
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="small text-muted">Durasi Menginap</span>
                            <span class="fw-bold text-dark">
                                <span id="display_malam">0</span> Malam
                            </span>
                        </div>

                        <hr class="opacity-10 my-3">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark d-block">Total Estimasi</span>
                                <small class="text-muted" style="font-size: 10px;">*Sudah termasuk pajak & layanan</small>
                            </div>
                            <h3 class="fw-bold text-primary mb-0">
                                Rp <span id="display_total">0</span>
                            </h3>
                        </div>

                        <input type="hidden" name="total_bayar" id="input_total_bayar" value="0">
                    </div>

                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2 text-uppercase">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select border-0 bg-light py-3 rounded-4 shadow-sm" required style="font-size: 14px;">
                            <option value="" disabled selected>-- Pilih Metode Pembayaran --</option>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri (Otomatis)</option>
                            <option value="QRIS Digital">QRIS (Gopay/Dana/OVO)</option>
                            <option value="Bayar di Tempat">Bayar di Tempat (Check-in)</option>
                        </select>
                    </div>

                    <?php if ($data['sisa_unit'] > 0) : ?>
                        <button type="submit" name="pesan" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-lg mt-2" style="background: #0f172a; border: none;">
                            KONFIRMASI PEMESANAN <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    <?php else : ?>
                        <button type="button" class="btn btn-secondary w-100 rounded-pill py-3 fw-bold shadow-lg mt-2" disabled style="cursor: not-allowed;">
                            KAMAR TIDAK TERSEDIA <i class="fas fa-times-circle ms-2"></i>
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const inputIn = document.getElementById('check_in');
    const inputOut = document.getElementById('check_out');
    const displayMalam = document.getElementById('display_malam');
    const displayTotal = document.getElementById('display_total');
    const inputHiddenTotal = document.getElementById('input_total_bayar');
    const hargaKamar = parseInt(document.getElementById('harga_input').value);

    const today = new Date().toISOString().split('T')[0];
    inputIn.setAttribute('min', today);

    function hitung() {
        const d1 = new Date(inputIn.value);
        const d2 = new Date(inputOut.value);

        if (inputIn.value) {
            let minOut = new Date(d1);
            minOut.setDate(minOut.getDate() + 1);
            inputOut.setAttribute('min', minOut.toISOString().split('T')[0]);
        }

        if (inputIn.value && inputOut.value) {
            if (d2 > d1) {
                const diffTime = Math.abs(d2 - d1);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                const total = diffDays * hargaKamar;

                displayMalam.innerText = diffDays;
                displayTotal.innerText = total.toLocaleString('id-ID');
                inputHiddenTotal.value = total;
            } else {
                displayMalam.innerText = '0';
                displayTotal.innerText = '0';
                inputHiddenTotal.value = '0';
            }
        }
    }

    inputIn.addEventListener('change', hitung);
    inputOut.addEventListener('change', hitung);
</script>

<?php include '../../../layout/footer.php'; ?>