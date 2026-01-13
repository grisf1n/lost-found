<?php
// user/cari.php
require_once '../config/database.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

if (isAdmin()) {
    redirect('../admin/index.php');
}

// Build query
$my_reports = isset($_GET['my_reports']) ? true : false;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$jenis = isset($_GET['jenis']) ? $_GET['jenis'] : '';
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

$query = "
    SELECT l.*, u.nama as user_nama, k.nama_kategori, k.icon
    FROM laporan l 
    JOIN users u ON l.user_id = u.id 
    JOIN kategori k ON l.kategori_id = k.id 
    WHERE l.status = 'approved'
";

// Filter my reports
if ($my_reports) {
    $query = str_replace("WHERE l.status = 'approved'", "WHERE l.user_id = " . $_SESSION['user_id'], $query);
}

// Filter search
if ($search) {
    $query .= " AND (l.nama_barang LIKE '%$search%' OR l.deskripsi LIKE '%$search%' OR l.lokasi LIKE '%$search%')";
}

// Filter jenis
if ($jenis) {
    $query .= " AND l.jenis = '$jenis'";
}

// Filter kategori
if ($kategori) {
    $query .= " AND l.kategori_id = $kategori";
}

$query .= " ORDER BY l.created_at DESC";

$stmt = $conn->query($query);
$laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$stmt = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Barang - Lost & Found</title>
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
                <a href="lapor.php" class="menu-item">
                    <i class="fas fa-plus-circle"></i>
                    Buat Laporan
                </a>
                <a href="cari.php" class="menu-item active">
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
            <h1><?php echo $my_reports ? 'Laporan Saya' : 'Cari Barang'; ?></h1>
            <p><?php echo $my_reports ? 'Kelola semua laporan Anda' : 'Cari barang hilang atau temuan'; ?></p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <!-- Filter & Search -->
            <div class="card">
                <form method="GET" style="display: grid; gap: 15px;">
                    <?php if ($my_reports): ?>
                        <input type="hidden" name="my_reports" value="1">
                    <?php endif; ?>
                    
                    <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 15px;">
                        <div class="form-group" style="margin: 0;">
                            <label>Cari Barang</label>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari nama barang, lokasi..." 
                                   value="<?php echo $search; ?>">
                        </div>
                        
                        <div class="form-group" style="margin: 0;">
                            <label>Jenis</label>
                            <select name="jenis" class="form-control">
                                <option value="">Semua</option>
                                <option value="hilang" <?php echo $jenis === 'hilang' ? 'selected' : ''; ?>>
                                    ❌ Barang Hilang
                                </option>
                                <option value="temuan" <?php echo $jenis === 'temuan' ? 'selected' : ''; ?>>
                                    ✅ Barang Temuan
                                </option>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin: 0;">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control">
                                <option value="">Semua</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo $kategori == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo $cat['icon']; ?> <?php echo $cat['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Cari
                        </button>
                        <a href="<?php echo $my_reports ? 'cari.php?my_reports=1' : 'cari.php'; ?>" 
                           class="btn" style="background: #6b7280; color: white;">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                        <?php if (!$my_reports): ?>
                            <a href="cari.php?my_reports=1" class="btn" style="background: #10b981; color: white;">
                                <i class="fas fa-user"></i> Laporan Saya
                            </a>
                        <?php else: ?>
                            <a href="cari.php" class="btn" style="background: #2563eb; color: white;">
                                <i class="fas fa-globe"></i> Semua Laporan
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Results -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <?php echo $my_reports ? 'Laporan Saya' : 'Hasil Pencarian'; ?> 
                        (<?php echo count($laporan); ?>)
                    </h3>
                </div>
                
                <?php if (count($laporan) > 0): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; padding: 20px;">
                        <?php foreach ($laporan as $item): ?>
                            <div class="card" style="margin: 0; cursor: pointer; transition: transform 0.3s;" 
                                 onclick="showDetail(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <?php if ($item['foto']): ?>
                                    <img src="../assets/images/uploads/<?php echo $item['foto']; ?>" 
                                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px 8px 0 0; margin: -25px -25px 15px -25px;">
                                <?php else: ?>
                                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px 8px 0 0; margin: -25px -25px 15px -25px; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">
                                        <?php echo $item['icon']; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div style="display: flex; gap: 8px; margin-bottom: 10px;">
                                    <span class="badge <?php echo $item['jenis']; ?>">
                                        <?php echo $item['jenis'] === 'hilang' ? '❌ Hilang' : '✅ Temuan'; ?>
                                    </span>
                                    <span class="badge" style="background: #e5e7eb; color: #374151;">
                                        <?php echo $item['icon']; ?> <?php echo $item['nama_kategori']; ?>
                                    </span>
                                </div>
                                
                                <h4 style="margin-bottom: 10px; color: #1f2937;">
                                    <?php echo $item['nama_barang']; ?>
                                </h4>
                                
                                <p style="color: #6b7280; font-size: 14px; margin-bottom: 10px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?php echo $item['deskripsi'] ?: 'Tidak ada deskripsi'; ?>
                                </p>
                                
                                <div style="border-top: 1px solid #e5e7eb; padding-top: 10px; margin-top: 10px;">
                                    <div style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 13px; margin-bottom: 5px;">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo substr($item['lokasi'], 0, 40); ?><?php echo strlen($item['lokasi']) > 40 ? '...' : ''; ?>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 13px; margin-bottom: 5px;">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo date('d M Y', strtotime($item['tanggal_kejadian'])); ?>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 13px;">
                                        <i class="fas fa-user"></i>
                                        <?php echo $item['user_nama']; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 60px; color: #9ca3af;">
                        <i class="fas fa-search" style="font-size: 64px; margin-bottom: 20px; display: block;"></i>
                        <h3 style="color: #6b7280; margin-bottom: 10px;">Tidak ada hasil ditemukan</h3>
                        <p>Coba ubah filter pencarian Anda</p>
                        <?php if ($my_reports): ?>
                            <a href="lapor.php" class="btn btn-primary" style="margin-top: 20px;">
                                <i class="fas fa-plus"></i> Buat Laporan Baru
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Modal Detail -->
    <div id="detailModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 style="margin-bottom: 20px;">Detail Laporan</h2>
            <div id="detailContent"></div>
        </div>
    </div>
    
    <script>
        function showDetail(data) {
            const jenisLabel = data.jenis === 'hilang' ? 
                '<span class="badge hilang">❌ Barang Hilang</span>' : 
                '<span class="badge temuan">✅ Barang Temuan</span>';
            
            const fotoHtml = data.foto ? 
                `<img src="../assets/images/uploads/${data.foto}" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 8px; margin-bottom: 20px;">` : 
                `<div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center; color: white; font-size: 64px;">${data.icon}</div>`;
            
            document.getElementById('detailContent').innerHTML = `
                ${fotoHtml}
                <div style="line-height: 1.8;">
                    <div style="margin-bottom: 15px;">
                        ${jenisLabel}
                        <span class="badge" style="background: #e5e7eb; color: #374151; margin-left: 8px;">
                            ${data.icon} ${data.nama_kategori}
                        </span>
                    </div>
                    
                    <h3 style="color: #1f2937; margin-bottom: 15px;">${data.nama_barang}</h3>
                    
                    <div style="background: #f9fafb; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <p style="color: #374151; margin: 0;">${data.deskripsi || 'Tidak ada deskripsi'}</p>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 15px;">
                        <div>
                            <p style="color: #6b7280; margin: 0; font-size: 13px;">📍 Lokasi</p>
                            <p style="color: #1f2937; margin: 5px 0 0 0; font-weight: 600;">${data.lokasi}</p>
                        </div>
                        <div>
                            <p style="color: #6b7280; margin: 0; font-size: 13px;">📅 Tanggal Kejadian</p>
                            <p style="color: #1f2937; margin: 5px 0 0 0; font-weight: 600;">${new Date(data.tanggal_kejadian).toLocaleDateString('id-ID')}</p>
                        </div>
                    </div>
                    
                    <div style="border-top: 2px solid #e5e7eb; padding-top: 15px; margin-top: 15px;">
                        <p style="color: #6b7280; margin: 0 0 10px 0; font-size: 14px;">Hubungi Pelapor:</p>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <div style="flex: 1;">
                                <p style="margin: 0; color: #1f2937; font-weight: 600;">${data.user_nama}</p>
                                <p style="margin: 5px 0 0 0; color: #2563eb; font-weight: 600;">
                                    📱 ${data.no_telp}
                                </p>
                            </div>
                            <a href="https://wa.me/${data.no_telp.replace(/^0/, '62')}" 
                               target="_blank" 
                               class="btn btn-success">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                    
                    <p style="color: #9ca3af; font-size: 12px; margin-top: 15px;">
                        Dilaporkan: ${new Date(data.created_at).toLocaleString('id-ID')}
                    </p>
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