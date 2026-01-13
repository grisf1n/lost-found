<?php
// admin/kategori.php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$success = '';
$error = '';

// Add kategori
if (isset($_POST['add'])) {
    $nama = $_POST['nama_kategori'];
    $icon = $_POST['icon'];
    
    $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori, icon) VALUES (?, ?)");
    if ($stmt->execute([$nama, $icon])) {
        $success = 'Kategori berhasil ditambahkan!';
    } else {
        $error = 'Gagal menambahkan kategori!';
    }
}

// Delete kategori
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Check if kategori is used
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE kategori_id = ?");
    $stmt->execute([$id]);
    $used = $stmt->fetch()['total'];
    
    if ($used > 0) {
        $error = "Kategori tidak dapat dihapus karena masih digunakan pada $used laporan!";
    } else {
        $stmt = $conn->prepare("DELETE FROM kategori WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = 'Kategori berhasil dihapus!';
        }
    }
}

// Get all kategori
$stmt = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
$kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Lost & Found</title>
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
                <div class="menu-label">CORE</div>
                <a href="index.php" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    Dashboard
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-label">MANAGEMENT</div>
                <a href="users.php" class="menu-item">
                    <i class="fas fa-users"></i>
                    Kelola User
                </a>
                <a href="laporan.php" class="menu-item">
                    <i class="fas fa-file-alt"></i>
                    Kelola Laporan
                </a>
                <a href="kategori.php" class="menu-item active">
                    <i class="fas fa-tags"></i>
                    Kelola Kategori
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
            <h1>Kelola Kategori</h1>
            <p>Kelola kategori barang hilang dan temuan</p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
                <!-- Add Kategori Form -->
                <div class="card">
                    <h3 class="card-title" style="margin-bottom: 20px;">Tambah Kategori Baru</h3>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Icon Emoji</label>
                            <input type="text" name="icon" class="form-control" 
                                   placeholder="Contoh: 📱, 📄, 🚗" required>
                            <small style="color: #6b7280;">Gunakan emoji sebagai icon</small>
                        </div>
                        
                        <button type="submit" name="add" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </button>
                    </form>
                </div>
                
                <!-- Kategori List -->
                <div class="card">
                    <h3 class="card-title" style="margin-bottom: 20px;">
                        Daftar Kategori (<?php echo count($kategori); ?>)
                    </h3>
                    
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Icon</th>
                                    <th>Nama Kategori</th>
                                    <th>Jumlah Laporan</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($kategori) > 0): ?>
                                    <?php foreach ($kategori as $kat): ?>
                                        <?php
                                        // Get laporan count
                                        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE kategori_id = ?");
                                        $stmt->execute([$kat['id']]);
                                        $laporan_count = $stmt->fetch()['total'];
                                        ?>
                                        <tr>
                                            <td>#<?php echo $kat['id']; ?></td>
                                            <td style="font-size: 24px;"><?php echo $kat['icon']; ?></td>
                                            <td><strong><?php echo $kat['nama_kategori']; ?></strong></td>
                                            <td>
                                                <span class="badge" style="background: #dbeafe; color: #2563eb;">
                                                    <?php echo $laporan_count; ?> Laporan
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($kat['created_at'])); ?></td>
                                            <td>
                                                <?php if ($laporan_count == 0): ?>
                                                    <a href="?delete=<?php echo $kat['id']; ?>" 
                                                       class="btn btn-danger btn-sm"
                                                       onclick="return confirm('Hapus kategori ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                <?php else: ?>
                                                    <button class="btn btn-sm" 
                                                            style="background: #9ca3af; color: white; cursor: not-allowed;" 
                                                            disabled
                                                            title="Tidak dapat dihapus karena masih digunakan">
                                                        <i class="fas fa-lock"></i> Terkunci
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: #9ca3af; padding: 40px;">
                                            <i class="fas fa-tags" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                            Belum ada kategori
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
</body>
</html>