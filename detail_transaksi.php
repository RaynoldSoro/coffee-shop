<?php
// Menggunakan header.php (otomatis include koneksi dan CSS)
$page_title = 'Detail Transaksi';
include 'header.php'; 

// 1. Ambil ID Transaksi dari URL
if (!isset($_GET['id'])) {
    header("Location: laporan_transaksi.php");
    exit;
}
$id_transaksi = $_GET['id'];

// 2. QUERY MASTER TRANSAKSI (Untuk data di bagian atas)
$query_master = "SELECT * FROM transaksi WHERE id_transaksi='$id_transaksi'";
$result_master = mysqli_query($koneksi, $query_master);

if (!$result_master || mysqli_num_rows($result_master) == 0) {
    header("Location: laporan_transaksi.php");
    exit;
}
$data_master = mysqli_fetch_assoc($result_master);


// 3. QUERY RINCIAN ITEM (JOIN rincian_transaksi dan menu)
$query_detail = "
    SELECT 
        r.jumlah_beli, 
        r.subtotal_item,
        m.nama_menu,
        m.harga_satuan
    FROM 
        rincian_transaksi r
    INNER JOIN 
        menu m ON r.id_menu = m.id_menu
    WHERE 
        r.id_transaksi = '$id_transaksi'
";
$result_detail = mysqli_query($koneksi, $query_detail);
?>

<h2>Detail Transaksi #<?= $id_transaksi ?></h2>
<a href="laporan_transaksi.php" class="btn btn-secondary mb-3">← Kembali ke Laporan</a>

<div class="card mb-4 shadow-sm">
    <div class="card-header bg-primary text-white">
        Informasi Utama
    </div>
    <div class="card-body">
        <table class="table table-borderless table-sm">
            <tr>
                <td style="width: 200px;">**Waktu Transaksi**</td>
                <td>: <?= date('d/m/Y H:i:s', strtotime($data_master['tanggal_waktu'])) ?></td>
            </tr>
            <tr>
                <td>**Total Belanja**</td>
                <td>: **Rp. <?= number_format($data_master['total_bayar'], 0, ',', '.') ?>**</td>
            </tr>
            <tr>
                <td>**Uang Dibayarkan**</td>
                <td>: Rp. <?= number_format($data_master['uang_bayar'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>**Kembalian**</td>
                <td>: Rp. <?= number_format($data_master['kembalian'], 0, ',', '.') ?></td>
            </tr>
        </table>
    </div>
</div>

<h4>Rincian Item Pembelian</h4>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga Satuan</th>
                <th>Jumlah Beli</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_qty = 0;
            while ($row_detail = mysqli_fetch_assoc($result_detail)) : 
                $total_qty += $row_detail['jumlah_beli'];
            ?>
                <tr>
                    <td><?= $row_detail['nama_menu'] ?></td>
                    <td>Rp. <?= number_format($row_detail['harga_satuan'], 0, ',', '.') ?></td>
                    <td><?= $row_detail['jumlah_beli'] ?></td>
                    <td>Rp. <?= number_format($row_detail['subtotal_item'], 0, ',', '.') ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" class="text-end">TOTAL</th>
                <th><?= $total_qty ?></th>
                <th>**Rp. <?= number_format($data_master['total_bayar'], 0, ',', '.') ?>**</th>
            </tr>
        </tfoot>
    </table>
</div>

<?php
include 'footer.php'; 
?>