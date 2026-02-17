<?php
session_start();
include '../../../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../../login.php");
    exit;
}

$role = $_SESSION['role'];

// --- PROSES TAMBAH UNIT (DENGAN CEK DUPLIKAT) ---
if (isset($_POST['proses_tambah'])) {
    $nomor = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
    $id_tipe = $_POST['id_tipe'];
    $status = $_POST['status'];

    // Cek double sekali lagi (Keamanan ekstra)
    $cek = mysqli_query($conn, "SELECT * FROM kamar WHERE nomor_kamar = '$nomor'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Error: Nomor $nomor sudah terdaftar!'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO kamar (nomor_kamar, id_tipe, status) VALUES ('$nomor', '$id_tipe', '$status')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=success");
    }
    exit;
}

// --- PROSES UPDATE STATUS ---
// --- LOGIKA EDIT UNIT KAMAR ---
// --- LOGIKA UPDATE STATUS UNIT ---
if (isset($_GET['action']) && $_GET['action'] == 'edit_status') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);

    $update = mysqli_query($conn, "UPDATE kamar SET status = '$status' WHERE id_kamar = '$id'");

    if ($update) {
        // Kembali ke index dengan pesan sukses
        header("Location: index.php?msg=status_updated");
    } else {
        header("Location: index.php?msg=error");
    }
    exit;
}

// --- PROSES HAPUS ---
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar = '$id'");
    header("Location: index.php?msg=deleted");
    exit;
}
