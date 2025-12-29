<?php
include 'header.php'; include 'koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("location:dashboard.php"); exit; }

// TAMBAH
if (isset($_POST['simpan_user'])) {
    $nama = htmlspecialchars($_POST['nama_lengkap']);
    $user = htmlspecialchars($_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    mysqli_query($koneksi, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role')");
    echo "<script>window.location='users.php';</script>";
}

// UPDATE
if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $nama = htmlspecialchars($_POST['nama_lengkap']);
    $user = htmlspecialchars($_POST['username']);
    $role = $_POST['role'];
    
    if(!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama_lengkap='$nama', username='$user', role='$role', password='$pass' WHERE id='$id'";
    } else {
        $query = "UPDATE users SET nama_lengkap='$nama', username='$user', role='$role' WHERE id='$id'";
    }
    mysqli_query($koneksi, $query);
    echo "<script>alert('User Diupdate');window.location='users.php';</script>";
}

// HAPUS
if (isset($_GET['hapus']) && $_GET['hapus'] != $_SESSION['user_id']) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    echo "<script>window.location='users.php';</script>";
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-primary text-white fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah User</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Role</label>
                        <select name="role" class="form-select">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" name="simpan_user" class="btn btn-primary w-100">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-white fw-bold text-primary"><i class="fas fa-users-cog me-2"></i>Manajemen User</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $q = mysqli_query($koneksi, "SELECT * FROM users"); while($r = mysqli_fetch_assoc($q)): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo $r['nama_lengkap']; ?></td>
                            <td><?php echo $r['username']; ?></td>
                            <td><span class="badge <?php echo ($r['role']=='admin')?'bg-danger':'bg-success'; ?>"><?php echo strtoupper($r['role']); ?></span></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalUser<?php echo $r['id']; ?>"><i class="fas fa-edit"></i></button>
                                <?php if($r['id'] != $_SESSION['user_id']): ?>
                                <a href="users.php?hapus=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- MODAL EDIT USER -->
                        <div class="modal fade" id="modalUser<?php echo $r['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-warning text-white">
                                        <h5 class="modal-title fw-bold">Edit User</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body text-start">
                                            <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Lengkap</label>
                                                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $r['nama_lengkap']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Username</label>
                                                <input type="text" name="username" class="form-control" value="<?php echo $r['username']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tetap)</small></label>
                                                <input type="password" name="password" class="form-control" placeholder="*******">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Role</label>
                                                <select name="role" class="form-select">
                                                    <option value="staff" <?php if($r['role']=='staff') echo 'selected'; ?>>Staff</option>
                                                    <option value="admin" <?php if($r['role']=='admin') echo 'selected'; ?>>Admin</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="update_user" class="btn btn-success">Simpan Perubahan</button>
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