<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}
include '../../../config/koneksi.php';
include '../../../layout/header.php';
?>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h4 class="fw-bold text-primary"><i class="fas fa-key me-2"></i>Form Check-In Tamu</h4>
                </div>
                <div class="card-body p-4">
                    <form action="proses_simpan.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">PILIH TAMU TERDAFTAR</label>
                                <select name="id_tamu" class="form-select bg-light border-0" required>
                                    <option value="">-- Cari Nama Tamu --</option>
                                    <?php
                                    $tamu = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama_tamu ASC");
                                    while ($t = mysqli_fetch_assoc($tamu)) {
                                        echo "<option value='" . $t['id_tamu'] . "'>" . $t['nama_tamu'] . " (NIK: " . $t['nik'] . ")</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">PILIH NOMOR KAMAR</label>
                                <select name="id_kamar" id="id_kamar" class="form-select bg-light border-0" onchange="hitungTotal()" required>
                                    <option value="">-- Kamar Tersedia --</option>
                                    <?php
                                    $kamar = mysqli_query($conn, "SELECT kamar.*, tipe_kamar.nama_tipe, tipe_kamar.harga 
                                                                  FROM kamar 
                                                                  JOIN tipe_kamar ON kamar.id_tipe = tipe_kamar.id_tipe 
                                                                  WHERE kamar.status = 'Tersedia'");
                                    while ($k = mysqli_fetch_assoc($kamar)) {
                                        echo "<option value='" . $k['id_kamar'] . "' data-harga='" . $k['harga'] . "'>Kamar " . $k['nomor_kamar'] . " - " . $k['nama_tipe'] . " (Rp " . number_format($k['harga']) . ")</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">TANGGAL CHECK-IN</label>
                                <input type="date" name="tgl_checkin" id="tgl_checkin" class="form-control"
                                    value="<?= date('Y-m-d'); ?>" required onchange="hitungTotal()">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">TANGGAL CHECK-OUT</label>
                                <input type="date" name="tgl_checkout" id="tgl_checkout" class="form-control"
                                    required onchange="hitungTotal()">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted">DURASI (MALAM)</label>
                                <input type="text" id="durasi_tampil" class="form-control bg-light border-0 fw-bold" readonly value="0 Malam">
                            </div>

                            <div class="col-12 mt-4">
                                <div class="p-4 bg-primary bg-opacity-10 rounded-3 d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">TOTAL PEMBAYARAN:</span>
                                    <h2 class="fw-bold text-primary mb-0" id="display_total">Rp 0</h2>
                                    <input type="hidden" name="total_bayar" id="total_bayar_input">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="index.php" class="btn btn-light px-4 flex-fill">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 flex-fill shadow-sm fw-bold">PROSES CHECK-IN</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function hitungTotal() {
        // Ambil elemen
        const tglInVal = document.getElementById('tgl_checkin').value;
        const tglOutVal = document.getElementById('tgl_checkout').value;
        const selectKamar = document.getElementById('id_kamar');
        const selectedOption = selectKamar.options[selectKamar.selectedIndex];
        
        // Pastikan kamar dan tanggal sudah dipilih
        if (tglInVal && tglOutVal && selectedOption.value !== "") {
            const tglIn = new Date(tglInVal);
            const tglOut = new Date(tglOutVal);
            const hargaPerMalam = selectedOption.getAttribute('data-harga');

            // Hitung selisih hari
            const selisihWaktu = tglOut - tglIn;
            const selisihHari = Math.ceil(selisihWaktu / (1000 * 60 * 60 * 24));

            if (selisihHari > 0) {
                const total = selisihHari * hargaPerMalam;
                document.getElementById('durasi_tampil').value = selisihHari + " Malam";
                document.getElementById('display_total').innerText = "Rp " + total.toLocaleString('id-ID');
                document.getElementById('total_bayar_input').value = total;
            } else {
                // Jika tanggal check-out mendahului check-in
                document.getElementById('durasi_tampil').value = "Tanggal Tidak Valid";
                document.getElementById('display_total').innerText = "Rp 0";
                document.getElementById('total_bayar_input').value = 0;
            }
        } else {
            // Jika data belum lengkap
            document.getElementById('durasi_tampil').value = "0 Malam";
            document.getElementById('display_total').innerText = "Rp 0";
            document.getElementById('total_bayar_input').value = 0;
        }
    }

    // Jalankan hitungTotal saat halaman pertama kali dibuka (untuk set durasi awal jika ada value)
    window.onload = hitungTotal;
</script>

<?php include '../../../layout/footer.php'; ?>