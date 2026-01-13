<?php
// user/dashboard.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

// Get user statistics
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_laporan = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ? AND jenis = 'hilang'");
$stmt->execute([$user_id]);
$total_hilang = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ? AND jenis = 'temuan'");
$stmt->execute([$user_id]);
$total_temuan = $stmt->fetch()['total'];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$user_id]);
$pending = $stmt->fetch()['total'];

// Get user's recent reports
$stmt = $conn->prepare("
    SELECT l.*, k.nama_kategori, k.icon
    FROM laporan l 
    JOIN kategori k ON l.kategori_id = k.id 
    WHERE l.user_id = ? 
    ORDER BY l.created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$my_reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Lost & Found</title>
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
                <a href="dashboard.php" class="menu-item active">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                <a href="lapor.php" class="menu-item">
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
            <h1>Selamat Datang, <?php echo $_SESSION['nama']; ?>! 👋</h1>
            <p>Kelola laporan barang hilang dan temuan Anda</p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-value"><?php echo $total_laporan; ?></div>
                    <div class="stat-label">Total Laporan Saya</div>
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
                
                <div class="stat-card red">
                    <div class="stat-value"><?php echo $total_hilang; ?></div>
                    <div class="stat-label">Barang Hilang</div>
                    <div class="stat-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-value"><?php echo $total_temuan; ?></div>
                    <div class="stat-label">Barang Temuan</div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                
                <div class="stat-card orange">
                    <div class="stat-value"><?php echo $pending; ?></div>
                    <div class="stat-label">Menunggu Verifikasi</div>
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <a href="lapor.php?jenis=hilang" style="text-decoration: none;">
                    <div class="card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; cursor: pointer; transition: transform 0.3s;">
                        <h3 style="margin-bottom: 10px;">❌ Laporkan Barang Hilang</h3>
                        <p style="opacity: 0.9; font-size: 14px;">Kehilangan barang? Buat laporan sekarang</p>
                    </div>
                </a>
                
                <a href="lapor.php?jenis=temuan" style="text-decoration: none;">
                    <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; cursor: pointer; transition: transform 0.3s;">
                        <h3 style="margin-bottom: 10px;">✅ Laporkan Barang Temuan</h3>
                        <p style="opacity: 0.9; font-size: 14px;">Menemukan barang? Laporkan di sini</p>
                    </div>
                </a>
                
                <a href="cari.php" style="text-decoration: none;">
                    <div class="card" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; cursor: pointer; transition: transform 0.3s;">
                        <h3 style="margin-bottom: 10px;">🔍 Cari Barang</h3>
                        <p style="opacity: 0.9; font-size: 14px;">Cari barang hilang atau temuan</p>
                    </div>
                </a>
            </div>
            
            <!-- My Reports -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Laporan Terbaru Saya</h3>
                    <a href="cari.php?my_reports=1" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Jenis</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($my_reports) > 0): ?>
                                <?php foreach ($my_reports as $report): ?>
                                    <tr>
                                        <td>#<?php echo $report['id']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $report['jenis']; ?>">
                                                <?php echo $report['jenis'] === 'hilang' ? '❌ Hilang' : '✅ Temuan'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?php echo $report['nama_barang']; ?></strong>
                                            <?php if ($report['foto']): ?>
                                                <br>
                                                <img src="../assets/images/uploads/<?php echo $report['foto']; ?>" 
                                                     class="image-preview">
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $report['icon']; ?> <?php echo $report['nama_kategori']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($report['tanggal_kejadian'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $report['status']; ?>">
                                                <?php echo ucfirst($report['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button onclick="showDetail(<?php echo htmlspecialchars(json_encode($report)); ?>)" 
                                                    class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #9ca3af; padding: 40px;">
                                        <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                        Belum ada laporan. <a href="lapor.php">Buat laporan pertama Anda</a>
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
        <div class="modal-content" style="max-width: 600px;">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 style="margin-bottom: 20px;">Detail Laporan</h2>
            <div id="detailContent"></div>
        </div>
    </div>
    
    <script>
        function showDetail(data) {
            const statusLabel = {
                'pending': '<span class="badge pending">⏳ Pending</span>',
                'approved': '<span class="badge approved">✅ Approved</span>',
                'resolved': '<span class="badge resolved">✔️ Resolved</span>'
            };
            
            const jenisLabel = data.jenis === 'hilang' ? 
                '<span class="badge hilang">❌ Barang Hilang</span>' : 
                '<span class="badge temuan">✅ Barang Temuan</span>';
            
            const fotoHtml = data.foto ? 
                `<img src="../assets/images/uploads/${data.foto}" style="width: 100%; max-width: 400px; border-radius: 8px; margin-top: 10px;">` : 
                '<p style="color: #9ca3af;">Tidak ada foto</p>';
            
            document.getElementById('detailContent').innerHTML = `
                <div style="line-height: 1.8;">
                    <p><strong>ID Laporan:</strong> #${data.id}</p>
                    <p><strong>Jenis:</strong> ${jenisLabel}</p>
                    <p><strong>Nama Barang:</strong> ${data.nama_barang}</p>
                    <p><strong>Kategori:</strong> ${data.icon} ${data.nama_kategori}</p>
                    <p><strong>Deskripsi:</strong><br>${data.deskripsi || '-'}</p>
                    <p><strong>Lokasi:</strong> ${data.lokasi}</p>
                    <p><strong>Tanggal Kejadian:</strong> ${new Date(data.tanggal_kejadian).toLocaleDateString('id-ID')}</p>
                    <p><strong>No. Telepon:</strong> ${data.no_telp}</p>
                    <p><strong>Status:</strong> ${statusLabel[data.status]}</p>
                    <p><strong>Dilaporkan:</strong> ${new Date(data.created_at).toLocaleString('id-ID')}</p>
                    <p><strong>Foto:</strong></p>
                    ${fotoHtml}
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