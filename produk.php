<?php
include 'header.php';
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("location:dashboard.php"); exit; }

// TAMBAH
if (isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama_produk']);
    $kat = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($koneksi, "INSERT INTO produk (nama_produk, kategori, harga, stok) VALUES ('$nama', '$kat', '$harga', '$stok')");
    echo "<script>window.location='produk.php';</script>";
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama_produk']);
    $kat = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    mysqli_query($koneksi, "UPDATE produk SET nama_produk='$nama', kategori='$kat', harga='$harga', stok='$stok' WHERE id='$id'");
    echo "<script>alert('Produk Diupdate');window.location='produk.php';</script>";
}

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE id='$id'");
    echo "<script>window.location='produk.php';</script>";
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold"><i class="fas fa-box-open me-2"></i>Tambah Produk</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold">Nama Item</label>
                        <input type="text" name="nama_produk" class="form-control" required placeholder="Air Mineral / Sewa Sepatu">
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="minuman">Minuman</option>
                            <option value="makanan">Makanan</option>
                            <option value="sewa_sepatu">Sewa Sepatu</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="small fw-bold">Harga</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small fw-bold">Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white fw-bold text-primary"><i class="fas fa-boxes me-2"></i>Stok Warung & Sewa</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $q = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY kategori ASC"); while($r = mysqli_fetch_assoc($q)): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo $r['nama_produk']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo ucfirst($r['kategori']); ?></span></td>
                            <td>Rp <?php echo number_format($r['harga']); ?></td>
                            <td><?php echo $r['stok']; ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalEditProd<?php echo $r['id']; ?>"><i class="fas fa-edit"></i></button>
                                <a href="produk.php?hapus=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>

                        <!-- MODAL EDIT PRODUK -->
                        <div class="modal fade" id="modalEditProd<?php echo $r['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-warning text-white">
                                        <h5 class="modal-title fw-bold">Edit Produk</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body text-start">
                                            <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Item</label>
                                                <input type="text" name="nama_produk" class="form-control" value="<?php echo $r['nama_produk']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kategori</label>
                                                <select name="kategori" class="form-select">
                                                    <?php 
                                                    $cats = ['minuman','makanan','sewa_sepatu','lainnya'];
                                                    foreach($cats as $c){
                                                        $sel = ($r['kategori']==$c)?'selected':'';
                                                        echo "<option value='$c' $sel>".ucfirst($c)."</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <label class="form-label">Harga</label>
                                                    <input type="number" name="harga" class="form-control" value="<?php echo $r['harga']; ?>">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Stok</label>
                                                    <input type="number" name="stok" class="form-control" value="<?php echo $r['stok']; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="update" class="btn btn-success">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>