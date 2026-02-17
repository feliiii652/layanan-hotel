<?php
session_start();

// 1. Gembok Keamanan
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

// 2. Pemanggilan Koneksi
include '../../../config/koneksi.php';

// 1. Hitung kamar terisi (Gunakan kolom 'status')
$q_terisi = mysqli_query($conn, "SELECT COUNT(*) as jml FROM kamar WHERE status = 'Terisi'");
$terisi = mysqli_fetch_assoc($q_terisi)['jml'] ?? 0;

// 2. Hitung kamar ready (Gunakan kolom 'status')
$q_ready = mysqli_query($conn, "SELECT COUNT(*) as jml FROM kamar WHERE status = 'Tersedia'");
$ready = mysqli_fetch_assoc($q_ready)['jml'] ?? 0;

// 3. Ambil data tipe kamar + Sisa Unit + List Nomor Kamar
$query = mysqli_query($conn, "SELECT tk.*, 
         (SELECT COUNT(*) FROM kamar WHERE id_tipe = tk.id_tipe AND status = 'Tersedia') as sisa_unit,
         (SELECT GROUP_CONCAT(nomor_kamar SEPARATOR ', ') FROM kamar WHERE id_tipe = tk.id_tipe AND status = 'Tersedia') as list_nomor
         FROM tipe_kamar tk 
         ORDER BY harga ASC");

include '../../../layout/header.php';
?>

<style>
    /* CSS Premium khusus Grand Luminary */
    .fw-800 { font-weight: 800; }
    .hero-booking {
        min-height: 280px;
        border-radius: 35px;
        background: linear-gradient(45deg, rgba(15, 23, 42, 0.9), rgba(37, 99, 235, 0.4)),
            url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .card-room {
        border-radius: 30px !important;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: #ffffff;
    }
    .card-room:hover {
        transform: translateY(-15px);
        box-shadow: 0 30px 60px -12px rgba(15, 23, 42, 0.15) !important;
    }
    .img-wrapper {
        border-radius: 30px 30px 0 0;
        overflow: hidden;
        position: relative;
    }
    .price-tag-luxury {
        backdrop-filter: blur(15px);
        background: rgba(255, 255, 255, 0.85);
        color: #1e293b;
        font-weight: 800;
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-size: 0.95rem;
    }
    .feature-pill {
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 10px;
        display: flex;
        align-items: center;
    }
    .btn-reserve {
        background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
        border: none;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }
    .btn-reserve:hover {
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        transform: scale(1.02);
        color: white;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(15px);
        border-radius: 40px;
    }
</style>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="hero-booking mb-5 p-5 text-white shadow-lg position-relative overflow-hidden">
        <div class="position-relative z-index-1" data-aos="fade-up">
            <span class="badge bg-black bg-opacity-20 text-white mb-3 px-3 py-2 rounded-pill fw-bold" style="backdrop-filter: blur(5px);">
                <i class="fas fa-concierge-bell me-2 text-warning"></i> RESERVASI LAYANAN
            </span>
            <h1 class="fw-800 display-5 mb-2">Pilih Kenyamanan Anda</h1>
            <p class="opacity-75 fs-5 max-width-600">Temukan standar baru istirahat berkualitas di Grand Luminary Hotel.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 30px; background: #ffffff;">
            <div class="card-body p-4 position-relative">
                <div class="position-absolute end-0 top-0 mt-n3 me-n3 opacity-5">
                    <i class="fas fa- door-open fa-10x text-primary"></i>
                </div>

                <div class="d-flex align-items-center mb-4 position-relative z-index-1">
                    <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                         style="width: 60px; height: 60px; background: rgba(59, 130, 246, 0.1); border: 2px solid #ffffff;">
                        <i class="fas fa-key text-primary fa-lg"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-800 text-dark mb-0" style="letter-spacing: 0.5px;">OKUPANSI UNIT</h6>
                        <span class="badge bg-soft-primary text-primary rounded-pill px-3" style="font-size: 10px; background: rgba(59, 130, 246, 0.1);">
                            <i class="fas fa-sync-alt fa-spin me-1" style="font-size: 8px;"></i> LIVE UPDATE
                        </span>
                    </div>
                </div>

                <div class="row align-items-end position-relative z-index-1">
                    <div class="col-7">
                        <h2 class="fw-800 mb-1 text-dark" style="font-size: 2.5rem; letter-spacing: -1px;">
                            <?= $ready; ?> <span class="h5 fw-bold text-muted">Unit</span>
                        </h2>
                        <p class="text-success small mb-0 fw-bold">
                            <i class="fas fa-check-circle me-1"></i> Siap Huni Malam Ini
                        </p>
                    </div>
                    <div class="col-5 text-end">
                        <div class="d-inline-block position-relative">
                             <small class="text-muted d-block mb-1" style="font-size: 9px; font-weight: 700;">TOTAL KAPASITAS</small>
                             <div class="fw-800 text-dark"><?= $ready + $terisi; ?> Kamar</div>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</div>

    <div class="row g-4 mb-5">
        <?php
        if (mysqli_num_rows($query) > 0) {
            while ($tk = mysqli_fetch_assoc($query)) :
                if (stripos($tk['nama_tipe'], 'Suite') !== false) {
                    $img = 'https://images.unsplash.com/photo-1590490359683-658d3d23f972?w=600';
                } elseif (stripos($tk['nama_tipe'], 'Deluxe') !== false) {
                    $img = 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=600';
                } else {
                    $img = 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600';
                }
        ?>
                <div class="col-xl-4 col-lg-6" data-aos="fade-up">
                    <div class="card card-room border-0 shadow-sm h-100">
                        <div class="img-wrapper">
                            <img src="<?= $img; ?>" class="card-img-top" style="height: 280px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-3">
                                <div class="price-tag-luxury px-3 py-2 rounded-4 shadow-sm">
                                    <small class="d-block text-muted fw-bold" style="font-size: 9px; text-transform: uppercase;">Mulai Dari</small>
                                    <span class="text-primary">Rp <?= number_format($tk['harga'], 0, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-800 text-dark mb-0"><?= $tk['nama_tipe']; ?> Room</h4>
                                <?php if ($tk['sisa_unit'] > 0) : ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2 small">
                                        <?= $tk['sisa_unit']; ?> Unit Ready
                                    </span>
                                <?php else : ?>
                                    <span class="badge bg-danger rounded-pill px-3 py-2 small">Fully Booked</span>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3 p-2 bg-light rounded-3">
                                <small class="text-muted d-block" style="font-size: 10px; letter-spacing: 1px;">NOMOR UNIT TERSEDIA:</small>
                                <span class="fw-bold text-primary small">
                                    <?= $tk['list_nomor'] ?? '<span class="text-danger small italic">Menunggu Tamu Checkout</span>'; ?>
                                </span>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-4">
                                <div class="feature-pill"><i class="fas fa-wifi me-2 text-primary"></i> Wifi</div>
                                <div class="feature-pill"><i class="fas fa-snowflake me-2 text-info"></i> AC</div>
                                <div class="feature-pill"><i class="fas fa-tv me-2 text-danger"></i> Smart TV</div>
                            </div>

                            <div class="d-grid mt-auto">
                                <?php if ($tk['sisa_unit'] > 0) : ?>
                                    <a href="detail_booking.php?id=<?= $tk['id_tipe']; ?>" class="btn btn-reserve text-white rounded-pill py-3 fw-bold shadow">
                                        <i class="fas fa-calendar-alt me-2"></i> PESAN SEKARANG
                                    </a>
                                <?php else : ?>
                                    <button class="btn btn-secondary rounded-pill py-3 fw-bold opacity-75" disabled style="cursor: not-allowed;">
                                        <i class="fas fa-exclamation-triangle me-2"></i> KAMAR PENUH
                                    </button>
                                    <small class="text-danger text-center mt-2 fw-bold animate__animated animate__pulse animate__infinite" style="font-size: 11px;">
                                        Maaf, silakan tunggu tamu lain Checkout.
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            endwhile;
        } else {
            echo '<div class="col-12 text-center py-5"><h5 class="text-muted">Data tipe kamar belum tersedia.</h5></div>';
        }
        ?>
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
                            <a href="mailto:support@grandluminary.com" class="btn btn-dark rounded-pill px-4 py-2 shadow-sm fw-bold">
                                <i class="fas fa-envelope me-2"></i> Email Admin
                            </a>
                        </div>
                    </div>
                </div>
                <i class="fas fa-headset position-absolute end-0 top-50 translate-middle-y opacity-5" style="font-size: 150px; margin-right: -30px;"></i>
            </div>
        </div>
    </div>

<script>
    // Update Jam Secara Realtime
    setInterval(() => {
        const now = new Date();
        document.getElementById('jam-realtime').innerText = now.toLocaleTimeString('en-GB');
    }, 1000);
</script>

<?php include '../../../layout/footer.php'; ?>