<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

$id_res = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn, "SELECT r.*, t.nama_tamu, k.nomor_kamar 
                              FROM reservasi r 
                              JOIN tamu t ON r.id_tamu = t.id_tamu 
                              JOIN kamar k ON r.id_kamar = k.id_kamar
                              WHERE r.id_reservasi = '$id_res'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>window.location.href='riwayat.php';</script>";
    exit;
}
?>

<style>
    .invoice-wrapper {
        max-width: 500px;
        margin: auto;
    }

    .card-invoice {
        border-radius: 25px;
        overflow: hidden;
        border: none;
        background: #fff;
    }

    .amount-display {
        background: #0f172a;
        color: #fff;
        border-radius: 15px;
        padding: 20px;
    }

    .qris-img {
        width: 180px;
        height: 180px;
        border: 8px solid #f8fafc;
        border-radius: 15px;
    }

    .upload-box {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 15px;
    }
</style>

<div class="container py-4 animate__animated animate__fadeIn">
    <div class="invoice-wrapper">
        <div class="card card-invoice shadow-lg">
            <div class="p-3 text-center text-white" style="background: #0f172a;">
                <h5 class="fw-bold mb-0">E-Invoice Grand Luminary</h5>
                <small class="opacity-75">Invoice ID: #RL-<?= $data['id_reservasi']; ?></small>
            </div>

            <div class="card-body p-4 text-center">
                <div class="amount-display mb-4">
                    <small class="d-block opacity-75 fw-bold mb-1">TOTAL BAYAR</small>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></h3>
                </div>

                <div class="p-3 border rounded-4 bg-light bg-opacity-50 mb-4 text-start">
                    <?php
                    // Ambil metode bayar dari database
                    $metode_bayar = $data['metode_bayar'] ?? '';

                    // KONDISI 1: JIKA PAKAI QRIS
                    if (strpos($metode_bayar, 'QRIS') !== false) :
                    ?>
                        <div class="text-center">
                            <p class="small fw-bold text-muted mb-2">SCAN QRIS UNTUK BAYAR</p>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=Inv-<?= $data['id_reservasi']; ?>"
                                class="qris-img mb-2 shadow-sm border rounded-3" style="width: 180px;">
                            <div class="d-flex justify-content-center gap-2 align-items-center mt-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" height="15">
                                <span class="small text-muted fw-bold">Gopay, OVO, Dana</span>
                            </div>
                        </div>

                    <?php
                    // KONDISI 2: JIKA BAYAR DI RESEPSIONIS (Bayar Nanti)
                    elseif (strpos($metode_bayar, 'Resepsionis') !== false) :
                    ?>
                        <div class="text-center py-3">
                            <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 60px; height: 60px;">
                                <i class="fas fa-hand-holding-usd fa-2x text-success"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Pembayaran di Resepsionis</h6>
                            <p class="small text-muted mb-0">Silakan lakukan pembayaran tunai/debit saat Anda tiba di hotel.</p>
                            <hr class="my-3 opacity-25">
                            <div class="alert alert-warning border-0 small mb-0 py-2">
                                <i class="fas fa-info-circle me-1"></i> Simpan Kode Booking: <b>#<?= $data['id_reservasi']; ?></b>
                            </div>
                        </div>

                    <?php
                    // KONDISI 3: JIKA PAKAI TRANSFER (Default ke Mandiri)
                    else :
                    ?>
                        <div class="d-flex align-items-center py-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg" width="55" class="me-3">
                            <div>
                                <small class="fw-bold text-muted d-block text-uppercase" style="font-size: 10px;">Mandiri Virtual Account</small>
                                <h5 class="fw-bold text-dark mb-0">8835 0812 9747 3317</h5>
                                <small class="text-muted">A/N Grand Luminary Hotel</small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <hr class="my-4">

                <?php if (!empty($data['bukti_bayar'])) : ?>
                    <div class="alert alert-info border-0 rounded-4 p-3 mb-4">
                        <i class="fas fa-clock me-2"></i> <b>Bukti Terkirim</b><br>
                        <small>Sedang diverifikasi oleh admin. Harap tunggu sebentar.</small>
                    </div>
                    <div class="mb-4">
                        <p class="small fw-bold text-muted mb-2 text-start text-uppercase">Bukti Yang Diunggah:</p>
                        <img src="../../../assets/img/bukti/<?= $data['bukti_bayar']; ?>" class="img-fluid rounded-4 shadow-sm border" style="max-height: 250px;">
                    </div>
                <?php else : ?>
                    <div class="upload-section text-start mb-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-upload me-2 text-primary"></i>Unggah Bukti Bayar</h6>
                        <form action="proses_bukti_bayar.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_reservasi" value="<?= $data['id_reservasi']; ?>">
                            <div class="upload-box p-3 text-center">
                                <input type="file" name="foto_bukti" class="form-control border-0 bg-transparent" accept="image/*" required onchange="previewFile(this)">
                                <div id="preview-box" class="mt-3 d-none">
                                    <img id="img-preview" src="" class="img-fluid rounded-3 border" style="max-height: 150px;">
                                </div>
                            </div>
                            <button type="submit" name="upload" class="btn btn-dark w-100 rounded-pill py-3 fw-bold mt-3 shadow">
                                Kirim Bukti Pembayaran
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="row g-2">
                    <div class="col-6"><button onclick="window.print()" class="btn btn-outline-secondary w-100 rounded-pill py-2 small fw-bold"><i class="fas fa-print"></i> Cetak</button></div>
                    <div class="col-6"><a href="riwayat.php" class="btn btn-outline-secondary w-100 rounded-pill py-2 small fw-bold">Kembali</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewFile(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('img-preview').src = reader.result;
                document.getElementById('preview-box').classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    }
</script>

<?php include '../../../layout/footer.php'; ?>