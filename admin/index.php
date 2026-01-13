<?php
// admin/index.php
require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../auth/login.php');
}

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$total_users = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM laporan");
$total_laporan = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'pending'");
$pending = $stmt->fetch()['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'approved'");
$approved = $stmt->fetch()['total'];

// Recent reports
$stmt = $conn->query("
    SELECT l.*, u.nama as user_nama, k.nama_kategori 
    FROM laporan l 
    JOIN users u ON l.user_id = u.id 
    JOIN kategori k ON l.kategori_id = k.id 
    ORDER BY l.created_at DESC 
    LIMIT 10
");
$recent_reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lost & Found</title>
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
                <a href="index.php" class="menu-item active">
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
            <h1>Dashboard</h1>
            <p>Selamat datang di sistem manajemen Lost & Found</p>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-value"><?php echo $total_users; ?></div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                
                <div class="stat-card orange">
                    <div class="stat-value"><?php echo $total_laporan; ?></div>
                    <div class="stat-label">Total Laporan</div>
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
                
                <div class="stat-card green">
                    <div class="stat-value"><?php echo $approved; ?></div>
                    <div class="stat-label">Laporan Disetujui</div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                
                <div class="stat-card red">
                    <div class="stat-value"><?php echo $pending; ?></div>
                    <div class="stat-label">Menunggu Persetujuan