<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}
include '../../../config/koneksi.php';
include '../../../layout/header.php';

$query = mysqli_query($conn, "SELECT r.*, t.nama_tamu, k.nomor_kamar, tk.nama_tipe 
          FROM reservasi r
          JOIN tamu t ON r.id_tamu = t.id_tamu
          JOIN kamar k ON r.id_kamar = k.id_kamar
          JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
          ORDER BY r.id_reservasi DESC");


// 2. BARU MASUK KE TABEL
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Data Reservasi</h3>
            <p class="text-muted small">Kelola tamu yang sedang menginap dan verifikasi pembayaran.</p>
        </div>
        <a href="tambah.php" class="btn btn-primary shadow-sm px-4" style="border-radius: 10px;">
            <i class="fas fa-calendar-plus me-2"></i>Check-In Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 ps-4">Tamu / Kamar</th>
                            <th class="py-3">Total Bayar</th>
                            <th class="py-3">Bukti Bayar</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($query)) :
                            $status = $row['status_bayar'];
                            $bukti = $row['bukti_bayar'];
                            $id_res = $row['id_reservasi'];
                        ?>
                            <tr>
                                <td>
                                    <span class="fw-bold"><?= $row['nama_tamu']; ?></span><br>
                                    <small class="text-muted"><?= $row['nama_tipe']; ?> - No. <?= $row['nomor_kamar']; ?></small>
                                </td>
                                <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <?php if (!empty($row['bukti_bayar'])) : ?>
                                        <a href="../../../assets/img/bukti/<?= $row['bukti_bayar']; ?>"
                                            target="_blank"
                                            class="btn btn-info btn-sm rounded-pill px-3 fw-bold text-white shadow-sm"
                                            style="font-size: 11px; background-color: #0dcaf0; border: none;">
                                            <i class="fas fa-file-invoice me-1"></i> LIHAT BUKTI TAMU
                                        </a>
                                    <?php else : ?>
                                        <span class="badge bg-light text-muted rounded-pill px-3 py-2" style="font-size: 10px; border: 1px solid #e2e8f0;">
                                            <i class="fas fa-times-circle me-1"></i> Belum Ada Bukti
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= ($row['status_bayar'] == 'Lunas') ? 'bg-success' : 'bg-warning'; ?>">
                                        <?= $row['status_bayar']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <?php if (stripos($row['metode_bayar'], 'QRIS') !== false) : ?>
                                            <span class="badge border border-primary text-primary px-3 rounded-pill">QRIS</span>
                                        <?php elseif (stripos($row['metode_bayar'], 'Transfer') !== false) : ?>
                                            <span class="badge border border-info text-info px-3 rounded-pill">TRANSFER</span>
                                        <?php else : ?>
                                            <span class="badge border border-warning text-warning px-3 rounded-pill">CASH</span>
                                        <?php endif; ?>

                                        <?php if ($row['status_reservasi'] == 'Booking') : ?>
                                            <a href="proses_checkin.php?id=<?= $row['id_reservasi']; ?>" class="btn btn-sm btn-light rounded-pill border shadow-sm fw-bold">
                                                Check-In
                                            </a>
                                        <?php elseif ($row['status_reservasi'] == 'Check-In') : ?>
                                            <a href="proses_checkout.php?id=<?= $row['id_reservasi']; ?>" 
       class="btn btn-sm btn-dark rounded-pill shadow-sm fw-bold px-3">
       Check-Out
    </a>
                                        <?php endif; ?>

                                        <a href="javascript:void(0)" 
   onclick="konfirmasiHapus('<?= $row['id_reservasi']; ?>')" 
   class="btn btn-sm btn-outline-danger rounded-circle shadow-sm">
    <i class="fas fa-trash-alt" style="font-size: 10px;"></i>
</a>
                                    </div>
                                </td>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <script>
                            function checkoutMewah(id, nama) {
                                Swal.fire({
                                    title: 'Konfirmasi Check-Out',
                                    html: `Apakah tamu kehormatan <br><b class="text-primary">${nama}</b><br> akan melakukan Check-Out sekarang?`,
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#0f172a', // Dark Navy sesuai tema Luminary
                                    cancelButtonColor: '#f1f5f9',
                                    confirmButtonText: '<i class="fas fa-door-open me-2"></i> Ya, Selesaikan',
                                    cancelButtonText: 'Batal',
                                    reverseButtons: true,
                                    background: '#ffffff',
                                    borderRadius: '25px',
                                    customClass: {
                                        title: 'fw-bold text-dark',
                                        confirmButton: 'rounded-pill px-4 py-2 border-0',
                                        cancelButton: 'rounded-pill px-4 py-2 text-dark border-0'
                                    },
                                    showClass: {
                                        popup: 'animate__animated animate__fadeInDown animate__faster'
                                    },
                                    hideClass: {
                                        popup: 'animate__animated animate__fadeOutUp animate__faster'
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        // Animasi loading sebentar biar makin mewah
                                        Swal.fire({
                                            title: 'Memproses...',
                                            html: 'Menyiapkan data checkout dan invoice.',
                                            timer: 1500,
                                            timerProgressBar: true,
                                            didOpen: () => {
                                                Swal.showLoading()
                                            }
                                        }).then(() => {
                                            // Arahkan ke file proses checkout kamu
                                            window.location.href = 'proses_checkout.php?id=' + id;
                                        });
                                    }
                                });
                            }
                        </script>
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function konfirmasiHapus(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data reservasi yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#0f172a',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-4',
            confirmButton: 'rounded-pill px-4',
            cancelButton: 'rounded-pill px-4'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'hapus.php?id=' + id;
        }
    })
}
</script>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 1. Fungsi Terima Pembayaran
    function konfirmasiTerima(id) {
        Swal.fire({
            title: 'Terima Pembayaran?',
            text: "Status akan berubah menjadi Lunas.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Verifikasi!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'konfirmasi_lunas.php?id=' + id;
            }
        });
    }

    // 2. Fungsi Tolak Pembayaran (Input Alasan)
    function konfirmasiTolak(id) {
        Swal.fire({
            title: 'Tolak Pembayaran?',
            input: 'textarea',
            inputLabel: 'Alasan Penolakan:',
            inputPlaceholder: 'Tuliskan kenapa ditolak...',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Tolak Pembayaran',
            cancelButtonText: 'Kembali',
            preConfirm: (alasan) => {
                if (!alasan) {
                    Swal.showValidationMessage('Alasan wajib diisi!')
                }
                return alasan;
            },
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const alasanInput = encodeURIComponent(result.value);
                window.location.href = 'tolak_pembayaran.php?id=' + id + '&alasan=' + alasanInput;
            }
        });
    }

    // 3. Fungsi Check-Out
    function konfirmasiCheckout(id) {
        Swal.fire({
            title: 'Konfirmasi Check-Out?',
            text: "Kamar akan dibebaskan dan siap untuk tamu berikutnya.",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Selesaikan Check-Out',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'proses_checkout.php?id=' + id;
            }
        });
    }

    // 4. Fungsi Hapus Permanen
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data reservasi akan hilang permanen!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#000',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus Permanen',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hapus_reservasi.php?id=' + id;
            }
        });
    }
</script>

<?php include '../../../layout/footer.php'; ?>