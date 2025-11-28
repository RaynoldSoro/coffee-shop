<?php
$page_title = 'Manajemen Menu';
// Menggunakan header.php (otomatis include koneksi dan CSS)
include 'header.php'; 

// LOGIKA PHP: QUERY UNTUK MENGAMBIL DATA
$query = "SELECT id_menu, nama_menu, kategori, harga_satuan FROM menu ORDER BY id_menu DESC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Error: " . mysqli_errno($koneksi) . " - " . mysqli_error($koneksi));
}
?>

<h2>Daftar Menu Kopi dan Makanan</h2>
<a href="tambah_menu.php" class="btn btn-primary mb-3">➕ Tambah Menu Baru</a>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $row['id_menu'] ?></td>
                    <td><?= $row['nama_menu'] ?></td>
                    <td><?= $row['kategori'] ?></td>
                    <td>Rp. <?= number_format($row['harga_satuan'], 0, ',', '.') ?></td>
                    <td>
                        <a href="edit_menu.php?id=<?= $row['id_menu'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                        <a href="hapus_menu.php?id=<?= $row['id_menu'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
// Menggunakan footer.php
include 'footer.php'; 
?>