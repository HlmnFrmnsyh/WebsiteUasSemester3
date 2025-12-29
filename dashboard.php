<?php 
include 'header.php'; 
include 'koneksi.php'; 
$nama_user = $_SESSION['nama'] ?? 'User';
$role_user = $_SESSION['role'] ?? 'Staff';
?>

<!-- Header Welcome -->
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold text-primary mb-0">Dashboard Utama</h2>
        <p class="text-muted mb-0">Ringkasan aktivitas lapangan futsal hari ini.</p>
    </div>
    <div class="text-end">
        <span class="badge bg-light text-dark border px-3 py-2">
            <i class="fas fa-user-circle text-primary me-1"></i> <?php echo $nama_user; ?> (<?php echo ucfirst($role_user); ?>)
        </span>
        <div class="small text-muted mt-1"><?php echo date('l, d F Y'); ?></div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <?php
    $booking_today = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM booking WHERE tanggal = CURDATE()"));
    $lapangan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM lapangan"));
    $q_income = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM booking WHERE tanggal = CURDATE()");
    $income_data = mysqli_fetch_assoc($q_income);
    $income_total = $income_data['total'] ?? 0;
    ?>
    
    <div class="col-md-4">
        <div class="card text-white bg-primary bg-gradient h-100 border-0 shadow-lg" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="text-uppercase mb-1 opacity-75">Booking Hari Ini</h6>
                    <h2 class="display-5 fw-bold mb-0"><?php echo $booking_today; ?></h2>
                    <small class="opacity-75">Transaksi Masuk</small>
                </div>
                <i class="fas fa-calendar-check fa-4x opacity-25"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success bg-gradient h-100 border-0 shadow-lg" style="background: linear-gradient(135deg, #00d25b 0%, #00a849 100%);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="text-uppercase mb-1 opacity-75">Omset Hari Ini</h6>
                    <h2 class="display-5 fw-bold mb-0">Rp <?php echo number_format($income_total/1000, 0); ?>k</h2>
                    <small class="opacity-75">Total Pendapatan</small>
                </div>
                <i class="fas fa-wallet fa-4x opacity-25"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-dark bg-gradient h-100 border-0 shadow-lg" style="background: linear-gradient(135deg, #343a40 0%, #212529 100%);">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <h6 class="text-uppercase mb-1 opacity-75">Total Lapangan</h6>
                    <h2 class="display-5 fw-bold mb-0"><?php echo $lapangan; ?></h2>
                    <small class="opacity-75">Siap Digunakan</small>
                </div>
                <i class="fas fa-map-marked-alt fa-4x opacity-25"></i>
            </div>
        </div>
    </div>
</div>

<!-- Jadwal Table -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold text-primary"><i class="fas fa-clock me-2"></i> Jadwal Hari Ini</span>
        <a href="booking.php" class="btn btn-sm btn-outline-primary">Booking Baru</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Jam Main</th>
                        <th>Lapangan</th>
                        <th>Nama Tim/Penyewa</th>
                        <th>Shift</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT b.*, l.nama_lapangan FROM booking b JOIN lapangan l ON b.lapangan_id = l.id WHERE b.tanggal = CURDATE() ORDER BY b.jam_mulai ASC");
                    
                    if(mysqli_num_rows($q) > 0):
                        while($row = mysqli_fetch_assoc($q)):
                            // Warna badge shift
                            $badge_shift = ($row['shift'] == 'Malam') ? 'bg-dark' : (($row['shift'] == 'Siang') ? 'bg-warning text-dark' : 'bg-info text-dark');
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-primary"><?php echo substr($row['jam_mulai'], 0, 5); ?></td>
                        <td><span class="fw-semibold"><?php echo $row['nama_lapangan']; ?></span></td>
                        <td><?php echo $row['nama_pelanggan']; ?></td>
                        <td><span class="badge <?php echo $badge_shift; ?> rounded-pill px-3"><?php echo $row['shift']; ?></span></td>
                        <td class="text-center">
                            <?php if($row['status'] == 'booked'): ?>
                                <span class="badge bg-primary"><i class="fas fa-check-circle"></i> Booked</span>
                            <?php elseif($row['status'] == 'selesai'): ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Batal</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" width="60" class="mb-3 opacity-50">
                            <p class="mb-0">Belum ada jadwal pertandingan hari ini.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>