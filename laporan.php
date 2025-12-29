<?php include 'koneksi.php'; include 'header.php'; ?>
<div class="card">
    <div class="card-header">Laporan Keuangan</div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-auto"><input type="date" name="tgl_mulai" class="form-control"></div>
            <div class="col-auto"><input type="date" name="tgl_selesai" class="form-control"></div>
            <div class="col-auto"><button type="submit" class="btn btn-primary">Filter</button></div>
            <div class="col-auto"><button onclick="window.print()" class="btn btn-secondary">Cetak</button></div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr><th>Tgl</th><th>Kode</th><th>Pelanggan</th><th>Shift</th><th>Total Bayar</th></tr>
            </thead>
            <tbody>
                <?php
                // Logika filter sederhana
                $sql = "SELECT * FROM booking ORDER BY tanggal DESC";
                if(isset($_GET['tgl_mulai']) && isset($_GET['tgl_selesai'])) {
                    $m = $_GET['tgl_mulai']; $s = $_GET['tgl_selesai'];
                    if($m != '' && $s != '') $sql = "SELECT * FROM booking WHERE tanggal BETWEEN '$m' AND '$s' ORDER BY tanggal DESC";
                }
                
                $q = mysqli_query($koneksi, $sql);
                $grand_total = 0;
                while($row = mysqli_fetch_assoc($q)):
                    $grand_total += $row['total_harga'];
                ?>
                <tr>
                    <td><?=$row['tanggal']?></td>
                    <td><?=$row['kode_booking']?></td>
                    <td><?=$row['nama_pelanggan']?></td>
                    <td><?=$row['shift']?></td>
                    <td class="text-end">Rp <?=number_format($row['total_harga'])?></td>
                </tr>
                <?php endwhile; ?>
                <tr class="fw-bold table-active">
                    <td colspan="4" class="text-end">Total Pendapatan</td>
                    <td class="text-end">Rp <?=number_format($grand_total)?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>