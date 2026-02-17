<?php
include '../../../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT r.*, t.nama_tamu, t.nik, k.nomor_kamar, tk.nama_tipe, tk.harga 
                              FROM reservasi r 
                              JOIN tamu t ON r.id_tamu = t.id_tamu 
                              JOIN kamar k ON r.id_kamar = k.id_kamar
                              JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
                              WHERE r.id_reservasi = '$id'");
$data = mysqli_fetch_assoc($query);

// Hitung Durasi
$tgl1 = new DateTime($data['tgl_checkin']);
$tgl2 = new DateTime($data['tgl_checkout']);
$durasi = $tgl1->diff($tgl2)->days;
if($durasi == 0) $durasi = 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= $data['nama_tamu']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', serif; background: white; }
        .invoice-box { padding: 30px; border: 1px solid #eee; max-width: 800px; margin: auto; }
        .header-hotel { border-bottom: 3px double #333; margin-bottom: 20px; padding-bottom: 10px; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
            .invoice-box { border: none; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="container my-5">
    <div class="invoice-box">
        <div class="header-hotel text-center">
            <h2 class="fw-bold">GRAND LUMINARY HOTEL</h2>
            <p class="mb-0">Jl. Perjuangan No. 1, Cirebon - Jawa Barat</p>
            <p class="small">Email: info@luminaryhotel.com | Telp: (0231) 123456</p>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <h5 class="fw-bold">INVOICE TO:</h5>
                <p class="mb-0"><?= $data['nama_tamu']; ?></p>
                <p class="text-muted small">NIK: <?= $data['nik']; ?></p>
            </div>
            <div class="col-6 text-end">
                <h5 class="fw-bold">DETAILS:</h5>
                <p class="mb-0">Invoice No: #RL-<?= $data['id_reservasi']; ?></p>
                <p class="mb-0">Date: <?= date('d/m/Y'); ?></p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="bg-light">
                <tr>
                    <th>Deskripsi Layanan</th>
                    <th class="text-center">Durasi</th>
                    <th class="text-end">Harga/Malam</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        Menginap di Kamar <b><?= $data['nomor_kamar']; ?></b><br>
                        <small class="text-muted">Tipe: <?= $data['nama_tipe']; ?></small><br>
                        <small class="text-muted">Check-in: <?= date('d M Y', strtotime($data['tgl_checkin'])); ?></small><br>
                        <small class="text-muted">Check-out: <?= date('d M Y', strtotime($data['tgl_checkout'])); ?></small>
                    </td>
                    <td class="text-center"><?= $durasi; ?> Malam</td>
                    <td class="text-end">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></td>
                    <td class="text-end">Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">TOTAL TAGIHAN</th>
                    <th class="text-end text-primary">Rp <?= number_format($data['total_bayar'], 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>

        <div class="mt-5 row">
            <div class="col-8">
                <p class="small"><b>Catatan:</b><br>Terima kasih telah memilih Grand Luminary Hotel sebagai tempat peristirahatan Anda. Semoga perjalanan Anda menyenangkan!</p>
            </div>
            <div class="col-4 text-center">
                <p class="mb-5">Resepsionis,</p>
                <br>
                <p class="fw-bold mt-4">( ................................ )</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary px-4"><i class="fas fa-print me-2"></i>Cetak Sekarang</button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-4">Tutup Halaman</button>
    </div>
</div>

</body>
</html>