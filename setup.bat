@echo off
echo ==========================================
echo SETUP PROJECT PELAYANAN HOTEL - DB_HOTEL
echo ==========================================

:: Membuat Struktur Folder Profesional
mkdir assets\css assets\js assets\img
mkdir config
mkdir admin\modules\kamar admin\modules\tamu admin\modules\reservasi
mkdir layout
mkdir includes

:: Membuat File Koneksi Database
echo ^<?php > config/koneksi.php
echo $host = "localhost"; >> config/koneksi.php
echo $user = "root"; >> config/koneksi.php
echo $pass = ""; >> config/koneksi.php
echo $db   = "db_hotel"; >> config/koneksi.php
echo $conn = mysqli_connect($host, $user, $pass, $db); >> config/koneksi.php
echo "if (!$conn) { die('Koneksi Gagal: ' . mysqli_connect_error()); }" >> config/koneksi.php
echo ?^> >> config/koneksi.php

:: Membuat File CSS Dasar (Modern Look)
echo :root { --primary: #2c3e50; --accent: #3498db; } > assets/css/style.css
echo body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; } >> assets/css/style.css
echo .sidebar { width: 250px; background: var(--primary); height: 100vh; color: white; position: fixed; } >> assets/css/style.css
echo .content { margin-left: 250px; padding: 20px; } >> assets/css/style.css

:: Membuat File Index Utama (Dashboard)
echo ^<?php include 'layout/header.php'; ?^> > index.php
echo ^<div class="content"^> >> index.php
echo     ^<h1^>Selamat Datang di Sistem Pelayanan Hotel^</h1^> >> index.php
echo     ^<p^>Kelola kamar dan tamu dengan mudah.^</p^> >> index.php
echo ^</div^> >> index.php
echo ^<?php include 'layout/footer.php'; ?^> >> index.php

:: Membuat Header & Footer
echo ^<html^>^<head^>^<link rel="stylesheet" href="assets/css/style.css"^>^<title^>Hotel Pro^</title^>^<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"^>^</head^>^<body^> > layout/header.php
echo ^<div class="sidebar"^>^<h3 class="p-3"^>Hotel Pro^</h3^>^<ul class="nav flex-column"^>^<li class="nav-item"^>^<a class="nav-link text-white" href="#"^>Dashboard^</a^>^</li^>^<li class="nav-item"^>^<a class="nav-link text-white" href="#"^>Kamar^</a^>^</li^>^</ul^>^</div^> >> layout/header.php

echo ^</body^>^</html^> > layout/footer.php

echo Proyek berhasil dibuat dengan struktur profesional!
pause