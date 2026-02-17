<?php
// lib/functions.php

function backupDatabaseSimple($backupName, $backupDir = 'backups') {
    // Sesuaikan dengan database Laragon kamu
    $dbHost = 'localhost';
    $dbUser = 'root';
    $dbPass = ''; 
    $dbName = 'hotel2'; // Ganti dengan nama database yang kamu pakai tadi
    $dbPort = '3306';

    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    // Nama file otomatis ada Tanggal dan Jam [cite: 56, 89]
    $filename = $backupName . '_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backupDir . '/' . $filename;

    // Perintah mysqldump untuk backup [cite: 93]
    $command = sprintf(
        'mysqldump --host=%s --port=%s --user=%s --password=%s %s > %s',
        escapeshellarg($dbHost),
        escapeshellarg($dbPort),
        escapeshellarg($dbUser),
        escapeshellarg($dbPass),
        escapeshellarg($dbName),
        escapeshellarg($filepath)
    );

    exec($command, $output, $returnCode);

    if ($returnCode === 0) {
        return ['success' => true, 'file' => $filename];
    }
    return ['success' => false];
}