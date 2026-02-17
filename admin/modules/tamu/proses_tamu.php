<?php
session_start();
include '../../../config/koneksi.php';

// Proteksi Keamanan: Hanya yang sudah login yang bisa akses proses ini
if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

$role = $_SESSION['role'];

// --- LOGIKA 1: TAMBAH TAMU BARU ---
if (isset($_POST['simpan'])) {
    // Ambil data dan bersihkan (Inisiatif Cerdas: Cegah SQL Injection)
    $nik        = mysqli_real_escape_string($conn, $_POST['nik']);
    $nama_tamu  = mysqli_real_escape_string($conn, $_POST['nama_tamu']);
    $no_telp    = mysqli_real_escape_string($conn, $_POST['no_telp']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);

    // Cek apakah NIK sudah terdaftar (Biar data tidak duplikat)
    $cek_nik = mysqli_query($conn, "SELECT nik FROM tamu WHERE nik = '$nik'");
    if (mysqli_num_rows($cek_nik) > 0) {
        $_SESSION['error_msg'] = "NIK $nik sudah terdaftar di sistem!";
        header("Location: index.php");
        exit;
    }

    $query = "INSERT INTO tamu (nik, nama_tamu, no_telp, email) 
              VALUES ('$nik', '$nama_tamu', '$no_telp', '$email')";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success_msg'] = "Tamu $nama_tamu berhasil diregistrasi!";
    } else {
        $_SESSION['error_msg'] = "Gagal menyimpan data tamu.";
    }
    header("Location: index.php");
    exit;
}

// --- LOGIKA 2: HAPUS DATA TAMU (HANYA ADMIN) ---
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    // Inisiatif Cerdas: Cek Hak Akses
    if ($role !== 'admin') {
        $_SESSION['error_msg'] = "Akses ditolak! Hanya Admin yang boleh menghapus data.";
        header("Location: index.php");
        exit;
    }

    $id = $_GET['id'];
    $query = "DELETE FROM tamu WHERE id_tamu = '$id'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['success_msg'] = "Data pelanggan berhasil dihapus.";
    } else {
        $_SESSION['error_msg'] = "Gagal menghapus data.";
    }
    header("Location: index.php");
    exit;
}