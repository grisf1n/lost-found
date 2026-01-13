<?php
// admin/users.php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$success = '';
$error = '';

// Delete user
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Don't allow deleting own account
    if ($id == $_SESSION['user_id']) {
        $error = 'Tidak dapat menghapus akun sendiri!';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
        if ($stmt->execute([$id])) {
            $success = 'User berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus user!';
        }
    }
}

// Get all users
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM users WHERE role = 'user'";

if ($search) {
    $query .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%' OR no_telp LIKE '%$search%')";
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->query($query);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Lost & Found</title>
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
                <a href="users.php" class="menu-item active">
                    <i class="fas fa-users"></i>
                    Kelola User
                </a>
                <a href="laporan.php" class="menu-item">
                    <i class="fas fa-file-alt"></i>
                    Kelola Laporan
                </a>
                <a href="kategori.php" class="menu-item">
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
            <h1>Kelola User</h1>
            <p>Kelola semua pengguna sistem Lost & Found</p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Search -->
            <div class="card">
                <form method="GET" style="display: flex; gap: 15px; align-items: end;">
                    <div class="form-group" style="flex: 1; margin: 0;">
                        <label>Cari User</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama, email, atau no. telepon..." 
                               value="<?php echo $search; ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    
                    <a href="users.php" class="btn" style="background: #6b7280; color: white;">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </form>
            </div>
            
            <!-- Users Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar User (<?php echo count($users); ?>)</h3>
                </div>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Terdaftar</th>
                                <th>Total Laporan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($users) > 0): ?>
                                <?php foreach ($users as $user): ?>
                                    <?php
                                    // Get user's report count
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ?");
                                    $stmt->execute([$user['id']]);
                                    $laporan_count = $stmt->fetch()['total'];
                                    ?>
                                    <tr>
                                        <td>#<?php echo $user['id']; ?></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div class="user-avatar" style="width: 35px; height: 35px; font-size: 14px;">
                                                    <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                                                </div>
                                                <strong><?php echo $user['nama']; ?></strong>
                                            </div>
                                        </td>
                                        <td><?php echo $user['email']; ?></td>
                                        <td><?php echo $user['no_telp']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <span class="badge" style="background: #dbeafe; color: #2563eb;">
                                                <?php echo $laporan_count; ?> Laporan
                                            </span>
                                        </td>
                                        <td>
                                            <button onclick="showDetail(<?php echo htmlspecialchars(json_encode($user)); ?>, <?php echo $laporan_count; ?>)" 
                                                    class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i> Detail
                                            </button>
                                            
                                            <a href="?delete=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Hapus user ini? Semua laporan user juga akan terhapus!')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #9ca3af; padding: 40px;">
                                        <i class="fas fa-users" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                        Tidak ada user ditemukan
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Detail -->
    <div id="detailModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 style="margin-bottom: 20px;">Detail User</h2>
            <div id="detailContent"></div>
        </div>
    </div>
    
    <script>
        function showDetail(data, laporanCount) {
            document.getElementById('detailContent').innerHTML = `
                <div style="line-height: 1.8;">
                    <p><strong>ID User:</strong> #${data.id}</p>
                    <p><strong>Nama Lengkap:</strong> ${data.nama}</p>
                    <p><strong>Email:</strong> ${data.email}</p>
                    <p><strong>No. Telepon:</strong> ${data.no_telp}</p>
                    <p><strong>Role:</strong> <span class="badge" style="background: #dbeafe; color: #2563eb;">User</span></p>
                    <p><strong>Terdaftar:</strong> ${new Date(data.created_at).toLocaleString('id-ID')}</p>
                    <p><strong>Total Laporan:</strong> <span class="badge" style="background: #d1fae5; color: #10b981;">${laporanCount} Laporan</span></p>
                </div>
            `;
            document.getElementById('detailModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('detailModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target.id === 'detailModal') {
                closeModal();
            }
        }
    </script>
</body>
</html>