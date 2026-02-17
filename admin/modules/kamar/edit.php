<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: ../../../login.php"); exit; }
include '../../../config/koneksi.php';

// Ambil data yang akan diedit
$id = $_GET['id'];
$edit = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar = '$id'");
$data = mysqli_fetch_assoc($edit);

// Proses Update jika tombol ditekan
if (isset($_POST['update'])) {
    $nomor = $_POST['nomor_kamar'];
    $tipe  = $_POST['id_tipe'];
    $status = $_POST['status'];

    $update = mysqli_query($conn, "UPDATE kamar SET 
                nomor_kamar = '$nomor', 
                id_tipe = '$tipe', 
                status = '$status' 
                WHERE id_kamar = '$id'");

    if ($update) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location.href='index.php';</script>";
    }
}

include '../../../layout/header.php';
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 p-4">
                    <h4 class="fw-bold mb-0 text-primary">Edit Data Unit Kamar</h4>
                </div>
                <div class="card-body p-4 pt-0">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control" value="<?= $data['nomor_kamar']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tipe Kamar</label>
                            <select name="id_tipe" class="form-select" required>
                                <?php
                                $tipe_q = mysqli_query($conn, "SELECT * FROM tipe_kamar");
                                while ($t = mysqli_fetch_assoc($tipe_q)) {
                                    $selected = ($t['id_tipe'] == $data['id_tipe']) ? 'selected' : '';
                                    echo "<option value='".$t['id_tipe']."' $selected>".$t['nama_tipe']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="Tersedia" <?= ($data['status'] == 'Tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                <option value="Dibersihkan" <?= ($data['status'] == 'Dibersihkan') ? 'selected' : ''; ?>>Dibersihkan</option>
                                <option value="Terisi" <?= ($data['status'] == 'Terisi') ? 'selected' : ''; ?>>Terisi</option>
                            </select>
                        </div>
                        <div class="d-flex gap-2 mt-4">
                            <a href="index.php" class="btn btn-light px-4 flex-fill">Kembali</a>
                            <button type="submit" name="update" class="btn btn-primary px-4 flex-fill shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../../layout/footer.php'; ?>