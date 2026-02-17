<footer class="mt-5 pt-5 pb-4 bg-white border-top shadow-sm">
    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <h5 class="fw-bold text-primary mb-3">Grand Luminary <span class="text-warning">System</span></h5>
                <p class="text-muted small">
                    Sistem Manajemen Hotel terintegrasi untuk pengelolaan reservasi,
                    data tamu, dan laporan keuangan secara real-time dan akurat.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-circle"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-info rounded-circle"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/fichaasy.aml" target="_blank" class="btn btn-sm btn-outline-danger rounded-circle">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <h6 class="fw-bold mb-3 text-dark">Navigasi</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="/layanan-Hotel/index.php" class="text-decoration-none text-muted hover-gold">Dashboard</a></li>
                    <li class="mb-2"><a href="/layanan-Hotel/admin/modules/tamu/booking.php" class="text-decoration-none text-muted hover-gold">Cek Ketersediaan</a></li>
                    <li class="mb-2"><a href="/layanan-Hotel/admin/modules/laporan/index.php" class="text-decoration-none text-muted hover-gold">Laporan Bulanan</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <h6 class="fw-bold mb-3 text-dark">Bantuan Teknis</h6>
                <div class="d-flex align-items-start mb-2">
                    <i class="fas fa-headset me-2 text-primary"></i>
                    <span class="text-muted small">Support 24/7: 088223258270</span>
                </div>
                <div class="d-flex align-items-start mb-2">
                    <i class="fas fa-envelope me-2 text-primary"></i>
                    <span class="text-muted small">grandlumary.com</span>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <h6 class="fw-bold mb-3 text-dark">Waktu Sistem</h6>
                <div class="p-3 bg-light rounded-4 text-center border">
                    <h5 id="clock" class="fw-bold mb-0 text-dark">00:00:00</h5>
                    <small class="text-muted"><?= date('l, d F Y'); ?></small>
                </div>
            </div>
        </div>

        <hr class="my-4 opacity-50">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="small text-muted mb-0">&copy; <?= date('Y'); ?> <b>Grand Luminary</b> - Universitas Muhammadiyah Cirebon. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <span class="badge bg-success bg-opacity-10 text-success fw-normal border border-success border-opacity-25 py-2 px-3">V.2.0 Stable Release</span>
            </div>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Tambahan agar footer lebih cantik */
    .hover-gold:hover {
        color: #c5a059 !important;
        padding-left: 5px;
        transition: 0.3s;
    }

    footer {
        border-radius: 30px 30px 0 0;
    }
</style>

<script>
    // 1. AOS Animation
    AOS.init({
        duration: 800,
        once: true
    });

    // 2. Real-time Clock
    function updateClock() {
        const now = new Date();
        const time = now.getHours().toString().padStart(2, '0') + ":" +
            now.getMinutes().toString().padStart(2, '0') + ":" +
            now.getSeconds().toString().padStart(2, '0');
        const clockEl = document.getElementById('clock');
        if (clockEl) clockEl.innerText = time;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // 3. SweetAlert Session Notif
    <?php if (isset($_SESSION['success_msg'])) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $_SESSION['success_msg']; ?>',
            timer: 2500,
            showConfirmButton: false,
            background: '#fff',
            customClass: {
                popup: 'rounded-5 shadow-lg'
            }
        });
        <?php unset($_SESSION['success_msg']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_msg'])) : ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= $_SESSION['error_msg']; ?>',
            confirmButtonColor: '#0f172a',
            customClass: {
                popup: 'rounded-4'
            }
        });
        <?php unset($_SESSION['error_msg']); ?>
    <?php endif; ?>
</script>

</body>

</html>