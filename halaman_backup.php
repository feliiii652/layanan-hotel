<?php
require_once 'lib/functions.php';
$pesan = "";

if (isset($_POST['klik_backup'])) {
    $hasil = backupDatabaseSimple('hotel_backup');
    if ($hasil['success']) {
        $pesan = "Database telah berhasil dibackup: " . $hasil['file']; // Sesuai Tugas poin 2 [cite: 563]
    }
}

// Ambil daftar file di folder backups untuk ditampilkan [cite: 564]
$daftar_file = is_dir('backups') ? array_diff(scandir('backups'), array('.', '..')) : [];
?>

<!DOCTYPE html>
<html>
<head><title>Tugas Backup Data</title></head>
<body>
    <h2>Menu Backup Data</h2> <form method="post">
        <button type="submit" name="klik_backup">Proses Backup Sekarang</button>
    </form>

    <?php if ($pesan): ?>
        <p style="color: green;"><strong><?php echo $pesan; ?></strong></p> <?php endif; ?>

    <h3>Daftar File Backup di Layar</h3> <ul>
        <?php foreach ($daftar_file as $file): ?>
            <li><?php echo $file; ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>