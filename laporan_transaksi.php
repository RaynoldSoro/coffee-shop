<?php
// Menggunakan header.php (otomatis include koneksi dan CSS)
$page_title = 'Laporan Transaksi';
include 'header.php'; 

// 1. QUERY UNTUK MENGAMBIL DATA LAPORAN
$query = "
    SELECT 
        t.id_transaksi, 
        t.tanggal_waktu, 
        t.total_bayar,
        t.uang_bayar,
        t.kembalian,
        COUNT(r.id_rincian) AS jumlah_item
    FROM 
        transaksi t 
    LEFT JOIN 
        rincian_transaksi r ON t.id_transaksi = r.id_transaksi
    GROUP BY
        t.id_transaksi, t.tanggal_waktu, t.total_bayar, t.uang_bayar, t.kembalian
    ORDER BY
        t.tanggal_waktu DESC
";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>

<h2>Laporan Penjualan</h2>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Waktu</th>
                <th>Total Belanja</th>
                <th>Uang Bayar</th>
                <th>Kembalian</th>
                <th>Jumlah Item</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $row['id_transaksi'] ?></td>
                    <td><?= date('d/m/Y H:i:s', strtotime($row['tanggal_waktu'])) ?></td>
                    <td>Rp. <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                    <td>Rp. <?= number_format($row['uang_bayar'], 0, ',', '.') ?></td>
                    <td>Rp. <?= number_format($row['kembalian'], 0, ',', '.') ?></td>
                    <td><?= $row['jumlah_item'] ?></td>
                    <td>
                        <a href="detail_transaksi.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-info text-white">Detail</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (mysqli_num_rows($result) == 0) : ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
include 'footer.php'; 
?>