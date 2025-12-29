<?php 
include 'header.php'; 
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'"));

if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kat = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', kategori='$kat', harga='$harga', stok='$stok' WHERE id='$id'");
    echo "<script>alert('Produk Berhasil Diupdate!');window.location='produk.php';</script>";
}
?>

<div class="container" style="max-width: 500px;">
    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-warning text-white fw-bold">
            <i class="fas fa-edit me-2"></i> Edit Produk / Item
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Produk</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $data['nama_produk']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Kategori</label>
                    <select name="kategori" class="form-select">
                        <?php
                        $cats = ['minuman','makanan','sewa_sepatu','lainnya'];
                        foreach($cats as $c) {
                            $sel = ($data['kategori'] == $c) ? 'selected' : '';
                            echo "<option value='$c' $sel>".ucfirst($c)."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?php echo $data['stok']; ?>" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-success w-100">Simpan</button>
                    <a href="produk.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>