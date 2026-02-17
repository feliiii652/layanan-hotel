<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../../login.php"); exit; }
include '../../../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tipe_kamar WHERE id_tipe = '$id'");
$data = mysqli_fetch_assoc($query);

// Bagian Logika Update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_tipe']);
    $harga = $_POST['harga'];
    $fasilitas = mysqli_real_escape_string($conn, $_POST['fasilitas']);

    $update = mysqli_query($conn, "UPDATE tipe_kamar SET nama_tipe='$nama', harga='$harga', fasilitas='$fasilitas' WHERE id_tipe='$id'");
    
    // Header minimal agar SweetAlert bisa muncul sebelum redirect
    echo '<!DOCTYPE html><html><head><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">';
    echo '<style>body { font-family: "Plus Jakarta Sans", sans-serif; background: #f8fafc; }</style></head><body>';

    if ($update) {
        echo "
        <script>
        Swal.fire({
            title: 'Berhasil Diperbarui!',
            text: 'Data kategori kamar telah disinkronkan ke sistem.',
            icon: 'success',
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Kembali',
            customClass: { popup: 'rounded-4 border-0 shadow-lg' }
        }).then(() => {
            window.location.href = 'index.php';
        });
        </script>";
        exit;
    }
    echo '</body></html>';
}

include '../../../layout/header.php';
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Kategori</a></li>
                    <li class="breadcrumb-item active text-primary fw-bold" aria-current="page">Edit Tipe</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 24px;">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-4 me-3">
                            <i class="fas fa-edit text-primary"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-dark">Konfigurasi Tipe</h4>
                            <p class="text-muted small mb-0">Sesuaikan nama, harga, dan fasilitas unit hotel.</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">NAMA TIPE UNIT</label>
                                <input type="text" name="nama_tipe" class="form-control border-0 bg-light py-3 px-4" 
                                       style="border-radius: 12px;" value="<?= $data['nama_tipe']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted">HARGA / MALAM (IDR)</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light py-3 px-3" style="border-radius: 12px 0 0 12px;">Rp</span>
                                    <input type="number" name="harga" class="form-control border-0 bg-light py-3 px-4" 
                                           style="border-radius: 0 12px 12px 0;" value="<?= $data['harga']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">FASILITAS UTAMA</label>
                            <textarea name="fasilitas" class="form-control border-0 bg-light py-3 px-4" 
                                      style="border-radius: 12px;" rows="4" placeholder="Gunakan tanda koma (,) untuk memisahkan fasilitas..."><?= $data['fasilitas']; ?></textarea>
                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <a href="index.php" class="btn btn-light py-3 px-4 flex-fill fw-bold" 
                               style="border-radius: 15px; color: #64748b;">Batal</a>
                            <button type="submit" name="update" class="btn btn-primary py-3 px-4 flex-fill fw-bold shadow-sm" 
                                    style="border-radius: 15px; background: #0f172a; border: none;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <p class="text-center text-muted small mt-4">Grand Luminary Hotel System &copy; 2026</p>
        </div>
    </div>
</div>

<?php include '../../../layout/footer.php'; ?>