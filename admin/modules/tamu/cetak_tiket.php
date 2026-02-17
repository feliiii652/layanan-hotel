<?php
session_start();
include '../../../config/koneksi.php';

// Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Query Join untuk mengambil data lengkap (Nama Tamu, Nomor Kamar, dan Tipe)
$query = mysqli_query($conn, "SELECT r.*, t.nama_tamu, k.nomor_kamar, tk.nama_tipe 
                               FROM reservasi r
                               JOIN tamu t ON r.id_tamu = t.id_tamu
                               JOIN kamar k ON r.id_kamar = k.id_kamar
                               JOIN tipe_kamar tk ON k.id_tipe = tk.id_tipe
                               WHERE r.id_reservasi = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { 
    echo "<script>alert('Tiket tidak ditemukan!'); window.location.href='riwayat.php';</script>"; 
    exit; 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket #<?= $data['id_reservasi']; ?> - Grand Luminary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        body { background: #f1f5f9; font-family: 'Poppins', sans-serif; padding: 20px; }
        .ticket-card {
            max-width: 450px;
            margin: auto;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: none;
        }
        .ticket-header {
            background: #0f172a;
            color: white;
            padding: 25px;
            text-align: center;
        }
        .ticket-body { padding: 30px; position: relative; }
        .dash-line { border-top: 2px dashed #e2e8f0; margin: 20px 0; position: relative; }
        .dash-line::before, .dash-line::after {
            content: '';
            position: absolute;
            top: -11px;
            width: 20px;
            height: 20px;
            background: #f1f5f9;
            border-radius: 50%;
        }
        .dash-line::before { left: -40px; }
        .dash-line::after { right: -40px; }
        .qr-area {
            width: 140px;
            height: 140px;
            background: #f8fafc;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #f1f5f9;
            border-radius: 15px;
        }
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .ticket-card { box-shadow: none; margin: 0; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="ticket-card animate__animated animate__zoomIn">
    <div class="ticket-header">
        <h5 class="fw-bold mb-1">GRAND LUMINARY HOTEL</h5>
        <small class="text-uppercase opacity-75" style="font-size: 10px; letter-spacing: 2px;">Official E-Ticket Confirmation</small>
    </div>
    
    <div class="ticket-body text-center">
        <small class="text-muted d-block mb-1">REGISTERED GUEST</small>
        <h5 class="fw-bold text-dark mb-4"><?= strtoupper($data['nama_tamu']); ?></h5>

        <div class="row g-3 text-start">
            <div class="col-6">
                <small class="text-muted d-block small">ROOM TYPE</small>
                <span class="fw-bold small"><?= $data['nama_tipe']; ?></span>
            </div>
            <div class="col-6 text-end">
                <small class="text-muted d-block small">ROOM NUMBER</small>
                <span class="fw-bold text-primary">#<?= $data['nomor_kamar']; ?></span>
            </div>
            <div class="col-6 mt-3">
                <small class="text-muted d-block small">CHECK IN</small>
                <span class="fw-bold small"><?= date('d M Y', strtotime($data['tgl_checkin'])); ?></span>
            </div>
            <div class="col-6 mt-3 text-end">
                <small class="text-muted d-block small">CHECK OUT</small>
                <span class="fw-bold small"><?= date('d M Y', strtotime($data['tgl_checkout'])); ?></span>
            </div>
        </div>

        <div class="dash-line"></div>

        <div class="qr-area">
            <i class="fas fa-qrcode fa-6x text-dark"></i>
        </div>
        
        <p class="mb-0 fw-bold text-dark small">BOOKING ID: LMNR-<?= str_pad($data['id_reservasi'], 5, '0', STR_PAD_LEFT); ?></p>
        <div class="mt-3">
            <span class="badge bg-success px-3 py-2 rounded-pill small">
                <i class="fas fa-check-circle me-1"></i> VERIFIED & PAID
            </span>
        </div>
    </div>
    
    <div class="p-4 bg-light text-center no-print">
        <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold small me-2">
            <i class="fas fa-print me-2"></i> Print Ticket
        </button>
        <a href="riwayat.php" class="btn btn-outline-secondary rounded-pill px-4 fw-bold small">
            Back
        </a>
    </div>
</div>

<p class="text-center mt-4 text-muted small no-print">
    <i class="fas fa-info-circle me-1"></i> Harap tunjukkan tiket ini saat proses Check-In.
</p>

</body>
</html>