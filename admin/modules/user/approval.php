<?php
session_start();
include '../../../config/koneksi.php';

// Proteksi: Hanya Admin yang boleh buka halaman ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../../index.php");
    exit;
}

// Menampilkan struktur HTML minimal untuk SweetAlert
echo '<!DOCTYPE html><html><head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: "Plus Jakarta Sans", sans-serif; background: #f8fafc; }</style>
</head><body>';

// Logika ketika tombol "Setujui" diklik
if (isset($_GET['approve'])) {
    $id = mysqli_real_escape_string($conn, $_GET['approve']);
    $query = mysqli_query($conn, "UPDATE user SET is_active = '1' WHERE id_user = '$id'");
    if ($query) {
        echo "<script>
        Swal.fire({
            title: 'Akun Diaktifkan!',
            text: 'Staff kini dapat login ke sistem Grand Luminary.',
            icon: 'success',
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Lanjutkan'
        }).then(() => { window.location.href='approval.php'; });
        </script>";
    }
}

// Logika ketika tombol "Tolak/Hapus" diklik
if (isset($_GET['reject'])) {
    $id = mysqli_real_escape_string($conn, $_GET['reject']);
    $query = mysqli_query($conn, "DELETE FROM user WHERE id_user = '$id'");
    if ($query) {
        echo "<script>
        Swal.fire({
            title: 'Pendaftaran Ditolak',
            text: 'Data calon staff telah dihapus dari antrean.',
            icon: 'info',
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Selesai'
        }).then(() => { window.location.href='approval.php'; });
        </script>";
    }
}

include '../../../layout/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fas fa-user-shield me-2 text-primary"></i>Verifikasi Staff Baru
            </h3>
            <p class="text-muted small">Otorisasi pendaftaran akun Resepsionis untuk akses sistem.</p>
        </div>
        <div class="bg-primary bg-opacity-10 px-3 py-2 rounded-pill">
            <span class="text-primary small fw-bold"><i class="fas fa-clock me-1"></i> Menunggu Persetujuan</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 24px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">NO</th>
                        <th class="py-3 text-muted small fw-bold">NAMA LENGKAP STAFF</th>
                        <th class="py-3 text-muted small fw-bold">IDENTITAS USER</th>
                        <th class="py-3 text-muted small fw-bold">HAK AKSES</th>
                        <th class="py-3 text-muted small fw-bold text-center">STATUS</th>
                        <th class="py-3 text-muted small fw-bold text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = mysqli_query($conn, "SELECT * FROM user WHERE is_active = '0' AND role = 'resepsionis'");
                    if (mysqli_num_rows($sql) > 0) :
                        while ($d = mysqli_fetch_assoc($sql)) :
                    ?>
                            <tr>
                                <td class="ps-4 text-muted small"><?= $no++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-soft-primary rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #e0e7ff;">
                                            <span class="text-primary fw-bold small"><?= strtoupper(substr($d['nama_lengkap'], 0, 1)); ?></span>
                                        </div>
                                        <span class="fw-bold text-dark"><?= $d['nama_lengkap']; ?></span>
                                    </div>
                                </td>
                                <td>
                                    <code class="text-primary bg-primary bg-opacity-10 px-2 py-1 rounded small">@<?= $d['username']; ?></code>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-3 py-2 fw-semibold">
                                        <i class="fas fa-user-tag me-1 text-primary"></i> <?= ucfirst($d['role']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2 shadow-sm" style="font-size: 10px;">
                                        <i class="fas fa-spinner fa-spin me-1"></i> PENDING
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button onclick="confirmApprove(<?= $d['id_user']; ?>, '<?= $d['nama_lengkap']; ?>')" 
                                                class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm fw-bold border-0" 
                                                style="background: #0f172a;">
                                            Setujui
                                        </button>
                                        <button onclick="confirmReject(<?= $d['id_user']; ?>, '<?= $d['nama_lengkap']; ?>')" 
                                                class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        endwhile;
                    else:
                        ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-check-circle fa-4x text-light mb-3"></i>
                                    <h5 class="text-dark fw-bold">Semua Bersih!</h5>
                                    <p class="text-muted small">Tidak ada antrean pendaftaran staff saat ini.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function confirmApprove(id, nama) {
        Swal.fire({
            title: 'Validasi Akun?',
            text: "Berikan akses sistem kepada " + nama + " sebagai Resepsionis?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Berikan Akses',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4 border-0 shadow-lg'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?approve=' + id;
            }
        })
    }

    function confirmReject(id, nama) {
        Swal.fire({
            title: 'Tolak Pendaftaran?',
            text: "Pendaftaran atas nama " + nama + " akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Kembali',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-4 border-0 shadow-lg'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '?reject=' + id;
            }
        })
    }
</script>

<?php include '../../../layout/footer.php'; ?>