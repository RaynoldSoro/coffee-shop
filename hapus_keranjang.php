<?php
session_start();

// 1. Cek apakah kunci (key/indeks) item dikirimkan melalui URL
if (isset($_GET['key'])) {
    // Ambil key (indeks) dari URL
    $key_to_delete = $_GET['key'];

    // 2. Cek apakah key tersebut benar-benar ada di dalam array keranjang
    if (isset($_SESSION['keranjang'][$key_to_delete])) {
        
        // 3. Hapus elemen array menggunakan unset()
        unset($_SESSION['keranjang'][$key_to_delete]);
        
        // CATATAN: unset() tidak akan mengurutkan ulang (re-index) array.
        // Ini bagus karena key yang kita gunakan adalah indeks array!
    }
}

// 4. Redirect kembali ke halaman POS untuk melihat keranjang yang sudah diperbarui
header("Location: pos.php");
exit();
?>