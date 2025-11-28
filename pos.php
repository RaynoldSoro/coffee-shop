<?php
// Menggunakan header.php (otomatis include koneksi dan CDN CSS)
$page_title = 'Sistem Penjualan (POS)';
include 'header.php'; 

// Query untuk mengambil semua menu, diurutkan berdasarkan kategori
$query = "SELECT id_menu, nama_menu, harga_satuan, kategori FROM menu ORDER BY kategori, nama_menu";
$result = mysqli_query($koneksi, $query);

// Tambahkan pengecekan error query yang solid
if (!$result) {
    die("Query Error saat mengambil Menu: " . mysqli_error($koneksi));
}

// Hitung Grand Total dari keranjang (session)
$grand_total = 0;
if (!empty($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        if (is_array($item)) {
            $grand_total += $item['harga_satuan'] * $item['jumlah_beli'];
        }
    }
}
?>

<h2>Sistem Penjualan</h2>
<div class="row">
    
    <div class="col-8">
        <h4 class="mb-3">Pilih Item Menu:</h4>
        <div class="row">
            <?php 
            $menu_count = 0;
            while ($row = mysqli_fetch_assoc($result)) : 
                $menu_count++;
            ?>
                <div class="col-md-3 mb-4">
                    <a href="tambahkan_keranjang.php?id=<?= $row['id_menu'] ?>" class="card text-center bg-light shadow-sm text-dark text-decoration-none h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row['nama_menu'] ?></h5>
                            <p class="card-text text-muted mb-0"><?= $row['kategori'] ?></p>
                            <h4 class="text-success mt-1">Rp. <?= number_format($row['harga_satuan'], 0, ',', '.') ?></h4>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
            <?php if ($menu_count == 0) : ?>
                <div class="col-12 text-center text-danger">
                    **TIDAK ADA MENU:** Belum ada menu yang ditambahkan ke database.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-4">
        <h4 class="mb-3">Keranjang Belanja</h4>
        <div class="card p-3 shadow-lg">
            
            <?php if (!empty($_SESSION['keranjang'])) : ?>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['keranjang'] as $key => $item) : 
                            $subtotal = $item['harga_satuan'] * $item['jumlah_beli'];
                        ?>
                            <tr>
                                <td><?= $item['nama_menu'] ?></td>
                                <td class="text-center"><?= $item['jumlah_beli'] ?></td>
                                <td class="text-end">Rp. <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td>
                                    <a href="hapus_keranjang.php?key=<?= $key ?>" class="text-danger" title="Hapus"><small>X</small></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>TOTAL BELANJA:</span>
                    <span class="text-danger">Rp. <?= number_format($grand_total, 0, ',', '.') ?></span>
                </div>
                
                <div class="mt-3">
                    <a href="proses_transaksi.php" class="btn btn-success w-100 btn-lg">💰 Lanjutkan Pembayaran</a>
                </div>

            <?php else : ?>
                <p class="text-muted text-center">Keranjang masih kosong. Silakan pilih menu di samping.</p>
            <?php endif; ?>
        </div>
    </div>
    
</div>

<?php
// Menggunakan footer.php
include 'footer.php'; 
?>