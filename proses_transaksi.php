<?php
// Wajib di paling atas untuk memastikan data keranjang tersedia
session_start();
// Tiga baris ini untuk debugging, pastikan terlihat jika ada error
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sertakan koneksi database
include 'config/koneksi.php'; 

// Cek apakah keranjang kosong
if (empty($_SESSION['keranjang'])) {
    header("Location: pos.php");
    exit();
}

// === TAHAP 1: Hitung Total Bayar dari SESSION (Ini adalah kunci!) ===
$total_bayar = 0;
foreach ($_SESSION['keranjang'] as $item) {
    // Pastikan item adalah array sebelum dihitung
    if (is_array($item) && isset($item['harga_satuan']) && isset($item['jumlah_beli'])) {
        $total_bayar += $item['harga_satuan'] * $item['jumlah_beli'];
    }
}

$pesan_status = '';

// === TAHAP 2: LOGIKA PEMROSESAN TRANSAKSI (Ketika Form Pembayaran di-submit) ===
if (isset($_POST['submit_bayar'])) {
    $uang_bayar = (float)$_POST['uang_bayar']; 
    $kembalian = $uang_bayar - $total_bayar;

    if ($kembalian < 0) {
        $pesan_status = '<div class="alert alert-danger">Uang yang dibayarkan kurang! Kurang Rp. ' . number_format(abs($kembalian), 0, ',', '.') . '</div>';
    } else {
        // --- A. INSERT KE TABEL TRANSAKSI (MASTER) ---
        $tanggal_waktu = date('Y-m-d H:i:s');
        
        $query_transaksi = "INSERT INTO transaksi (tanggal_waktu, total_bayar, uang_bayar, kembalian) 
                            VALUES ('$tanggal_waktu', '$total_bayar', '$uang_bayar', '$kembalian')";
        
        $result_transaksi = mysqli_query($koneksi, $query_transaksi);
        
        if ($result_transaksi) {
            $id_transaksi_baru = mysqli_insert_id($koneksi);

            // --- B. INSERT KE TABEL RINCIAN_TRANSAKSI (DETAIL) ---
            $success_detail = true;
            foreach ($_SESSION['keranjang'] as $item) {
                $id_menu = $item['id_menu'];
                $jumlah_beli = $item['jumlah_beli'];
                $subtotal_item = $item['harga_satuan'] * $jumlah_beli;

                $query_rincian = "INSERT INTO rincian_transaksi (id_transaksi, id_menu, jumlah_beli, subtotal_item)
                                  VALUES ('$id_transaksi_baru', '$id_menu', '$jumlah_beli', '$subtotal_item')";
                
                if (!mysqli_query($koneksi, $query_rincian)) {
                    $success_detail = false;
                }
            }

            if ($success_detail) {
                // Hapus keranjang setelah sukses
                unset($_SESSION['keranjang']);

                // Konfirmasi Sukses
                $pesan_status = '
                    <div class="alert alert-success text-center">
                        <h4>✅ Transaksi Berhasil!</h4>
                        <p>Total Bayar: **Rp. ' . number_format($total_bayar, 0, ',', '.') . '**</p>
                        <p>Uang Bayar: Rp. ' . number_format($uang_bayar, 0, ',', '.') . '</p>
                        <p class="fw-bold">Kembalian Anda: **Rp. ' . number_format($kembalian, 0, ',', '.') . '**</p>
                        <a href="laporan_transaksi.php" class="btn btn-info w-100 mt-2">Lihat di Laporan</a>
                        <a href="pos.php" class="btn btn-primary w-100 mt-2">Transaksi Baru</a>
                    </div>
                ';
            } else {
                mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi='$id_transaksi_baru'");
                $pesan_status = '<div class="alert alert-danger">Gagal menyimpan rincian transaksi.</div>';
            }
        } else {
            $pesan_status = '<div class="alert alert-danger">Gagal menyimpan master transaksi: ' . mysqli_error($koneksi) . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Transaksi | Coffee Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg mx-auto" style="max-width: 500px;">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">💵 Konfirmasi Pembayaran</h4>
            </div>
            <div class="card-body">
                <?= $pesan_status ?>

                <?php if (!str_contains($pesan_status, 'Transaksi Berhasil')) : ?>
                    <table class="table">
                        <tr>
                            <td class="fw-bold">TOTAL BELANJA</td>
                            <td class="text-end fw-bold fs-4 text-danger">Rp. <?= number_format($total_bayar, 0, ',', '.') ?></td>
                        </tr>
                    </table>
                    
                    <form method="POST" action="proses_transaksi.php">
                        <div class="mb-3">
                            <label for="uang_bayar" class="form-label fs-5">Uang Bayar (Rp)</label>
                            <input type="number" class="form-control form-control-lg" id="uang_bayar" name="uang_bayar" min="<?= ceil($total_bayar) ?>" required>
                        </div>
                        
                        <button type="submit" name="submit_bayar" class="btn btn-success btn-lg w-100">Proses Pembayaran</button>
                        <a href="pos.php" class="btn btn-secondary w-100 mt-2">Batalkan Transaksi</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>