<?php
// Menggunakan header.php (otomatis include koneksi dan CSS)
$page_title = 'Ubah Menu';
include 'header.php'; 

// === TAHAP 1: MENANGANI SUBMIT FORM UPDATE (Logika UPDATE) ===
if (isset($_POST['update'])) {
    // 1. Ambil semua data yang baru dari FORM
    $id_menu_update = $_POST['id_menu']; 
    $nama_menu_baru = $_POST['nama_menu'];
    $kategori_baru = $_POST['kategori'];
    $harga_satuan_baru = $_POST['harga_satuan']; 

    // 2. QUERY UPDATE SQL
    $query_update = "UPDATE menu SET 
                        nama_menu='$nama_menu_baru', 
                        kategori='$kategori_baru', 
                        harga_satuan='$harga_satuan_baru' 
                     WHERE id_menu='$id_menu_update'";
    
    $result_update = mysqli_query($koneksi, $query_update);

    // 3. Cek hasil query dan redirect
    if ($result_update) {
        header("Location: menu.php?status=update_sukses");
        exit();
    } else {
        die("Gagal memperbarui data menu: " . mysqli_error($koneksi));
    }
}


// === TAHAP 2: MENGAMBIL DATA LAMA (Untuk ditampilkan di form) ===
// 1. Mendapatkan ID dari URL 
if (isset($_GET['id'])) {
    $id_menu = $_GET['id'];
} else {
    // Jika tidak ada ID, kembalikan ke halaman menu
    header("Location: menu.php");
    exit;
}

// 2. Query untuk mendapatkan data menu berdasarkan ID
$query = "SELECT * FROM menu WHERE id_menu='$id_menu'"; 
$result = mysqli_query($koneksi, $query);

// Cek dan ambil data sebagai array asosiatif
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: menu.php?status=notfound");
    exit;
}
$data = mysqli_fetch_assoc($result);
?>

<h2>Ubah Menu: <?= $data['nama_menu'] ?></h2>

<form action="edit_menu.php?id=<?= $data['id_menu'] ?>" method="POST">
    
    <input type="hidden" name="id_menu" value="<?= $data['id_menu'] ?>">
    
    <div class="mb-3">
        <label for="nama_menu" class="form-label">Nama Menu</label>
        <input type="text" class="form-control" id="nama_menu" name="nama_menu" value="<?= $data['nama_menu'] ?>" required>
    </div>
    
    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <select class="form-select" id="kategori" name="kategori" required>
            <option value="Kopi" <?= ($data['kategori'] == 'Kopi') ? 'selected' : '' ?>>Kopi</option>
            <option value="Non Kopi" <?= ($data['kategori'] == 'Non Kopi') ? 'selected' : '' ?>>Non Kopi</option>
            <option value="Snack" <?= ($data['kategori'] == 'Snack') ? 'selected' : '' ?>>Snack</option>
        </select>
    </div>
    
    <div class="mb-3">
        <label for="harga_satuan" class="form-label">Harga Satuan (Rp)</label>
        <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" value="<?= $data['harga_satuan'] ?>" required>
    </div>
    
    <button type="submit" name="update" class="btn btn-warning">Perbarui Menu</button>
    <a href="menu.php" class="btn btn-secondary">Batal</a>
</form>

<?php
include 'footer.php'; 
?>