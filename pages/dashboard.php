<?php
session_start();
include '../config/Database.php';
include '../config/Functions.php';

$title = "Dashboard";
include 'header.php';
?>

<!-- Dashboard Content -->
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-speedometer2"></i> Dashboard Sistem Manajemen UMKM</h2>
        <hr>
    </div>
</div>

<?php
// Ambil statistik dari database
$statsUmkm = $conn->query("SELECT COUNT(*) as total FROM umkm WHERE status='aktif'")->fetch_assoc();
$statsProduk = $conn->query("SELECT COUNT(*) as total FROM produk WHERE status='tersedia'")->fetch_assoc();
$statsPenjualan = $conn->query("SELECT COUNT(*) as total, SUM(total_penjualan) as revenue FROM penjualan")->fetch_assoc();
$statsStok = $conn->query("SELECT SUM(stok) as total_stok FROM produk")->fetch_assoc();
?>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-info-custom">
            <h5><i class="bi bi-shop"></i> Total UMKM Aktif</h5>
            <p><?php echo $statsUmkm['total'] ?? 0; ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success-custom">
            <h5><i class="bi bi-box"></i> Total Produk</h5>
            <p><?php echo $statsProduk['total'] ?? 0; ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning-custom">
            <h5><i class="bi bi-cash-coin"></i> Total Penjualan</h5>
            <p><?php echo $statsPenjualan['total'] ?? 0; ?></p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger-custom">
            <h5><i class="bi bi-stack"></i> Total Stok</h5>
            <p><?php echo $statsStok['total_stok'] ?? 0; ?></p>
        </div>
    </div>
</div>

<!-- Revenue Card -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Total Revenue Penjualan</h5>
            </div>
            <div class="card-body">
                <h3 class="text-success"><?php echo formatRupiah($statsPenjualan['revenue'] ?? 0); ?></h3>
                <p class="text-muted">Total pendapatan dari semua transaksi penjualan</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>UMKM</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("
                            SELECT p.*, u.nama_umkm, pr.nama_produk 
                            FROM penjualan p
                            JOIN umkm u ON p.id_umkm = u.id_umkm
                            JOIN produk pr ON p.id_produk = pr.id_produk
                            ORDER BY p.tanggal_penjualan DESC
                            LIMIT 10
                        ");
                        
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . formatTanggal($row['tanggal_penjualan']) . "</td>";
                                echo "<td>" . $row['nama_umkm'] . "</td>";
                                echo "<td>" . $row['nama_produk'] . "</td>";
                                echo "<td>" . $row['jumlah_terjual'] . "</td>";
                                echo "<td>" . formatRupiah($row['total_penjualan']) . "</td>";
                                echo "<td><span class='badge bg-success'>" . ucfirst($row['status_pembayaran']) . "</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data penjualan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Menu Akses Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="umkm.php" class="btn btn-primary w-100">
                            <i class="bi bi-plus"></i> Tambah UMKM
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="produk.php" class="btn btn-primary w-100">
                            <i class="bi bi-plus"></i> Tambah Produk
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="penjualan.php" class="btn btn-primary w-100">
                            <i class="bi bi-plus"></i> Tambah Penjualan
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="umkm.php" class="btn btn-info w-100">
                            <i class="bi bi-eye"></i> Lihat Semua UMKM
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
