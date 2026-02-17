<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../../../login.php");
    exit;
}

$nama_asli = $_SESSION['nama_asli']; // Nama lengkap yang kita set di login tadi

$query = mysqli_query($conn, "SELECT * FROM reservasi 
         JOIN tamu ON reservasi.id_tamu = tamu.id_tamu 
         JOIN kamar ON reservasi.id_kamar = kamar.id_kamar
         WHERE tamu.nama_tamu = '$nama_asli'
         ORDER BY reservasi.id_reservasi DESC");
?>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Riwayat Pesanan</h4>
            <p class="text-muted small">Pantau status reservasi dan pembayaran Anda</p>
        </div>
        <a href="booking.php" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Booking Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">NOMOR KAMAR</th>
                        <th class="py-3 text-muted small fw-bold">CHECK-IN / OUT</th>
                        <th class="py-3 text-muted small fw-bold">TOTAL BAYAR</th>
                        <th class="py-3 text-muted small fw-bold">METODE</th>
                        <th class="py-3 text-muted small fw-bold">STATUS</th>
                        <th class="py-3 text-muted small fw-bold text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0) : ?>
                        <?php while ($row = mysqli_fetch_assoc($query)) :
                            $status_asli = $row['status_bayar'];
                            $bukti = $row['bukti_bayar'];

                            if ($status_asli == 'Lunas') {
                                $status_label = "LUNAS";
                                $badge = "success";
                            } elseif (!empty($bukti)) {
                                $status_label = "MENUNGGU VERIFIKASI";
                                $badge = "info";
                            } else {
                                $status_label = "PENDING";
                                $badge = "warning";
                            }
                        ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">
                                        <?= !empty($row['nama_tipe']) ? $row['nama_tipe'] : '<span class="badge bg-danger-subtle text-danger" style="font-size: 10px;">Nomor Belum Ditentukan</span>'; ?>
                                    </div>
                                    <small class="text-muted">Booking ID: <span class="fw-bold">#RL-<?= $row['id_reservasi']; ?></span></small>
                                </td>
                                <td>
                                    <div class="small fw-bold text-dark">
                                        <i class="far fa-calendar-alt me-1 text-primary"></i>
                                        <?= date('d M Y', strtotime($row['tgl_checkin'])); ?>
                                    </div>
                                    <div class="text-muted small">s/d <?= date('d M Y', strtotime($row['tgl_checkout'])); ?></div>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary">Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border rounded-pill px-3"><?= $row['metode_bayar'] ?? '-'; ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $badge; ?> bg-opacity-10 text-<?= $badge; ?> rounded-pill px-3 py-2">
                                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i> <?= $status_label; ?>
                                    </span>

                                    <?php if ($status_label == 'PENDING' && !empty($row['pesan_penolakan'])) : ?>
                                        <div class="mt-2 text-start">
                                            <small class="text-danger fw-bold d-block" style="font-size: 10px;">DITOLAK ADMIN:</small>
                                            <div class="p-2 rounded-3 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25" style="font-size: 10px; line-height: 1.2;">
                                                "<?= $row['pesan_penolakan']; ?>"
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center" style="vertical-align: middle;">
                                    <?php if ($row['status_bayar'] == 'Lunas') : ?>
                                        <div class="d-grid">
                                            <span class="btn btn-sm rounded-pill px-3 fw-bold" style="background: rgba(25, 135, 84, 0.1); color: #198754; border: 1px solid rgba(25, 135, 84, 0.2); cursor: default;">
                                                <i class="fas fa-check-circle me-1"></i> Terkonfirmasi
                                            </span>
                                            <a href="cetak_tiket.php?id=<?= $row['id_reservasi']; ?>" class="text-primary small mt-2 fw-bold text-decoration-none">
                                                <i class="fas fa-ticket-alt me-1"></i> Lihat E-Tiket
                                            </a>
                                        </div>

                                    <?php elseif (stripos($row['metode_bayar'], 'Tempat') !== false || stripos($row['metode_bayar'], 'Resepsionis') !== false) : ?>
                                        <div class="d-grid">
                                            <span class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; cursor: default;">
                                                <i class="fas fa-hotel me-1"></i> Pay at Hotel
                                            </span>
                                            <a href="javascript:void(0)" onclick="konfirmasiBatal('<?= $row['id_reservasi']; ?>')" class="text-danger small mt-2 fw-bold text-decoration-none" style="font-size: 11px;">
                                                Batalkan Pesanan
                                            </a>
                                        </div>

                                    <?php else : ?>
                                        <div class="d-grid gap-2">
                                            <a href="pembayaran.php?id=<?= $row['id_reservasi']; ?>"
                                                class="btn btn-sm rounded-pill px-4 fw-bold shadow-sm animate__animated animate__pulse animate__infinite"
                                                style="background: #0f172a; color: #ffffff !important; border: none; letter-spacing: 0.5px; padding: 10px 20px;">
                                                <i class="fas fa-wallet me-2"></i> BAYAR SEKARANG
                                            </a>
                                            <a href="javascript:void(0)" onclick="konfirmasiBatal('<?= $row['id_reservasi']; ?>')" class="text-danger small fw-bold text-decoration-none" style="font-size: 11px;">
                                                Batalkan Pesanan
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                <p class="text-muted small">Belum ada riwayat pesanan.</p>
                                <a href="booking.php" class="btn btn-sm btn-primary rounded-pill">Mulai Booking</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiBatal(id) {
        Swal.fire({
            title: 'Batalkan Pesanan?',
            input: 'textarea',
            inputLabel: 'Alasan pembatalan:',
            inputPlaceholder: 'Tuliskan alasan Anda di sini...',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Kembali',
            reverseButtons: true,
            preConfirm: (alasan) => {
                if (!alasan) {
                    Swal.showValidationMessage('Alasan wajib diisi agar kami bisa evaluasi!')
                }
                return alasan;
            },
            customClass: {
                popup: 'rounded-4 shadow-lg border-0'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const alasanInput = encodeURIComponent(result.value);
                window.location.href = 'batal_booking.php?id=' + id + '&alasan=' + alasanInput;
            }
        });
    }
</script>

<?php include '../../../layout/footer.php'; ?>