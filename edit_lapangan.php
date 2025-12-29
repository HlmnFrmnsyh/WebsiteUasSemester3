<?php 
include 'header.php'; 
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM lapangan WHERE id='$id'"));

if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $rumput = $_POST['rumput'];
    $harga = $_POST['harga'];
    
    mysqli_query($koneksi, "UPDATE lapangan SET nama_lapangan='$nama', jenis_rumput='$rumput', harga_per_jam='$harga' WHERE id='$id'");
    echo "<script>alert('Data Berhasil Diupdate!');window.location='lapangan.php';</script>";
}
?>

<div class="container" style="max-width: 500px;">
    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-warning text-white fw-bold">
            <i class="fas fa-edit me-2"></i> Edit Data Lapangan
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lapangan</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $data['nama_lapangan']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis Rumput</label>
                    <select name="rumput" class="form-select">
                        <option value="Sintetis" <?php if($data['jenis_rumput']=='Sintetis') echo 'selected'; ?>>Sintetis</option>
                        <option value="Vinyl" <?php if($data['jenis_rumput']=='Vinyl') echo 'selected'; ?>>Vinyl</option>
                        <option value="Matras" <?php if($data['jenis_rumput']=='Matras') echo 'selected'; ?>>Matras</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga Per Jam (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo $data['harga_per_jam']; ?>" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-success w-100">Simpan Perubahan</button>
                    <a href="lapangan.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>