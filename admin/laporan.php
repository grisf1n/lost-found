<?php
// admin/laporan.php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

$success = '';
$error = '';

// Approve laporan
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $stmt = $conn->prepare("UPDATE laporan SET status = 'approved' WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Laporan berhasil disetujui!';
    }
}

// Delete laporan
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Get foto path
    $stmt = $conn->prepare("SELECT foto FROM laporan WHERE id = ?");
    $stmt->execute([$id]);
    $foto = $stmt->fetch()['foto'];
    
    // Delete foto file
    if ($foto && file_exists("../assets/images/uploads/" . $foto)) {
        unlink("../assets/images/uploads/" . $foto);
    }
    
    // Delete laporan
    $stmt = $conn->prepare("DELETE FROM laporan WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Laporan berhasil dihapus!';
    }
}

// Resolve laporan
if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];
    $stmt = $conn->prepare("UPDATE laporan SET status = 'resolved' WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Laporan ditandai sebagai selesai!';
    }
}

// Get all reports
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "
    SELECT l.*, u.nama as user_nama, u.no_telp as user_telp, k.nama_kategori 
    FROM laporan l 
    JOIN users u ON l.user_id = u.id 
    JOIN kategori k ON l.kategori_id = k.id 
    WHERE 1=1
";

if ($filter !== 'all') {
    $query .= " AND l.status = '$filter'";
}

if ($search) {
    $query .= " AND (l.nama_barang LIKE '%$search%' OR u.nama LIKE '%$search%' OR k.nama_kategori LIKE '%$search%')";
}

$query .= " ORDER BY l.created_at DESC";

$stmt = $conn->query($query);
$laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan - Lost & Found</title>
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
                <a href="laporan.php" class="menu-item active">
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
            <h1>Kelola Laporan</h1>
            <p>Kelola semua laporan barang hilang dan temuan</p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Filter & Search -->
            <div class="card">
                <form method="GET" style="display: flex; gap: 15px; align-items: end;">
                    <div class="form-group" style="flex: 1; margin: 0;">
                        <label>Cari Laporan</label>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama barang, pelapor, kategori..." value="<?php echo $search; ?>">
                    </div>
                    
                    <div class="form-group" style="width: 200px; margin: 0;">
                        <label>Filter Status</label>
                        <select name="filter" class="form-control">
                            <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>Semua</option>
                            <option value="pending" <?php echo $filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="resolved" <?php echo $filter === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    
                    <a href="laporan.php" class="btn" style="background: #6b7280; color: white;">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </form>
            </div>
            
            <!-- Reports Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Laporan (<?php echo count($laporan); ?>)</h3>
                </div>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pelapor</th>
                                <th>Kontak</th>
                                <th>Jenis</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($laporan) > 0): ?>
                                <?php foreach ($laporan as $item): ?>
                                    <tr>
                                        <td>#<?php echo $item['id']; ?></td>
                                        <td><?php echo $item['user_nama']; ?></td>
                                        <td><?php echo $item['no_telp']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $item['jenis']; ?>">
                                                <?php echo $item['jenis'] === 'hilang' ? '❌ Hilang' : '✅ Temuan'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong><?php echo $item['nama_barang']; ?></strong>
                                            <?php if ($item['foto']): ?>
                                                <br>
                                                <img src="../assets/images/uploads/<?php echo $item['foto']; ?>" 
                                                     class="image-preview" 
                                                     onclick="showImage(this.src)">
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $item['nama_kategori']; ?></td>
                                        <td><?php echo substr($item['lokasi'], 0, 30); ?><?php echo strlen($item['lokasi']) > 30 ? '...' : ''; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($item['tanggal_kejadian'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $item['status']; ?>">
                                                <?php echo ucfirst($item['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                                <?php if ($item['status'] === 'pending'): ?>
                                                    <a href="?approve=<?php echo $item['id']; ?>" 
                                                       class="btn btn-success btn-sm"
                                                       onclick="return confirm('Setujui laporan ini?')">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if ($item['status'] === 'approved'): ?>
                                                    <a href="?resolve=<?php echo $item['id']; ?>" 
                                                       class="btn btn-primary btn-sm"
                                                       onclick="return confirm('Tandai sebagai selesai?')">
                                                        <i class="fas fa-check-double"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <button onclick="showDetail(<?php echo htmlspecialchars(json_encode($item)); ?>)" 
                                                        class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                
                                                <a href="?delete=<?php echo $item['id']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Hapus laporan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; color: #9ca3af; padding: 40px;">
                                        <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                                        Tidak ada laporan ditemukan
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
    
    <!-- Modal Image -->
    <div id="imageModal" class="modal" onclick="this.style.display='none'">
        <div style="text-align: center; padding: 50px;">
            <img id="modalImage" style="max-width: 90%; max-height: 90vh; border-radius: 12px;">
        </div>
    </div>
    
    <script>
        function showDetail(data) {
            const statusLabel = {
                'pending': '<span class="badge pending">Pending</span>',
                'approved': '<span class="badge approved">Approved</span>',
                'resolved': '<span class="badge resolved">Resolved</span>'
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
                    <p><strong>Pelapor:</strong> ${data.user_nama}</p>
                    <p><strong>No. Telepon:</strong> ${data.no_telp}</p>
                    <p><strong>Jenis:</strong> ${jenisLabel}</p>
                    <p><strong>Nama Barang:</strong> ${data.nama_barang}</p>
                    <p><strong>Kategori:</strong> ${data.nama_kategori}</p>
                    <p><strong>Deskripsi:</strong><br>${data.deskripsi || '-'}</p>
                    <p><strong>Lokasi:</strong> ${data.lokasi}</p>
                    <p><strong>Tanggal Kejadian:</strong> ${new Date(data.tanggal_kejadian).toLocaleDateString('id-ID')}</p>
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
        
        function showImage(src) {
            document.getElementById('modalImage').src = src;
            document.getElementById('imageModal').style.display = 'block';
        }
        
        window.onclick = function(event) {
            if (event.target.id === 'detailModal') {
                closeModal();
            }
        }
    </script>
</body>
</html>