<?php 
include 'header.php'; 
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id'"));

if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $user = $_POST['username'];
    $role = $_POST['role'];
    
    // Logika Update Password (Hanya jika diisi)
    if(!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama_lengkap='$nama', username='$user', role='$role', password='$pass' WHERE id='$id'";
    } else {
        $query = "UPDATE users SET nama_lengkap='$nama', username='$user', role='$role' WHERE id='$id'";
    }
    
    mysqli_query($koneksi, $query);
    echo "<script>alert('User Berhasil Diupdate!');window.location='users.php';</script>";
}
?>

<div class="container" style="max-width: 500px;">
    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-warning text-white fw-bold">
            <i class="fas fa-user-edit me-2"></i> Edit User Akun
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $data['nama_lengkap']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ganti Password <small class="text-muted fw-normal">(Kosongkan jika tidak ubah)</small></label>
                    <input type="password" name="password" class="form-control" placeholder="Isi password baru...">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Role</label>
                    <select name="role" class="form-select">
                        <option value="staff" <?php if($data['role']=='staff') echo 'selected'; ?>>Staff</option>
                        <option value="admin" <?php if($data['role']=='admin') echo 'selected'; ?>>Admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="update" class="btn btn-success w-100">Simpan Perubahan</button>
                    <a href="users.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>