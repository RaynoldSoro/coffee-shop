<?php
session_start();
include 'config/koneksi.php'; 

// Inisialisasi keranjang jika belum ada (wajib)
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = array();
}

if (isset($_GET['id'])) {
    $id_menu = $_GET['id'];
    $found = false;

    // --- 1. Cek apakah menu sudah ada di keranjang ---
    foreach ($_SESSION['keranjang'] as $key => $item) {
        if ($item['id_menu'] == $id_menu) {
            // Item ditemukan, tambahkan jumlah beli (kuantitas)
            $_SESSION['keranjang'][$key]['jumlah_beli'] += 1;
            $found = true;
            break; 
        }
    }

    // --- 2. Jika item belum ada (Baru), tambahkan item baru ---
    if (!$found) {
        $query = "SELECT nama_menu, harga_satuan FROM menu WHERE id_menu='$id_menu'";
        $result = mysqli_query($koneksi, $query);

        if ($row = mysqli_fetch_assoc($result)) {
            $item_baru = array(
                'id_menu' => $id_menu,
                'nama_menu' => $row['nama_menu'],
                'harga_satuan' => $row['harga_satuan'],
                'jumlah_beli' => 1 
            );
            $_SESSION['keranjang'][] = $item_baru;
        }
    }
}

// Redirect kembali ke halaman POS
header("Location: pos.php");
exit();
?>