<?php 
include 'header.php'; 
include 'koneksi.php'; 
if($_SESSION['role'] != 'admin') { header("location:dashboard.php"); exit; }

// --- LOGIKA 1: TAMBAH DATA ---
if(isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $rumput = $_POST['rumput'];
    $harga = $_POST['harga'];
    mysqli_query($koneksi, "INSERT INTO lapangan (nama_lapangan, jenis_rumput, harga_per_jam) VALUES ('$nama', '$rumput', '$harga')");
    echo "<script>alert('Berhasil Tambah Lapangan');window.location='lapangan.php';</script>";
}

// --- LOGIKA 2: UPDATE DATA (DARI MODAL) ---
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama']);
    $rumput = $_POST['rumput'];
    $harga = $_POST['harga'];
    mysqli_query($koneksi, "UPDATE lapangan SET nama_lapangan='$nama', jenis_rumput='$rumput', harga_per_jam='$harga' WHERE id='$id'");
    echo "<script>alert('Data Berhasil Diupdate');window.location='lapangan.php';</script>";
}

// --- LOGIKA 3: HAPUS DATA ---
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM lapangan WHERE id='$id'");
    echo "<script>window.location='lapangan.php';</script>";
}
?>

<div class="row">
    <!-- KOLOM KIRI: FORM TAMBAH -->
    <div class="col-md-4">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Lapangan</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lapangan</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: Lapangan A">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Rumput</label>
                        <select name="rumput" class="form-select">
                            <option value="Sintetis">Sintetis</option>
                            <option value="Vinyl">Vinyl</option>
                            <option value="Matras">Matras</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Harga Per Jam</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" class="form-control" required placeholder="100000">
                        </div>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary w-100 fw-bold">SIMPAN DATA</button>
                </form>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: TABEL DATA -->
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white fw-bold text-primary"><i class="fas fa-list me-2"></i>Daftar Lapangan</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Nama Lapangan</th>
                            <th>Jenis Rumput</th>
                            <th>Harga</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
<tbody>
    <?php 
    $q = mysqli_query($koneksi, "SELECT * FROM lapangan");
    while($r = mysqli_fetch_assoc($q)):
    ?>
    <tr>
        <td class="ps-4 fw-bold text-dark"><?php echo $r['nama_lapangan']; ?></td>
        <td><span class="badge bg-info text-dark"><?php echo $r['jenis_rumput']; ?></span></td>
        <td>Rp <?php echo number_format($r['harga_per_jam']); ?></td>
        
        <!-- PERHATIKAN BAGIAN INI (KOLOM AKSI) -->
        <td class="text-center">
            <!-- Tombol Pemicu -->
            <button type="button" class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $r['id']; ?>">
                <i class="fas fa-edit"></i>
            </button>
            
            <a href="lapangan.php?hapus=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i></a>

            <!-- === PINDAHKAN KODE MODAL KE SINI (DI DALAM TD) === -->
            <div class="modal fade" id="modalEdit<?php echo $r['id']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title fw-bold">Edit Lapangan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body text-start">
                                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lapangan</label>
                                    <input type="text" name="nama" class="form-control" value="<?php echo $r['nama_lapangan']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jenis Rumput</label>
                                    <select name="rumput" class="form-select">
                                        <option value="Sintetis" <?php if($r['jenis_rumput']=='Sintetis') echo 'selected'; ?>>Sintetis</option>
                                        <option value="Vinyl" <?php if($r['jenis_rumput']=='Vinyl') echo 'selected'; ?>>Vinyl</option>
                                        <option value="Matras" <?php if($r['jenis_rumput']=='Matras') echo 'selected'; ?>>Matras</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Harga Per Jam</label>
                                    <input type="number" name="harga" class="form-control" value="<?php echo $r['harga_per_jam']; ?>" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="update" class="btn btn-success">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- === AKHIR MODAL === -->

        </td>
    </tr>
    <?php endwhile; ?>
</tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>