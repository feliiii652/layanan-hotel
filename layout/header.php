<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Luminary | Premium Hotel System</title>

    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-dark: #0f172a;
            --accent-gold: #c5a059;
            --sidebar-width: 280px;
            --glass-white: rgba(255, 255, 255, 0.9);
        }

        body {
            background-color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        .container-fluid {
            background: transparent !important;
        }

        .card {
            border: none !important;
            border-radius: 20px !important;
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02) !important;
        }

        /* --- SIDEBAR CUSTOM --- */
        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            background: var(--primary-dark);
            color: #fff;
            height: 100vh;
            position: fixed;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        #sidebar ul.components {
            padding: 25px 15px;
            overflow-y: auto;
            flex-grow: 1;
        }

        #sidebar ul li a {
            padding: 14px 18px;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 14px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        #sidebar ul li a:hover,
        #sidebar ul li.active>a {
            background: linear-gradient(45deg, rgba(197, 160, 89, 0.2), rgba(197, 160, 89, 0.05));
            color: var(--accent-gold);
            transform: translateX(5px);
        }

        #sidebar ul li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .sidebar-header {
            padding: 40px 25px;
            background: #090e1a;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        .hotel-brand {
            font-weight: 800;
            letter-spacing: 3px;
            color: var(--accent-gold);
            font-size: 1.4rem;
        }

        /* --- CONTENT & NAVBAR --- */
        #content {
            width: calc(100% - var(--sidebar-width));
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            transition: all 0.4s;
        }

        .navbar-custom {
            background: var(--glass-white);
            backdrop-filter: blur(15px);
            padding: 12px 25px;
            border-radius: 24px;
            margin-bottom: 35px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .status-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 10px;
            height: 10px;
            background: #10b981;
            border: 2px solid white;
            border-radius: 50%;
        }

        @media (max-width: 992px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }

            #content {
                width: 100%;
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div id="loader" style="position: fixed; width: 100%; height: 100%; background: #fff; z-index: 999999; display: flex; align-items: center; justify-content: center; transition: opacity 0.5s;">
        <div class="text-center">
            <div class="spinner-border text-warning" style="width: 3.5rem; height: 3.5rem;" role="status"></div>
            <h5 class="mt-4 fw-800 text-dark" style="letter-spacing: 4px;">GRAND LUMINARY</h5>
        </div>
    </div>

    <div class="wrapper d-flex">
        <nav id="sidebar">
            <div class="sidebar-header text-center">
                <div class="hotel-brand">LUMINARY</div>
                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1 mt-2" style="font-size: 9px; letter-spacing: 1px;">PREMIUM SYSTEM</span>
            </div>

            <ul class="list-unstyled components">
                <li class="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
                    <a href="/layanan-Hotel/index.php"><i class="fas fa-th-large"></i> Dashboard</a>
                </li>

                <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'resepsionis') : ?>
                    <li class="mt-4 ms-3 mb-2"><small class="text-muted fw-bold" style="font-size: 9px; letter-spacing: 2px;">MANAGEMENT</small></li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'kamar') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/kamar/index.php"><i class="fas fa-bed"></i> Data Kamar</a>
                    </li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'tipe_kamar') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/tipe_kamar/index.php"><i class="fas fa-tags"></i> Tipe & Harga</a>
                    </li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'reservasi') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/reservasi/index.php"><i class="fas fa-calendar-check"></i> Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a href="/layanan-Hotel/admin/modules/reservasi/riwayat.php" class="nav-link">
                            <i class="fas fa-history me-2 text-warning"></i>
                            <span>Riwayat Reservasi</span>
                        </a>
                    </li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'tamu') !== false && strpos($_SERVER['PHP_SELF'], 'booking') === false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/tamu/index.php"><i class="fas fa-users"></i> Database Tamu</a>
                    </li>
                <?php endif; ?>

                <?php if ($_SESSION['role'] == 'tamu') : ?>
                    <li class="mt-4 ms-3 mb-2"><small class="text-muted fw-bold" style="font-size: 9px; letter-spacing: 2px;">GUEST SERVICES</small></li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'booking.php') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/tamu/booking.php"><i class="fas fa-plus-circle text-warning"></i> Pesan Kamar</a>
                    </li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'riwayat.php') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/tamu/riwayat.php"><i class="fas fa-history"></i> Riwayat Pesanan</a>
                    </li>
                <?php endif; ?>

                <?php if ($_SESSION['role'] == 'admin') : ?>
                    <li class="mt-4 ms-3 mb-2"><small class="text-muted fw-bold" style="font-size: 9px; letter-spacing: 2px;">MASTER CONTROL</small></li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'approval') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/user/approval.php"><i class="fas fa-user-shield"></i> Validasi Akun</a>
                    </li>
                    <li class="<?= (strpos($_SERVER['PHP_SELF'], 'laporan') !== false) ? 'active' : '' ?>">
                        <a href="/layanan-Hotel/admin/modules/laporan/index.php"><i class="fas fa-file-invoice-dollar"></i> Laporan Keuangan</a>
                    </li>
                <?php endif; ?>

                <li class="mt-auto">
                    <a href="javascript:void(0)" onclick="konfirmasiKeluar()" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <div id="content">
            <nav class="navbar-custom d-flex justify-content-between align-items-center" data-aos="fade-down">
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Luminary Console</h5>
                    <small class="text-muted">Welcome back, <b><?= $_SESSION['user']; ?></b></small>
                </div>

                <div class="dropdown">
                    <button class="btn btn-white border-0 shadow-sm rounded-pill px-3 py-2 d-flex align-items-center"
                        type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false" style="background: white;">

                        <div class="avatar-wrapper me-2 position-relative">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user']); ?>&background=c5a059&color=fff&bold=true"
                                class="rounded-circle" width="34" height="34">
                            <span class="status-indicator"></span>
                        </div>

                        <div class="text-start d-none d-sm-block">
                            <div class="fw-bold small mb-0" style="line-height: 1;"><?= $_SESSION['user']; ?></div>
                            <small class="text-muted text-uppercase" style="font-size: 9px; font-weight: 700;"><?= $_SESSION['role']; ?></small>
                        </div>
                        <i class="fas fa-chevron-down ms-3 small text-muted"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end p-2 border-0 shadow-lg mt-2">
                        <li class="px-3 py-3 mb-2 bg-light rounded-4 d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user']); ?>&background=0f172a&color=fff&bold=true"
                                class="rounded-circle me-3" width="40">
                            <div>
                                <h6 class="mb-0 fw-bold small text-dark"><?= $_SESSION['user']; ?></h6>
                                <small class="text-primary fw-bold text-uppercase" style="font-size: 8px;">
                                    <?= ($_SESSION['role'] == 'admin') ? 'Master Admin' : (($_SESSION['role'] == 'tamu') ? 'Elite Guest' : 'Staff'); ?>
                                </small>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="/layanan-Hotel/admin/modules/<?= ($_SESSION['role'] == 'tamu') ? 'tamu' : 'user'; ?>/profil.php">
                                <i class="fas fa-user-circle me-2 text-muted"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider opacity-50">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger fw-bold py-2" href="javascript:void(0)" onclick="konfirmasiKeluar()">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
            <script>
                AOS.init({
                    duration: 800,
                    once: true
                });

                window.addEventListener('load', function() {
                    const loader = document.getElementById('loader');
                    if (loader) {
                        loader.style.opacity = '0';
                        setTimeout(() => {
                            loader.style.display = 'none';
                        }, 500);
                    }
                });

                function konfirmasiKeluar() {
                    Swal.fire({
                        title: 'Logout dari Sistem?',
                        text: "Anda harus login kembali untuk mengakses layanan.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0f172a',
                        cancelButtonColor: '#f1f5f9',
                        confirmButtonText: '<span style="color:#fff">Ya, Keluar</span>',
                        cancelButtonText: '<span style="color:#000">Batal</span>',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-4 border-0'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/layanan-Hotel/logout.php';
                        }
                    })
                }
            </script>