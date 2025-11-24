<?php
session_start();
include '../config/Database.php';
include '../config/Functions.php';

$title = "Data Penjualan";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $errors = [];
        
        if (isEmpty($_POST['id_umkm'])) {
            $errors[] = "UMKM harus dipilih";
        }
        if (isEmpty($_POST['id_produk'])) {
            $errors[] = "Produk harus dipilih";
        }
        if (isEmpty($_POST['tanggal_penjualan'])) {
            $errors[] = "Tanggal penjualan tidak boleh kosong";
        }
        if (isEmpty($_POST['jumlah_terjual'])) {
            $errors[] = "Jumlah terjual tidak boleh kosong";
        }
        
        if (empty($errors)) {
            $id_umkm = validateInput($_POST['id_umkm']);
            $id_produk = validateInput($_POST['id_produk']);
            $tanggal_penjualan = validateInput($_POST['tanggal_penjualan']);
            $jumlah_terjual = validateInput($_POST['jumlah_terjual']);
            $status_pembayaran = validateInput($_POST['status_pembayaran']);
            $metode_pembayaran = validateInput($_POST['metode_pembayaran']);
            
            // Ambil harga satuan produk
            $produk_result = $conn->query("SELECT harga_satuan FROM produk WHERE id_produk='$id_produk'");
            $produk = $produk_result->fetch_assoc();
            $harga_satuan = $produk['harga_satuan'];
            $total_penjualan = $jumlah_terjual * $harga_satuan;
            
            $query = "INSERT INTO penjualan (id_umkm, id_produk, tanggal_penjualan, jumlah_terjual, harga_satuan, total_penjualan, status_pembayaran, metode_pembayaran) 
                      VALUES ('$id_umkm', '$id_produk', '$tanggal_penjualan', '$jumlah_terjual', '$harga_satuan', '$total_penjualan', '$status_pembayaran', '$metode_pembayaran')";
            
            if ($conn->query($query)) {
                setFlash('success', 'Data penjualan berhasil ditambahkan');
                redirect('penjualan.php');
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'edit') {
        $errors = [];
        $id_penjualan = validateInput($_POST['id_penjualan']);
        
        if (isEmpty($_POST['id_umkm'])) {
            $errors[] = "UMKM harus dipilih";
        }
        if (isEmpty($_POST['id_produk'])) {
            $errors[] = "Produk harus dipilih";
        }
        if (isEmpty($_POST['tanggal_penjualan'])) {
            $errors[] = "Tanggal penjualan tidak boleh kosong";
        }
        if (isEmpty($_POST['jumlah_terjual'])) {
            $errors[] = "Jumlah terjual tidak boleh kosong";
        }
        
        if (empty($errors)) {
            $id_umkm = validateInput($_POST['id_umkm']);
            $id_produk = validateInput($_POST['id_produk']);
            $tanggal_penjualan = validateInput($_POST['tanggal_penjualan']);
            $jumlah_terjual = validateInput($_POST['jumlah_terjual']);
            $status_pembayaran = validateInput($_POST['status_pembayaran']);
            $metode_pembayaran = validateInput($_POST['metode_pembayaran']);
            
            // Ambil harga satuan produk
            $produk_result = $conn->query("SELECT harga_satuan FROM produk WHERE id_produk='$id_produk'");
            $produk = $produk_result->fetch_assoc();
            $harga_satuan = $produk['harga_satuan'];
            $total_penjualan = $jumlah_terjual * $harga_satuan;
            
            $query = "UPDATE penjualan SET id_umkm='$id_umkm', id_produk='$id_produk', tanggal_penjualan='$tanggal_penjualan', 
                      jumlah_terjual='$jumlah_terjual', harga_satuan='$harga_satuan', total_penjualan='$total_penjualan', 
                      status_pembayaran='$status_pembayaran', metode_pembayaran='$metode_pembayaran' 
                      WHERE id_penjualan='$id_penjualan'";
            
            if ($conn->query($query)) {
                setFlash('success', 'Data penjualan berhasil diupdate');
                redirect('penjualan.php');
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'delete') {
        $id_penjualan = validateInput($_POST['id_penjualan']);
        $query = "DELETE FROM penjualan WHERE id_penjualan='$id_penjualan'";
        
        if ($conn->query($query)) {
            setFlash('success', 'Data penjualan berhasil dihapus');
            redirect('penjualan.php');
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
}

// Handle edit request
$edit_data = null;
$edit_mode = false;
if (isset($_GET['edit'])) {
    $id_penjualan = validateInput($_GET['edit']);
    $result = $conn->query("SELECT * FROM penjualan WHERE id_penjualan='$id_penjualan'");
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
        $edit_mode = true;
    }
}

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-cash-coin"></i> Manajemen Data Penjualan</h2>
        <hr>
    </div>
</div>

<!-- Tab Navigasi -->
<ul class="nav nav-tabs mb-4" id="penjualanTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="form-tab" data-bs-toggle="tab" data-bs-target="#form-content" type="button">
            <i class="bi bi-plus-square"></i> Tambah/Edit Penjualan
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="data-tab" data-bs-toggle="tab" data-bs-target="#data-content" type="button">
            <i class="bi bi-table"></i> Data Penjualan
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="penjualanTabsContent">
    <!-- Form Tab -->
    <div class="tab-pane fade show active" id="form-content" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo $edit_mode ? 'Edit Penjualan' : 'Tambah Penjualan Baru'; ?></h5>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5>Validasi Gagal:</h5>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="penjualan.php" novalidate>
                    <input type="hidden" name="action" value="<?php echo $edit_mode ? 'edit' : 'add'; ?>">
                    <?php if ($edit_mode): ?>
                    <input type="hidden" name="id_penjualan" value="<?php echo $edit_data['id_penjualan']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_umkm" class="form-label">Pilih UMKM <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_umkm" name="id_umkm" required onchange="updateProduk()">
                                <option value="">-- Pilih UMKM --</option>
                                <?php
                                $umkm_result = $conn->query("SELECT * FROM umkm WHERE status='aktif' ORDER BY nama_umkm ASC");
                                while ($umkm = $umkm_result->fetch_assoc()) {
                                    $selected = ($edit_data['id_umkm'] ?? '') == $umkm['id_umkm'] ? 'selected' : '';
                                    echo "<option value='" . $umkm['id_umkm'] . "' $selected>" . $umkm['nama_umkm'] . "</option>";
                                }
                                ?>
                            </select>
                            <div class="error-message" id="error-id_umkm"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_produk" class="form-label">Pilih Produk <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_produk" name="id_produk" required onchange="updateHarga()">
                                <option value="">-- Pilih Produk --</option>
                                <?php
                                $produk_result = $conn->query("SELECT p.* FROM produk p JOIN umkm u ON p.id_umkm = u.id_umkm WHERE p.status='tersedia' ORDER BY p.nama_produk ASC");
                                while ($produk = $produk_result->fetch_assoc()) {
                                    $selected = ($edit_data['id_produk'] ?? '') == $produk['id_produk'] ? 'selected' : '';
                                    echo "<option value='" . $produk['id_produk'] . "' data-harga='" . $produk['harga_satuan'] . "' data-umkm='" . $produk['id_umkm'] . "' $selected>" . $produk['nama_produk'] . "</option>";
                                }
                                ?>
                            </select>
                            <div class="error-message" id="error-id_produk"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_penjualan" class="form-label">Tanggal Penjualan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_penjualan" name="tanggal_penjualan" 
                                   value="<?php echo $edit_data['tanggal_penjualan'] ?? date('Y-m-d'); ?>" required>
                            <div class="error-message" id="error-tanggal_penjualan"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_terjual" class="form-label">Jumlah Terjual <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="jumlah_terjual" name="jumlah_terjual" 
                                   min="1" value="<?php echo $edit_data['jumlah_terjual'] ?? ''; ?>" required onchange="updateTotal()">
                            <div class="error-message" id="error-jumlah_terjual"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga_satuan" class="form-label">Harga Satuan (Otomatis)</label>
                            <input type="text" class="form-control" id="harga_satuan" disabled value="Rp. 0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="total_penjualan" class="form-label">Total Penjualan (Otomatis)</label>
                            <input type="text" class="form-control" id="total_penjualan" disabled value="Rp. 0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                            <select class="form-select" id="status_pembayaran" name="status_pembayaran">
                                <option value="lunas" <?php echo ($edit_data['status_pembayaran'] ?? '') == 'lunas' ? 'selected' : ''; ?>>Lunas</option>
                                <option value="cicilan" <?php echo ($edit_data['status_pembayaran'] ?? '') == 'cicilan' ? 'selected' : ''; ?>>Cicilan</option>
                                <option value="pending" <?php echo ($edit_data['status_pembayaran'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                            <select class="form-select" id="metode_pembayaran" name="metode_pembayaran">
                                <option value="tunai" <?php echo ($edit_data['metode_pembayaran'] ?? '') == 'tunai' ? 'selected' : ''; ?>>Tunai</option>
                                <option value="transfer bank" <?php echo ($edit_data['metode_pembayaran'] ?? '') == 'transfer bank' ? 'selected' : ''; ?>>Transfer Bank</option>
                                <option value="kartu debit" <?php echo ($edit_data['metode_pembayaran'] ?? '') == 'kartu debit' ? 'selected' : ''; ?>>Kartu Debit</option>
                                <option value="kartu kredit" <?php echo ($edit_data['metode_pembayaran'] ?? '') == 'kartu kredit' ? 'selected' : ''; ?>>Kartu Kredit</option>
                                <option value="e-wallet" <?php echo ($edit_data['metode_pembayaran'] ?? '') == 'e-wallet' ? 'selected' : ''; ?>>E-Wallet</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success" onclick="return validateForm()">
                                <i class="bi bi-check"></i> <?php echo $edit_mode ? 'Update Penjualan' : 'Tambah Penjualan'; ?>
                            </button>
                            <?php if ($edit_mode): ?>
                            <a href="penjualan.php" class="btn btn-secondary">
                                <i class="bi bi-x"></i> Batal
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Data Tab -->
    <div class="tab-pane fade" id="data-content" role="tabpanel">
        <a href="penjualan.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Form</a>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Penjualan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>UMKM</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Metode</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT p.*, u.nama_umkm, pr.nama_produk FROM penjualan p 
                                                    JOIN umkm u ON p.id_umkm = u.id_umkm 
                                                    JOIN produk pr ON p.id_produk = pr.id_produk 
                                                    ORDER BY p.tanggal_penjualan DESC");
                            
                            if ($result->num_rows > 0) {
                                $no = 1;
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td>" . formatTanggal($row['tanggal_penjualan']) . "</td>";
                                    echo "<td>" . $row['nama_umkm'] . "</td>";
                                    echo "<td>" . $row['nama_produk'] . "</td>";
                                    echo "<td>" . $row['jumlah_terjual'] . "</td>";
                                    echo "<td>" . formatRupiah($row['harga_satuan']) . "</td>";
                                    echo "<td><strong>" . formatRupiah($row['total_penjualan']) . "</strong></td>";
                                    echo "<td><span class='badge bg-success'>" . ucfirst($row['status_pembayaran']) . "</span></td>";
                                    echo "<td>" . ucfirst($row['metode_pembayaran']) . "</td>";
                                    echo "<td>";
                                    echo "<a href='?edit=" . $row['id_penjualan'] . "' class='btn btn-sm btn-warning'>";
                                    echo "<i class='bi bi-pencil'></i></a>";
                                    echo "<form method='POST' action='penjualan.php' style='display:inline;' onsubmit='return confirm(\"Apakah Anda yakin?\");'>";
                                    echo "<input type='hidden' name='action' value='delete'>";
                                    echo "<input type='hidden' name='id_penjualan' value='" . $row['id_penjualan'] . "'>";
                                    echo "<button type='submit' class='btn btn-sm btn-danger'><i class='bi bi-trash'></i></button>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-center text-muted'>Belum ada data penjualan</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateProduk() {
    let id_umkm = document.getElementById('id_umkm').value;
    let id_produk = document.getElementById('id_produk');
    
    if (id_umkm) {
        // Sinkronisasi UMKM di produk
        let options = id_produk.querySelectorAll('option');
        options.forEach(opt => {
            if (opt.value && opt.getAttribute('data-umkm') != id_umkm) {
                opt.style.display = 'none';
            } else if (opt.value) {
                opt.style.display = '';
            }
        });
    }
}

function updateHarga() {
    let id_produk = document.getElementById('id_produk');
    let selected = id_produk.options[id_produk.selectedIndex];
    
    if (selected.value) {
        let harga = parseFloat(selected.getAttribute('data-harga')) || 0;
        document.getElementById('harga_satuan').value = 'Rp. ' + harga.toLocaleString('id-ID');
    } else {
        document.getElementById('harga_satuan').value = 'Rp. 0';
        document.getElementById('total_penjualan').value = 'Rp. 0';
    }
    
    updateTotal();
}

function updateTotal() {
    let id_produk = document.getElementById('id_produk');
    let selected = id_produk.options[id_produk.selectedIndex];
    let jumlah = parseInt(document.getElementById('jumlah_terjual').value) || 0;
    
    if (selected.value && jumlah > 0) {
        let harga = parseFloat(selected.getAttribute('data-harga')) || 0;
        let total = jumlah * harga;
        document.getElementById('total_penjualan').value = 'Rp. ' + total.toLocaleString('id-ID');
    } else {
        document.getElementById('total_penjualan').value = 'Rp. 0';
    }
}

function validateForm() {
    let id_umkm = document.getElementById('id_umkm').value.trim();
    let id_produk = document.getElementById('id_produk').value.trim();
    let tanggal = document.getElementById('tanggal_penjualan').value.trim();
    let jumlah = document.getElementById('jumlah_terjual').value.trim();
    
    let valid = true;
    
    if (!id_umkm) {
        document.getElementById('error-id_umkm').textContent = 'UMKM harus dipilih';
        valid = false;
    } else {
        document.getElementById('error-id_umkm').textContent = '';
    }
    
    if (!id_produk) {
        document.getElementById('error-id_produk').textContent = 'Produk harus dipilih';
        valid = false;
    } else {
        document.getElementById('error-id_produk').textContent = '';
    }
    
    if (!tanggal) {
        document.getElementById('error-tanggal_penjualan').textContent = 'Tanggal penjualan tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-tanggal_penjualan').textContent = '';
    }
    
    if (!jumlah || jumlah <= 0) {
        document.getElementById('error-jumlah_terjual').textContent = 'Jumlah terjual harus lebih dari 0';
        valid = false;
    } else {
        document.getElementById('error-jumlah_terjual').textContent = '';
    }
    
    return valid;
}

// Auto-switch to form tab when in edit mode
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($edit_mode): ?>
    // Switch ke form tab saat edit mode
    var formTab = new bootstrap.Tab(document.getElementById('form-tab'));
    formTab.show();
    <?php endif; ?>
    
    // Initialize on page load
    updateHarga();
});
</script>

<?php include 'footer.php'; ?>
