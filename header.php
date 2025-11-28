<?php
// Pastikan sesi sudah dimulai di setiap halaman yang membutuhkannya
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Sertakan koneksi database. Path ini diasumsikan BENAR dari root.
include 'config/koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title><?php echo $page_title ?? 'Sistem POS'; ?> | Coffee Shop POS</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="menu.php">☕ Coffee POS</a>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="menu.php">Menu (CRUD)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pos.php">Sistem Penjualan (POS)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="laporan_transaksi.php">Laporan</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">