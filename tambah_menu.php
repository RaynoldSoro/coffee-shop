<?php
// Tiga baris ini untuk menampilkan error jika ada
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menggunakan header.php (otomatis include koneksi dan CSS)
$page_title = 'Tambah Menu';
include 'header.php'; 

// === LOGIKA UNTUK MENANGANI DATA YANG DIKIRIM (POST) ===
if (isset($_POST['submit'])) {
    // Ambil data dari formulir
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga_satuan = $_POST['harga_satuan']; 

    // QUERY SQL UNTUK MEMASUKKAN DATA
    $query = "INSERT INTO menu (nama_menu, kategori, harga_satuan) 
              VALUES ('$nama_menu', '$kategori', '$harga_satuan')";

    $result = mysqli_query($koneksi, $query);

    // CEK DAN PENGALIHAN (REDIRECT)
    if ($result) {
        header("Location: menu.php?status=sukses_tambah");
        exit(); 
    } else {
        echo "<div class='alert alert-danger'>Gagal menyimpan data menu: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<h2>Tambah Menu Baru</h2>

<form action="tambah_menu.php" method="POST">
    
    <div class="mb-3">
        <label for="nama_menu" class="form-label">Nama Menu</label>
        <input type="text" class="form-control" id="nama_menu" name="nama_menu" required>
    </div>
    
    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <select class="form-select" id="kategori" name="kategori" required>
            <option value="">Pilih Kategori</option>
            <option value="Kopi">Kopi</option>
            <option value="Non Kopi">Non Kopi</option>
            <option value="Snack">Snack</option>
        </select>
    </div>
    
    <div class="mb-3">
        <label for="harga_satuan" class="form-label">Harga Satuan (Rp)</label>
        <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" required>
    </div>
    
    <button type="submit" name="submit" class="btn btn-success">Simpan Menu</button>
    <a href="menu.php" class="btn btn-secondary">Batal</a>
</form>

<?php
include 'footer.php'; 
?>