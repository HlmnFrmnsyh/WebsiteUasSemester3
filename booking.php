<?php 
include 'header.php'; 
include 'koneksi.php'; 

// --- LOGIKA PHP TETAP SAMA (TIDAK DIUBAH AGAR FITUR TETAP JALAN) ---
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];
    if ($aksi == 'selesai') {
        mysqli_query($koneksi, "UPDATE booking SET status='selesai' WHERE id='$id'");
        echo "<script>window.location='booking.php';</script>";
    } elseif ($aksi == 'batal') {
        mysqli_query($koneksi, "UPDATE booking SET status='batal' WHERE id='$id'");
        echo "<script>window.location='booking.php';</script>";
    }
}

if(isset($_POST['simpan_booking'])) {
    $nama = $_POST['nama'];
    $lap_id = $_POST['lapangan'];
    $tgl = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $durasi = $_POST['durasi'];
    $metode = $_POST['metode_pembayaran'];
    $user_id = $_SESSION['user_id'];
    $kode = "BK-" . date('dm') . rand(100,999);

    $cek_bentrok = mysqli_query($koneksi, "SELECT * FROM booking WHERE lapangan_id='$lap_id' AND tanggal='$tgl' AND status != 'batal' AND (
        (jam_mulai >= '$jam' AND jam_mulai < ADDTIME('$jam', '$durasi:00:00')) OR 
        (ADDTIME(jam_mulai, SEC_TO_TIME(durasi*3600)) > '$jam' AND ADDTIME(jam_mulai, SEC_TO_TIME(durasi*3600)) <= ADDTIME('$jam', '$durasi:00:00'))
    )");

    if(mysqli_num_rows($cek_bentrok) > 0) {
        echo "<script>alert('GAGAL! JADWAL BENTROK.');</script>";
    } else {
        $q_lap = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM lapangan WHERE id='$lap_id'"));
        $harga_dasar = $q_lap['harga_per_jam'];
        $shift_info = hitungHargaShift($jam, $harga_dasar);
        $harga_final = $shift_info['harga'] * $durasi;
        $shift_name = $shift_info['shift'];

        mysqli_query($koneksi, "INSERT INTO booking (kode_booking, user_id, lapangan_id, nama_pelanggan, tanggal, jam_mulai, durasi, shift, total_harga, metode_pembayaran, status) VALUES ('$kode', '$user_id', '$lap_id', '$nama', '$tgl', '$jam', '$durasi', '$shift_name', '$harga_final', '$metode', 'booked')");
        $booking_id = mysqli_insert_id($koneksi);

        if(!empty($_POST['produk'])) {
            foreach($_POST['produk'] as $prod_id => $qty) {
                if($qty > 0) {
                    $q_prod = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$prod_id'"));
                    if($q_prod['stok'] >= $qty) {
                        $subtotal = $q_prod['harga'] * $qty;
                        mysqli_query($koneksi, "INSERT INTO transaksi_warung (booking_id, produk_id, qty, subtotal) VALUES ('$booking_id', '$prod_id', '$qty', '$subtotal')");
                        mysqli_query($koneksi, "UPDATE produk SET stok = stok - $qty WHERE id='$prod_id'");
                        $harga_final += $subtotal;
                    }
                }
            }
            mysqli_query($koneksi, "UPDATE booking SET total_harga='$harga_final' WHERE id='$booking_id'");
        }
        echo "<script>alert('Booking Sukses!'); window.location='booking.php';</script>";
    }
}
?>

<style>
    /* Custom CSS khusus halaman ini */
    .card-form { border-radius: 15px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .form-floating > label { font-size: 0.85rem; font-weight: 600; color: #6c757d; }
    .form-floating > .form-control { border-radius: 10px; border: 1px solid #e9ecef; background-color: #fbfbfb; }
    .form-floating > .form-control:focus { background-color: #fff; border-color: #1e3c72; box-shadow: 0 0 0 0.25rem rgba(30, 60, 114, 0.1); }
    .product-list-container { background: #f8f9fa; border-radius: 10px; padding: 15px; border: 1px solid #eee; }
    .payment-option-card { transition: all 0.3s; border-radius: 12px; }
    
    /* Table Styling */
    .table-modern thead th { background-color: #f1f5f9; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; border: none; padding: 15px; }
    .table-modern tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
    .table-modern tbody tr:last-child td { border-bottom: none; }
    .avatar-initial { width: 40px; height: 40px; background: #e0e7ff; color: #1e3c72; display: flex; align-items: center; justify-content: center; border-radius: 10px; font-weight: bold; }
    
    /* Badges */
    .badge-soft-success { background-color: #d1fae5; color: #065f46; }
    .badge-soft-warning { background-color: #fef3c7; color: #92400e; }
    .badge-soft-danger { background-color: #fee2e2; color: #991b1b; }
    .badge-soft-primary { background-color: #dbeafe; color: #1e40af; }
</style>

<div class="row g-4">
    <!-- === KOLOM KIRI: FORM BOOKING (CONTROL PANEL) === -->
    <div class="col-lg-4">
        <div class="card card-form h-100">
            <div class="card-header py-3 text-white" style="background: linear-gradient(45deg, #1e3c72, #2a5298);">
                <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>Booking Baru</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    
                    <!-- Section: Info Utama -->
                    <h6 class="text-primary fw-bold mb-3 text-uppercase small ls-1">Data Penyewa</h6>
                    <div class="form-floating mb-3">
                        <input type="text" name="nama" class="form-control" id="inputNama" placeholder="Nama Tim" required>
                        <label for="inputNama">Nama Tim / Pelanggan</label>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="form-floating">
                                <input type="date" name="tanggal" class="form-control" id="inputTgl" value="<?php echo date('Y-m-d'); ?>" required>
                                <label for="inputTgl">Tanggal</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-floating">
                                <select name="jam" class="form-select" id="inputJam" required>
                                    <?php for($i=8; $i<=23; $i++): $t = str_pad($i, 2, '0', STR_PAD_LEFT).":00"; ?>
                                        <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                                    <?php endfor; ?>
                                </select>
                                <label for="inputJam">Jam Mulai</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-8">
                            <div class="form-floating">
                                <select name="lapangan" class="form-select" id="inputLap" required>
                                    <?php 
                                    $laps = mysqli_query($koneksi, "SELECT * FROM lapangan");
                                    while($l = mysqli_fetch_assoc($laps)) {
                                        echo "<option value='".$l['id']."'>".$l['nama_lapangan']." (".number_format($l['harga_per_jam']/1000)."k)</option>";
                                    }
                                    ?>
                                </select>
                                <label for="inputLap">Lapangan</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-floating">
                                <input type="number" name="durasi" class="form-control text-center fw-bold" id="inputDurasi" value="1" min="1" required>
                                <label for="inputDurasi">Jam</label>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Tambahan (Collapsible) -->
                    <div class="mb-4">
                        <a class="btn btn-light w-100 text-start d-flex justify-content-between align-items-center border" data-bs-toggle="collapse" href="#collapseWarung">
                            <span class="small fw-bold text-dark"><i class="fas fa-shopping-basket me-2 text-warning"></i> Tambah Jajan / Sewa</span>
                            <i class="fas fa-chevron-down small"></i>
                        </a>
                        <div class="collapse mt-2" id="collapseWarung">
                            <div class="product-list-container" style="max-height: 200px; overflow-y: auto;">
                                <table class="table table-sm table-borderless mb-0 align-middle">
                                    <?php 
                                    $prods = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY kategori ASC");
                                    while($p = mysqli_fetch_assoc($prods)):
                                    ?>
                                    <tr class="border-bottom border-light">
                                        <td>
                                            <div class="small fw-bold text-dark"><?php echo $p['nama_produk']; ?></div>
                                            <div class="text-muted" style="font-size: 11px;">Stok: <?php echo $p['stok']; ?> | Rp <?php echo number_format($p['harga']); ?></div>
                                        </td>
                                        <td width="60">
                                            <input type="number" name="produk[<?php echo $p['id']; ?>]" class="form-control form-control-sm text-center p-1" placeholder="0" min="0" max="<?php echo $p['stok']; ?>">
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Pembayaran -->
                    <h6 class="text-primary fw-bold mb-3 text-uppercase small ls-1">Pembayaran</h6>
                    <div class="form-floating mb-3">
                        <select name="metode_pembayaran" id="pilih_metode" class="form-select fw-bold" onchange="updateUIBayar()" required>
                            <option value="Cash">💵 Cash (Tunai)</option>
                            <option value="QRIS">📱 QRIS</option>
                            <option value="Transfer">🏦 Transfer Bank</option>
                            <option value="Debit">💳 Debit Card</option>
                        </select>
                        <label>Metode Bayar</label>
                    </div>

                    <!-- Area Dinamis Visual Pembayaran -->
                    <div id="visual_pembayaran" class="mb-4">
                        <!-- Default Content -->
                    </div>

                    <button type="submit" name="simpan_booking" class="btn btn-success w-100 py-3 fw-bold shadow-sm rounded-3">
                        <i class="fas fa-check-circle me-2"></i> BOOKING & BAYAR
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- === KOLOM KANAN: MONITORING (TABLE) === -->
    <div class="col-lg-8">
        <div class="card card-form h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <div>
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-list-alt me-2 text-primary"></i>Jadwal Lapangan</h5>
                    <small class="text-muted">Monitoring Real-time untuk <?php echo date('d F Y'); ?></small>
                </div>
                <span class="badge bg-dark rounded-pill px-3 py-2">Hari Ini</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0 w-100">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Tim & Lapangan</th>
                                <th>Detail Pembayaran</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q_now = mysqli_query($koneksi, "SELECT b.*, l.nama_lapangan FROM booking b JOIN lapangan l ON b.lapangan_id = l.id WHERE b.tanggal = CURDATE() ORDER BY FIELD(b.status, 'booked', 'selesai', 'batal'), b.jam_mulai ASC");
                            
                            if(mysqli_num_rows($q_now) > 0):
                                while($row = mysqli_fetch_assoc($q_now)):
                                    // Initial Name
                                    $initial = strtoupper(substr($row['nama_pelanggan'], 0, 2));
                                    
                                    // Styling Badge Status
                                    $status_badge = '';
                                    if($row['status'] == 'booked') $status_badge = '<span class="badge badge-soft-warning rounded-pill"><i class="fas fa-circle fa-xs me-1"></i> Main</span>';
                                    elseif($row['status'] == 'selesai') $status_badge = '<span class="badge badge-soft-success rounded-pill">Selesai</span>';
                                    else $status_badge = '<span class="badge badge-soft-danger rounded-pill">Batal</span>';

                                    // Styling Metode
                                    $metode_icon = 'fa-money-bill-wave text-success';
                                    if($row['metode_pembayaran'] == 'QRIS') $metode_icon = 'fa-qrcode text-primary';
                                    if($row['metode_pembayaran'] == 'Transfer') $metode_icon = 'fa-university text-info';
                                    if($row['metode_pembayaran'] == 'Debit') $metode_icon = 'fa-credit-card text-secondary';
                            ?>
                            <tr class="<?php echo ($row['status']=='batal') ? 'opacity-50 bg-light' : ''; ?>">
                                <td class="text-nowrap">
                                    <div class="fw-bold text-dark fs-5"><?php echo substr($row['jam_mulai'], 0, 5); ?></div>
                                    <div class="small text-muted"><?php echo $row['durasi']; ?> Jam</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-initial me-3 shadow-sm"><?php echo $initial; ?></div>
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo $row['nama_pelanggan']; ?></div>
                                            <div class="small text-primary"><i class="fas fa-map-marker-alt me-1"></i> <?php echo $row['nama_lapangan']; ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">Rp <?php echo number_format($row['total_harga']); ?></div>
                                    <div class="small text-muted"><i class="fas <?php echo $metode_icon; ?> me-1"></i> <?php echo $row['metode_pembayaran']; ?></div>
                                </td>
                                <td class="text-center"><?php echo $status_badge; ?></td>
                                <td class="text-center">
                                    <?php if($row['status'] == 'booked'): ?>
                                        <div class="btn-group shadow-sm">
                                            <a href="booking.php?aksi=selesai&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" title="Selesai" onclick="return confirm('Tandai Selesai?')"><i class="fas fa-check"></i></a>
                                            <a href="booking.php?aksi=batal&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-white border text-danger hover-danger" title="Batal" onclick="return confirm('Batalkan?')"><i class="fas fa-times"></i></a>
                                        </div>
                                    <?php else: ?>
                                        <i class="fas fa-check-double text-muted opacity-25"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50">
                                    <p class="text-muted mb-0 fw-bold">Belum ada booking hari ini.</p>
                                    <p class="small text-muted">Silakan input transaksi baru di panel sebelah kiri.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT UNTUK INTERFACE -->
<script>
function updateUIBayar() {
    const metode = document.getElementById("pilih_metode").value;
    const container = document.getElementById("visual_pembayaran");
    
    let html = '';
    
    if (metode === 'QRIS') {
        html = `
        <div class="card border-primary shadow-sm text-center bg-light">
            <div class="card-body py-3">
                <div class="badge bg-primary mb-2">SCAN QRIS</div>
                <br>
                <i class="fas fa-qrcode fa-4x text-dark mb-2"></i>
                <div class="small fw-bold text-primary">KICKOFF ARENA QR</div>
                <p class="mb-0" style="font-size:10px;">Pastikan nama merchant sesuai</p>
            </div>
        </div>`;
    } else if (metode === 'Transfer') {
        html = `
        <div class="card border-info shadow-sm">
            <div class="card-body py-2 bg-info bg-opacity-10">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-university fa-2x text-info me-3"></i>
                    <div>
                        <div class="small fw-bold">BCA: 883-212-3321</div>
                        <div class="small fw-bold">BRI: 112-000-4421</div>
                        <div class="small text-muted">a.n KickOff Corp</div>
                    </div>
                </div>
            </div>
        </div>`;
    } else if (metode === 'Debit') {
        html = `
        <div class="card border-secondary shadow-sm">
            <div class="card-body py-3 bg-light d-flex align-items-center">
                <i class="fas fa-credit-card fa-2x text-secondary me-3"></i>
                <div class="small">
                    <strong>Gunakan Mesin EDC</strong><br>
                    Gesek kartu dan masukkan nominal sesuai total.
                </div>
            </div>
        </div>`;
    } else {
        html = `
        <div class="alert alert-success d-flex align-items-center mb-0 py-2">
            <i class="fas fa-money-bill-wave fa-2x me-3"></i>
            <div class="small">
                <strong>Pembayaran Tunai</strong><br>
                Terima uang cash dari pelanggan.
            </div>
        </div>`;
    }
    
    container.innerHTML = html;
}

// Jalankan saat halaman load pertama kali
document.addEventListener("DOMContentLoaded", function() {
    updateUIBayar();
});
</script>

<?php include 'footer.php'; ?>