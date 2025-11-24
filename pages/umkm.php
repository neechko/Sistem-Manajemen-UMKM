<?php
session_start();
include '../config/Database.php';
include '../config/Functions.php';

$title = "Data UMKM";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        // Validasi input
        $errors = [];
        
        if (isEmpty($_POST['nama_umkm'])) {
            $errors[] = "Nama UMKM tidak boleh kosong";
        }
        if (isEmpty($_POST['pemilik'])) {
            $errors[] = "Nama pemilik tidak boleh kosong";
        }
        if (isEmpty($_POST['alamat'])) {
            $errors[] = "Alamat tidak boleh kosong";
        }
        if (isEmpty($_POST['telepon'])) {
            $errors[] = "Telepon tidak boleh kosong";
        }
        if (isEmpty($_POST['kategori'])) {
            $errors[] = "Kategori tidak boleh kosong";
        }
        
        if (empty($errors)) {
            $nama_umkm = validateInput($_POST['nama_umkm']);
            $pemilik = validateInput($_POST['pemilik']);
            $alamat = validateInput($_POST['alamat']);
            $telepon = validateInput($_POST['telepon']);
            $email = validateInput($_POST['email']);
            $kategori = validateInput($_POST['kategori']);
            $tahun_berdiri = validateInput($_POST['tahun_berdiri']);
            
            $query = "INSERT INTO umkm (nama_umkm, pemilik, alamat, telepon, email, kategori, tahun_berdiri) 
                      VALUES ('$nama_umkm', '$pemilik', '$alamat', '$telepon', '$email', '$kategori', '$tahun_berdiri')";
            
            if ($conn->query($query)) {
                setFlash('success', 'Data UMKM berhasil ditambahkan');
                redirect('umkm.php');
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'edit') {
        $errors = [];
        $id_umkm = validateInput($_POST['id_umkm']);
        
        if (isEmpty($_POST['nama_umkm'])) {
            $errors[] = "Nama UMKM tidak boleh kosong";
        }
        if (isEmpty($_POST['pemilik'])) {
            $errors[] = "Nama pemilik tidak boleh kosong";
        }
        if (isEmpty($_POST['alamat'])) {
            $errors[] = "Alamat tidak boleh kosong";
        }
        if (isEmpty($_POST['telepon'])) {
            $errors[] = "Telepon tidak boleh kosong";
        }
        if (isEmpty($_POST['kategori'])) {
            $errors[] = "Kategori tidak boleh kosong";
        }
        
        if (empty($errors)) {
            $nama_umkm = validateInput($_POST['nama_umkm']);
            $pemilik = validateInput($_POST['pemilik']);
            $alamat = validateInput($_POST['alamat']);
            $telepon = validateInput($_POST['telepon']);
            $email = validateInput($_POST['email']);
            $kategori = validateInput($_POST['kategori']);
            $tahun_berdiri = validateInput($_POST['tahun_berdiri']);
            
            $query = "UPDATE umkm SET nama_umkm='$nama_umkm', pemilik='$pemilik', alamat='$alamat', 
                      telepon='$telepon', email='$email', kategori='$kategori', tahun_berdiri='$tahun_berdiri' 
                      WHERE id_umkm='$id_umkm'";
            
            if ($conn->query($query)) {
                setFlash('success', 'Data UMKM berhasil diupdate');
                redirect('umkm.php');
            } else {
                $errors[] = "Error: " . $conn->error;
            }
        }
    } elseif ($action == 'delete') {
        $id_umkm = validateInput($_POST['id_umkm']);
        $query = "DELETE FROM umkm WHERE id_umkm='$id_umkm'";
        
        if ($conn->query($query)) {
            setFlash('success', 'Data UMKM berhasil dihapus');
            redirect('umkm.php');
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
}

// Handle edit request
$edit_data = null;
$edit_mode = false;
if (isset($_GET['edit'])) {
    $id_umkm = validateInput($_GET['edit']);
    $result = $conn->query("SELECT * FROM umkm WHERE id_umkm='$id_umkm'");
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
        $edit_mode = true;
    }
}

include 'header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-shop"></i> Manajemen Data UMKM</h2>
        <hr>
    </div>
</div>

<!-- Tab Navigasi -->
<ul class="nav nav-tabs mb-4" id="umkmTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="form-tab" data-bs-toggle="tab" data-bs-target="#form-content" type="button">
            <i class="bi bi-plus-square"></i> Tambah/Edit UMKM
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="data-tab" data-bs-toggle="tab" data-bs-target="#data-content" type="button">
            <i class="bi bi-table"></i> Data UMKM
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="umkmTabsContent">
    <!-- Form Tab -->
    <div class="tab-pane fade show active" id="form-content" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo $edit_mode ? 'Edit UMKM' : 'Tambah UMKM Baru'; ?></h5>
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
                
                <form method="POST" action="umkm.php" novalidate>
                    <input type="hidden" name="action" value="<?php echo $edit_mode ? 'edit' : 'add'; ?>">
                    <?php if ($edit_mode): ?>
                    <input type="hidden" name="id_umkm" value="<?php echo $edit_data['id_umkm']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_umkm" class="form-label">Nama UMKM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_umkm" name="nama_umkm" 
                                   value="<?php echo $edit_data['nama_umkm'] ?? ''; ?>" required>
                            <div class="error-message" id="error-nama_umkm"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pemilik" class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pemilik" name="pemilik" 
                                   value="<?php echo $edit_data['pemilik'] ?? ''; ?>" required>
                            <div class="error-message" id="error-pemilik"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo $edit_data['alamat'] ?? ''; ?></textarea>
                            <div class="error-message" id="error-alamat"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="telepon" name="telepon" 
                                   value="<?php echo $edit_data['telepon'] ?? ''; ?>" required>
                            <div class="error-message" id="error-telepon"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo $edit_data['email'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori UMKM <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Makanan & Minuman" <?php echo ($edit_data['kategori'] ?? '') == 'Makanan & Minuman' ? 'selected' : ''; ?>>Makanan & Minuman</option>
                                <option value="Fashion" <?php echo ($edit_data['kategori'] ?? '') == 'Fashion' ? 'selected' : ''; ?>>Fashion</option>
                                <option value="Elektronik" <?php echo ($edit_data['kategori'] ?? '') == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                                <option value="Kerajinan" <?php echo ($edit_data['kategori'] ?? '') == 'Kerajinan' ? 'selected' : ''; ?>>Kerajinan</option>
                                <option value="Furniture" <?php echo ($edit_data['kategori'] ?? '') == 'Furniture' ? 'selected' : ''; ?>>Furniture</option>
                                <option value="Logam" <?php echo ($edit_data['kategori'] ?? '') == 'Logam' ? 'selected' : ''; ?>>Logam</option>
                                <option value="Lainnya" <?php echo ($edit_data['kategori'] ?? '') == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                            <div class="error-message" id="error-kategori"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tahun_berdiri" class="form-label">Tahun Berdiri</label>
                            <input type="number" class="form-control" id="tahun_berdiri" name="tahun_berdiri" 
                                   min="1900" max="2100" value="<?php echo $edit_data['tahun_berdiri'] ?? date('Y'); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success" onclick="return validateForm()">
                                <i class="bi bi-check"></i> <?php echo $edit_mode ? 'Update UMKM' : 'Tambah UMKM'; ?>
                            </button>
                            <?php if ($edit_mode): ?>
                            <a href="umkm.php" class="btn btn-secondary">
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
        <a href="umkm.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Form</a>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar UMKM</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama UMKM</th>
                                <th>Pemilik</th>
                                <th>Kategori</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Tahun Berdiri</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM umkm ORDER BY id_umkm DESC");
                            
                            if ($result->num_rows > 0) {
                                $no = 1;
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td><strong>" . $row['nama_umkm'] . "</strong></td>";
                                    echo "<td>" . $row['pemilik'] . "</td>";
                                    echo "<td><span class='badge bg-info'>" . $row['kategori'] . "</span></td>";
                                    echo "<td>" . $row['telepon'] . "</td>";
                                    echo "<td>" . ($row['email'] ? $row['email'] : '-') . "</td>";
                                    echo "<td>" . ($row['tahun_berdiri'] ? $row['tahun_berdiri'] : '-') . "</td>";
                                    echo "<td><span class='badge bg-success'>" . ucfirst($row['status']) . "</span></td>";
                                    echo "<td>";
                                    echo "<a href='?edit=" . $row['id_umkm'] . "' class='btn btn-sm btn-warning'>";
                                    echo "<i class='bi bi-pencil'></i></a>";
                                    echo "<form method='POST' action='umkm.php' style='display:inline;' onsubmit='return confirm(\"Apakah Anda yakin?\");'>";
                                    echo "<input type='hidden' name='action' value='delete'>";
                                    echo "<input type='hidden' name='id_umkm' value='" . $row['id_umkm'] . "'>";
                                    echo "<button type='submit' class='btn btn-sm btn-danger'><i class='bi bi-trash'></i></button>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='9' class='text-center text-muted'>Belum ada data UMKM</td></tr>";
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
    let nama_umkm = document.getElementById('nama_umkm').value.trim();
    let pemilik = document.getElementById('pemilik').value.trim();
    let alamat = document.getElementById('alamat').value.trim();
    let telepon = document.getElementById('telepon').value.trim();
    let kategori = document.getElementById('kategori').value.trim();
    
    let valid = true;
    
    if (!nama_umkm) {
        document.getElementById('error-nama_umkm').textContent = 'Nama UMKM tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-nama_umkm').textContent = '';
    }
    
    if (!pemilik) {
        document.getElementById('error-pemilik').textContent = 'Nama pemilik tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-pemilik').textContent = '';
    }
    
    if (!alamat) {
        document.getElementById('error-alamat').textContent = 'Alamat tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-alamat').textContent = '';
    }
    
    if (!telepon) {
        document.getElementById('error-telepon').textContent = 'Telepon tidak boleh kosong';
        valid = false;
    } else {
        document.getElementById('error-telepon').textContent = '';
    }
    
    if (!kategori) {
        document.getElementById('error-kategori').textContent = 'Kategori tidak boleh dipilih';
        valid = false;
    } else {
        document.getElementById('error-kategori').textContent = '';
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
