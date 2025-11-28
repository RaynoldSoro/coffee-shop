<?php
// Kode debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Sertakan koneksi database (Path harus benar dari root)
include 'config/koneksi.php'; 

// 2. Cek apakah ID menu dikirimkan
if (isset($_GET['id'])) {
    $id_menu = mysqli_real_escape_string($koneksi, $_GET['id']); // Pengamanan input

    // 3. Query DELETE SQL
    $query_delete = "DELETE FROM menu WHERE id_menu='$id_menu'";
    $result_delete = mysqli_query($koneksi, $query_delete);

    // 4. Cek hasil query dan redirect
    if ($result_delete) {
        header("Location: menu.php?status=delete_sukses");
        exit(); 
    } else {
        die("Gagal menghapus data menu: " . mysqli_error($koneksi));
    }
} else {
    header("Location: menu.php");
    exit();
}
?>