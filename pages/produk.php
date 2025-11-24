<?php
session_start();
include '../config/Database.php';
include '../config/Functions.php';

$title = "Data Produk";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $errors = [];
        
        if (isEmpty($_POST['id_umkm'])) {
            $errors[] = "UMKM harus dipilih";
        }
        if (isEmpty($_POST['nama_produk'])) {
            $errors[] = "Nama produk tidak boleh kosong";
        }
        if (isEmpty($_POST['harga_satuan'])) {
            $errors[] = "Harga satuan tidak boleh kosong";
        }
        if (isEmpty($_POST['stok'])) {
            $errors[] = "Stok tidak boleh kosong";
        }
        if (isEmpty($_POST['satuan'])) {
            $errors[] = "Satuan tidak boleh kosong";
        }
        
        if (empty($errors)) {
            $id_umkm = validateInput($_POST['id_umkm']);
            $nama_produk = validateInput($_POST['nama_produk']);
            $deskripsi = validateInput($_POST['deskripsi']);
            $kategori_produk = validateInput($_POST['kategori_produk']);
            $harga_satuan = validateInput($_POST['harga_satuan']);
            $stok = validateInput($_POST['stok']);
            $satuan = validateInput($_POST['satuan']);
            
            $query = "INSERT INTO produk (id_umkm, nama_produk, deskripsi, kategori_produk, harga_satuan, stok, satuan) 
                      VALUES ('$id_umkm', '$nama_produk', '$deskripsi', '$kategori_produk', '$harga_satuan', '$stok', '$satuan')";
            
            if ($conn->query($query)) {
                setFlash('success', 'Data produk berhasil ditambahkan');
                redirect('produk.php');
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'edit') {
        $errors = [];
        $id_produk = validateInput($_POST['id_produk']);
        
        if (isEmpty($_POST['id_umkm'])) {
            $errors[] = "UMKM harus dipilih";
        }
        if (isEmpty($_POST['nama_produk'])) {
            $errors[] = "Nama produk tidak boleh kosong";
        }
        if (isEmpty($_POST['harga_satuan'])) {
            $errors[] = "Harga satuan tidak boleh kosong";
        }
        if (isEmpty($_POST['stok'])) {
            $errors[] = "Stok tidak boleh kosong";
        }
        if (isEmpty($_POST['satuan'])) {
            $errors[] = "Satuan tidak boleh kosong";
        }
        
        if (empty($errors)) {
            $id_umkm = validateInput($_POST['id_umkm']);
            $nama_produk = validateInput($_POST['nama_produk']);
            $deskripsi = validateInput($_POST['deskripsi']);
            $kategori_produk = validateInput($_POST['kategori_produk']);
            $harga_satuan = validateInput($_POST['harga_satuan']);
            $stok = validateInput($_POST['stok']);
            $satuan = validateInput($_POST['satuan']);
            
            $query = "UPDATE produk SET id_umkm='$id_umkm', nama_produk='$nama_produk', deskripsi='$deskripsi', 
                      kategori_produk='$kategori_produk', harga_satuan='$harga_satuan', stok='$stok', satuan='$satuan' 
                      WHERE id_produk='$id_produk'";
            
            if ($conn->query($query)) {
                setFlash('success', 'Data produk berhasil diupdate');
                redirect('produk.php');
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'delete') {
        $id_produk = validateInput($_POST['id_produk']);
        $query = "DELETE FROM produk WHERE id_produk='$id_produk'";
        
        if ($conn->query($query)) {
            setFlash('success', 'Data produk berhasil dihapus');
            redirect('produk.php');
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
}

// Handle edit request
$edit_data = null;
$edit_mode = false;
if (isset($_GET['edit'])) {
    $id_produk = validateInput($_GET['edit']);
    $result = $conn->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
        $edit_mode = true;
    }
}

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-box"></i> Manajemen Data Produk</h2>
        <hr>
    </div>
</div>

<!-- Tab Navigasi -->
<ul class="nav nav-tabs mb-4" id="produkTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="form-tab" data-bs-toggle="tab" data-bs-target="#form-content" type="button">
            <i class="bi bi-plus-square"></i> Tambah/Edit Produk
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="data-tab" data-bs-toggle="tab" data-bs-target="#data-content" type="button">
            <i class="bi bi-table"></i> Data Produk
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="produkTabsContent">
    <!-- Form Tab -->
    <div class="tab-pane fade show active" id="form-content" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo $edit_mode ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h5>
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
                
                <form method="POST" action="produk.php" novalidate>
                    <input type="hidden" name="action" value="<?php echo $edit_mode ? 'edit' : 'add'; ?>">
                    <?php if ($edit_mode): ?>
                    <input type="hidden" name="id_produk" value="<?php echo $edit_data['id_produk']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_umkm" class="form-label">Pilih UMKM <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_umkm" name="id_umkm" required>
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
                            <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                                   value="<?php echo $edit_data['nama_produk'] ?? ''; ?>" required>
                            <div class="error-message" id="error-nama_produk"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo $edit_data['deskripsi'] ?? ''; ?></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori_produk" class="form-label">Kategori Produk</label>
                            <input type="text" class="form-control" id="kategori_produk" name="kategori_produk" 
                                   value="<?php echo $edit_data['kategori_produk'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga_satuan" class="form-label">Harga Satuan <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" 
                                   step="0.01" value="<?php echo $edit_data['harga_satuan'] ?? ''; ?>" required>
                            <div class="error-message" id="error-harga_satuan"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stok" name="stok" 
                                   min="0" value="<?php echo $edit_data['stok'] ?? '0'; ?>" required>
                            <div class="error-message" id="error-stok"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="satuan" name="satuan" 
                                   placeholder="Contoh: pcs, buah, box, dll" value="<?php echo $edit_data['satuan'] ?? ''; ?>" required>
                            <div class="error-message" id="error-satuan"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success" onclick="return validateForm()">
                                <i class="bi bi-check"></i> <?php echo $edit_mode ? 'Update Produk' : 'Tambah Produk'; ?>
                            </button>
                            <?php if ($edit_mode): ?>
                            <a href="produk.php" class="btn btn-secondary">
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
        <a href="produk.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Form</a>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>UMKM</th>
                                <th>Kategori</th>
                                <th>Harga Satuan</th>
                                <th>Stok</th>
                                <th>Satuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT p.*, u.nama_umkm FROM produk p JOIN umkm u ON p.id_umkm = u.id_umkm ORDER BY p.id_produk DESC");
                            
                            if ($result->num_rows > 0) {
                                $no = 1;
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td><strong>" . $row['nama_produk'] . "</strong></td>";
                                    echo "<td>" . $row['nama_umkm'] . "</td>";
                                    echo "<td>" . ($row['kategori_produk'] ? $row['kategori_produk'] : '-') . "</td>";
                                    echo "<td>" . formatRupiah($row['harga_satuan']) . "</td>";
                                    echo "<td>";
                                    if ($row['stok'] > 20) {
                                        echo "<span class='badge bg-success'>" . $row['stok'] . " " . $row['satuan'] . "</span>";
                                    } elseif ($row['stok'] > 0) {
                                        echo "<span class='badge bg-warning'>" . $row['stok'] . " " . $row['satuan'] . "</span>";
                                    } else {
                                        echo "<span class='badge bg-danger'>Habis</span>";
                                    }
                                    echo "</td>";
                                    echo "<td>" . $row['satuan'] . "</td>";
                                    echo "<td><span class='badge bg-info'>" . ucfirst($row['status']) . "</span></td>";
                                    echo "<td>";
                                    echo "<a href='?edit=" . $row['id_produk'] . "' class='btn btn-sm btn-warning'>";
                                    echo "<i class='bi bi-pencil'></i></a>";
                                    echo "<form method='POST' action='produk.php' style='display:inline;' onsubmit='return confirm(\"Apakah Anda yakin?\");'>";
                                    echo "<input type='hidden' name='action' value='delete'>";
                                    echo "<input type='hidden' name='id_produk' value='" . $row['id_produk'] . "'>";
                                    echo "<button type='submit' class='btn btn-sm btn-danger'><i class='bi bi-trash'></i></button>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='9' class='text-center text-muted'>Belum ada data produk</td></tr>";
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
function validateForm() {
    let id_umkm = document.getElementById('id_umkm').value.trim();
    let nama_produk = document.getElementById('nama_produk').value.trim();
    let harga_satuan = document.getElementById('harga_satuan').value.trim();
    let stok = document.getElementById('stok').value.trim();
    let satuan = document.getElementById('satuan').value.trim();
    
    let valid = true;
    
    if (!id_umkm) {
        document.getElementById('error-id_umkm').textContent = 'UMKM harus dipilih';
        valid = false;
    } else {
        document.getElementById('error-id_umkm').textContent = '';
    }
    
    if (!nama_produk) {
        document.getElementById('error-nama_produk').textContent = 'Nama produk tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-nama_produk').textContent = '';
    }
    
    if (!harga_satuan) {
        document.getElementById('error-harga_satuan').textContent = 'Harga satuan tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-harga_satuan').textContent = '';
    }
    
    if (!stok) {
        document.getElementById('error-stok').textContent = 'Stok tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-stok').textContent = '';
    }
    
    if (!satuan) {
        document.getElementById('error-satuan').textContent = 'Satuan tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-satuan').textContent = '';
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
});
</script>

<?php include 'footer.php'; ?>
