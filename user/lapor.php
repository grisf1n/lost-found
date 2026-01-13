<?php
// user/lapor.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $kategori_id = $_POST['kategori_id'];
    $jenis = $_POST['jenis'];
    $nama_barang = $_POST['nama_barang'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal_kejadian = $_POST['tanggal_kejadian'];
    $lokasi = $_POST['lokasi'];
    $no_telp = $_POST['no_telp'];
    
    // Handle file upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../assets/images/uploads/' . $new_filename;
            
            if (!is_dir('../assets/images/uploads/')) {
                mkdir('../assets/images/uploads/', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                $foto = $new_filename;
            }
        }
    }
    
    // Insert laporan
    $stmt = $conn->prepare("
        INSERT INTO laporan (user_id, kategori_id, jenis, nama_barang, deskripsi, foto, tanggal_kejadian, lokasi, no_telp) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    if ($stmt->execute([$user_id, $kategori_id, $jenis, $nama_barang, $deskripsi, $foto, $tanggal_kejadian, $lokasi, $no_telp])) {
        $success = 'Laporan berhasil dibuat! Menunggu verifikasi admin.';
    } else {
        $error = 'Gagal membuat laporan!';
    }
}

// Get categories
$stmt = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get jenis from URL
$jenis_default = isset($_GET['jenis']) ? $_GET['jenis'] : 'hilang';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - Lost & Found</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>🔍 Lost & Found</h3>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-label">MENU</div>
                <a href="dashboard.php" class="menu-item">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="lapor.php" class="menu-item active">
                    <i class="fas fa-plus-circle"></i>
                    Buat Laporan
                </a>
                <a href="cari.php" class="menu-item">
                    <i class="fas fa-search"></i>
                    Cari Barang
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-label">ACCOUNT</div>
                <a href="../auth/logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
        
        <div style="position: absolute; bottom: 20px; left: 20px; color: #9ca3af; font-size: 12px;">
            Logged in as:<br>
            <strong><?php echo $_SESSION['nama']; ?></strong>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="search-box">
                <i class="fas fa-search" style="color: #9ca3af;"></i>
                <input type="text" placeholder="Search...">
            </div>
            
            <div class="header-right">
                <i class="fas fa-bell" style="font-size: 20px; color: #9ca3af;"></i>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                    </div>
                    <span><?php echo $_SESSION['nama']; ?></span>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1>Buat Laporan Baru</h1>
            <p>Laporkan barang hilang atau temuan Anda</p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                    <a href="dashboard.php" style="margin-left: 10px;">Kembali ke Dashboard</a>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="card">
                    <h3 class="card-title" style="margin-bottom: 25px;">
                        <i class="fas fa-file-alt"></i> Form Laporan
                    </h3>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <!-- Jenis Laporan -->
                        <div class="form-group">
                            <label>Jenis Laporan <span style="color: red;">*</span></label>
                            <div style="display: flex; gap: 15px;">
                                <label style="display: flex; align-items: center; cursor: pointer; padding: 15px; border: 2px solid #e5e7eb; border-radius: 8px; flex: 1;">
                                    <input type="radio" name="jenis" value="hilang" 
                                           <?php echo $jenis_default === 'hilang' ? 'checked' : ''; ?> 
                                           style="margin-right: 10px;" required>
                                    <div>
                                        <strong style="display: block;">❌ Barang Hilang</strong>
                                        <small style="color: #6b7280;">Saya kehilangan barang</small>
                                    </div>
                                </label>
                                
                                <label style="display: flex; align-items: center; cursor: pointer; padding: 15px; border: 2px solid #e5e7eb; border-radius: 8px; flex: 1;">
                                    <input type="radio" name="jenis" value="temuan" 
                                           <?php echo $jenis_default === 'temuan' ? 'checked' : ''; ?> 
                                           style="margin-right: 10px;" required>
                                    <div>
                                        <strong style="display: block;">✅ Barang Temuan</strong>
                                        <small style="color: #6b7280;">Saya menemukan barang</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Kategori -->
                        <div class="form-group">
                            <label>Kategori Barang <span style="color: red;">*</span></label>
                            <select name="kategori_id" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo $cat['icon']; ?> <?php echo $cat['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Nama Barang -->
                        <div class="form-group">
                            <label>Nama Barang <span style="color: red;">*</span></label>
                            <input type="text" name="nama_barang" class="form-control" 
                                   placeholder="Contoh: iPhone 13 Pro Warna Biru" required>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div class="form-group">
                            <label>Deskripsi Detail</label>
                            <textarea name="deskripsi" class="form-control" 
                                      placeholder="Jelaskan ciri-ciri khusus barang, seperti warna, merek, kondisi, dll..."></textarea>
                            <small style="color: #6b7280;">Semakin detail, semakin mudah ditemukan</small>
                        </div>
                        
                        <!-- Foto -->
                        <div class="form-group">
                            <label>Foto Barang</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" 
                                   onchange="previewImage(this)">
                            <small style="color: #6b7280;">Format: JPG, PNG, GIF (Max 5MB)</small>
                            <div id="imagePreview" style="margin-top: 10px;"></div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <!-- Tanggal Kejadian -->
                            <div class="form-group">
                                <label>Tanggal Kejadian <span style="color: red;">*</span></label>
                                <input type="date" name="tanggal_kejadian" class="form-control" 
                                       max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <!-- No Telepon -->
                            <div class="form-group">
                                <label>No. Telepon <span style="color: red;">*</span></label>
                                <input type="text" name="no_telp" class="form-control" 
                                       placeholder="08xxxxxxxxxx" required>
                            </div>
                        </div>
                        
                        <!-- Lokasi -->
                        <div class="form-group">
                            <label>Lokasi <span style="color: red;">*</span></label>
                            <input type="text" name="lokasi" class="form-control" 
                                   placeholder="Contoh: Gedung A Lt. 2, Kampus XYZ" required>
                        </div>
                        
                        <div style="border-top: 1px solid #e5e7eb; padding-top: 20px; margin-top: 20px; display: flex; gap: 15px;">
                            <button type="submit" class="btn btn-primary" style="flex: 1;">
                                <i class="fas fa-paper-plane"></i> Submit Laporan
                            </button>
                            <a href="dashboard.php" class="btn" style="background: #6b7280; color: white;">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <img src="${e.target.result}" 
                             style="max-width: 300px; max-height: 300px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    `;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Auto select jenis from radio
        document.querySelectorAll('input[name="jenis"]').forEach(radio => {
            radio.addEventListener('change', function() {
                this.closest('label').style.borderColor = '#2563eb';
                this.closest('label').style.background = '#eff6ff';
                
                document.querySelectorAll('input[name="jenis"]').forEach(r => {
                    if (r !== this) {
                        r.closest('label').style.borderColor = '#e5e7eb';
                        r.closest('label').style.background = 'white';
                    }
                });
            });
        });
        
        // Trigger on load
        const checkedRadio = document.querySelector('input[name="jenis"]:checked');
        if (checkedRadio) {
            checkedRadio.closest('label').style.borderColor = '#2563eb';
            checkedRadio.closest('label').style.background = '#eff6ff';
        }
    </script>
</body>
</html>