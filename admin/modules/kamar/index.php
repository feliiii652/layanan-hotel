<?php
session_start();
include '../../../config/koneksi.php';
include '../../../layout/header.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

$role = $_SESSION['role'];

// --- 1. JALANKAN QUERY DI ATAS AGAR TOTAL BISA DIHITUNG ---
$sql_kamar = "SELECT kamar.*, tipe_kamar.nama_tipe, tipe_kamar.harga 
              FROM kamar 
              JOIN tipe_kamar ON kamar.id_tipe = tipe_kamar.id_tipe";
$res_kamar = mysqli_query($conn, $sql_kamar);
$total_unit = mysqli_num_rows($res_kamar); // Sekarang ini tidak akan error lagi
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Manajemen Unit Kamar</h3>
            <p class="text-muted small">Total Unit: <?= $total_unit; ?> Kamar Terdaftar</p>
        </div>
        <button class="btn btn-primary shadow-sm px-4" style="border-radius: 10px;" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle me-2"></i>Tambah Unit Baru
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No. Kamar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga / Malam</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($d = mysqli_fetch_assoc($res_kamar)) :
                        $status = $d['status'];
                        $badge = ($status == 'Tersedia') ? 'success' : (($status == 'Terisi') ? 'danger' : 'warning');
                    ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?= $d['nomor_kamar']; ?></td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary"><?= $d['nama_tipe']; ?></span></td>
                            <td class="fw-semibold">Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $badge; ?> rounded-pill px-3">
                                    <i class="fas fa-<?= ($status == 'Tersedia') ? 'check-circle' : (($status == 'Terisi') ? 'user-check' : 'tools'); ?> me-1"></i>
                                    <?= strtoupper($status); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <?php if ($role == 'admin') : ?>
                                    <button class="btn btn-sm btn-outline-info rounded-circle me-1"
                                        onclick="editStatusKamar(<?= $d['id_kamar']; ?>, '<?= $d['nomor_kamar']; ?>', '<?= $d['status']; ?>')"
                                        title="Update Status">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <a href="javascript:void(0)" onclick="hapusKamar(<?= $d['id_kamar']; ?>)" class="btn btn-sm btn-outline-danger rounded-circle">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php else : ?>
                                    <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="editStatusKamar(<?= $d['id_kamar']; ?>, '<?= $d['nomor_kamar']; ?>', '<?= $d['status']; ?>')">
                                        <i class="fas fa-sync-alt me-1"></i> Update Status
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Tambah Unit Kamar Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses_kamar.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">TIPE KAMAR</label>
                        <select name="id_tipe" id="pilih_tipe" class="form-select rounded-3" onchange="generateNomorKamar()" required>
                            <option value="" disabled selected>-- Pilih Tipe --</option>
                            <?php
                            $tipe = mysqli_query($conn, "SELECT * FROM tipe_kamar");
                            while ($t = mysqli_fetch_assoc($tipe)): ?>
                                <option value="<?= $t['id_tipe']; ?>"><?= $t['nama_tipe']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NOMOR KAMAR (OTOMATIS LANTAI)</label>
                        <select name="nomor_kamar" id="nomor_kamar_dropdown" class="form-select rounded-3" required disabled>
                            <option value="">Pilih Tipe Terlebih Dahulu</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">STATUS AWAL</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Kotor">Kotor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="proses_tambah" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Unit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function generateNomorKamar() {
        const tipe = document.getElementById('pilih_tipe').value;
        const dropdown = document.getElementById('nomor_kamar_dropdown');
        dropdown.innerHTML = '<option value="">Memuat nomor...</option>';
        dropdown.disabled = false;

        // Mengambil data nomor yang sudah ada di database lewat AJAX
        fetch('ambil_nomor_tersedia.php?id_tipe=' + tipe)
            .then(response => response.json())
            .then(data => {
                dropdown.innerHTML = '<option value="">-- Pilih Nomor Kamar --</option>';
                data.forEach(nomor => {
                    const opt = document.createElement('option');
                    opt.value = nomor;
                    opt.text = 'Kamar ' + nomor;
                    dropdown.add(opt);
                });
                if (data.length === 0) {
                    dropdown.innerHTML = '<option value="">Lantai ini sudah penuh!</option>';
                }
            });
    }

    function editUnitKamar(id, nomor, id_tipe, status) {
        Swal.fire({
            title: 'Edit Unit Kamar',
            html: `
            <div class="text-start">
                <label class="small fw-bold text-muted">NOMOR KAMAR</label>
                <input id="swal-input1" class="swal2-input mt-1 mb-3" value="${nomor}">
                
                <label class="small fw-bold text-muted">STATUS UNIT</label>
                <select id="swal-input2" class="swal2-input mt-1">
                    <option value="Tersedia" ${status == 'Tersedia' ? 'selected' : ''}>Tersedia</option>
                    <option value="Terisi" ${status == 'Terisi' ? 'selected' : ''}>Terisi</option>
                    <option value="Kotor" ${status == 'Kotor' ? 'selected' : ''}>Kotor</option>
                </select>
            </div>
        `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Simpan Perubahan',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                return {
                    nomor: document.getElementById('swal-input1').value,
                    status: document.getElementById('swal-input2').value
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const newNomor = encodeURIComponent(result.value.nomor);
                const newStatus = result.value.status;
                window.location.href = `proses_kamar.php?action=edit&id=${id}&nomor=${newNomor}&status=${newStatus}`;
            }
        });
    }
</script>
<script>
    function editStatusKamar(id, nomor, status) {
        // Membersihkan nomor dari karakter pagar agar tidak duplikat di judul
        const nomorBersih = nomor.replace(/#/g, '');

        Swal.fire({
            title: 'Update Status Unit',
            html: `
            <div class="p-3 mt-2">
                <div class="text-center mb-4">
                    <h1 class="display-4 fw-bold text-primary mb-1">#${nomorBersih}</h1>
                    <span class="badge bg-light text-muted border px-3 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-info-circle me-1"></i> Nomor unit bersifat tetap
                    </span>
                </div>
                
                <div class="text-start mt-4">
                    <label class="small fw-bold text-muted mb-2 d-block text-uppercase tracking-wider">Kondisi Unit Saat Ini:</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-4">
                            <i class="fas fa- concierge-bell text-primary"></i>
                        </span>
                        <select id="swal-status" class="form-select form-select-lg border-start-0 rounded-end-4 shadow-sm" style="font-size: 1rem;">
                            <option value="Tersedia" ${status == 'Tersedia' ? 'selected' : ''}>✅ TERSEDIA (Siap Sewa)</option>
                            <option value="Terisi" ${status == 'Terisi' ? 'selected' : ''}>👤 TERISI (Check-In)</option>
                            <option value="Kotor" ${status == 'Kotor' ? 'selected' : ''}>🧹 KOTOR (Perlu Pembersihan)</option>
                        </select>
                    </div>
                </div>
            </div>
        `,
            showCancelButton: true,
            confirmButtonColor: '#0f172a', // Navy Grand Luminary
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: '<span class="px-3">Simpan Perubahan</span>',
            cancelButtonText: '<span class="text-dark">Batal</span>',
            reverseButtons: true, // Tombol Batal di kiri, Simpan di kanan
            customClass: {
                popup: 'rounded-5 shadow-lg border-0',
                confirmButton: 'btn btn-primary rounded-pill py-2',
                cancelButton: 'btn btn-light rounded-pill py-2'
            },
            preConfirm: () => {
                return document.getElementById('swal-status').value;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `proses_kamar.php?action=edit_status&id=${id}&status=${result.value}`;
            }
        });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function updateStatus(id) {
        Swal.fire({
            title: 'Update Status Kamar',
            input: 'select',
            inputOptions: {
                'Tersedia': 'Tersedia',
                'Kotor': 'Kotor',
                'Terisi': 'Terisi'
            },
            showCancelButton: true,
            confirmButtonColor: '#0f172a',
            confirmButtonText: 'Simpan'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'proses_kamar.php?action=update_status&id=' + id + '&status=' + result.value;
            }
        })
    }

    function hapusKamar(id) {
        Swal.fire({
            title: 'Hapus Unit?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'proses_kamar.php?action=hapus&id=' + id;
            }
        })
    }
</script>

<?php include '../../../layout/footer.php'; ?>