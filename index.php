<?php
// index.php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found - Sistem Penemuan Barang Hilang</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .landing-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .landing-content {
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .landing-text {
            color: white;
        }
        .landing-text h1 {
            font-size: 48px;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .landing-text p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .landing-buttons {
            display: flex;
            gap: 15px;
        }
        .landing-buttons .btn {
            padding: 15px 30px;
            font-size: 16px;
            text-decoration: none;
        }
        .landing-card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
        }
        .feature-item {
            text-align: center;
            padding: 20px;
        }
        .feature-icon {
            font-size: 36px;
            margin-bottom: 10px;
        }
        @media (max-width: 768px) {
            .landing-content {
                grid-template-columns: 1fr;
            }
            .landing-text h1 {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <div class="landing-content">
            <div class="landing-text">
                <h1>🔍 Lost & Found</h1>
                <p>
                    Sistem informasi penemuan barang hilang yang memudahkan Anda untuk melaporkan 
                    dan mencari barang yang hilang atau ditemukan.
                </p>
                
                <div class="landing-buttons">
                    <a href="auth/login.php" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="auth/register.php" class="btn" style="background: white; color: #667eea;">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </div>
                
                <div style="margin-top: 40px; padding: 20px; background: rgba(255,255,255,0.1); border-radius: 12px;">
                    <h3 style="margin-bottom: 15px;">✨ Fitur Unggulan</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 10px;">
                            <i class="fas fa-check-circle"></i> Lapor barang hilang dengan mudah
                        </li>
                        <li style="margin-bottom: 10px;">
                            <i class="fas fa-check-circle"></i> Lapor barang temuan
                        </li>
                        <li style="margin-bottom: 10px;">
                            <i class="fas fa-check-circle"></i> Pencarian barang yang efektif
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i> Verifikasi admin untuk keamanan
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="landing-card">
                <h2 style="color: #2563eb; text-align: center; margin-bottom: 10px;">
                    Cara Kerja
                </h2>
                <p style="text-align: center; color: #6b7280; margin-bottom: 30px;">
                    Mudah dan cepat dalam 3 langkah
                </p>
                
                <div style="display: flex; flex-direction: column; gap: 25px;">
                    <div style="display: flex; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #2563eb; font-weight: 700; font-size: 20px; flex-shrink: 0;">
                            1
                        </div>
                        <div>
                            <h4 style="color: #1f2937; margin-bottom: 5px;">Daftar / Login</h4>
                            <p style="color: #6b7280; font-size: 14px; margin: 0;">
                                Buat akun atau login untuk mengakses sistem
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #2563eb; font-weight: 700; font-size: 20px; flex-shrink: 0;">
                            2
                        </div>
                        <div>
                            <h4 style="color: #1f2937; margin-bottom: 5px;">Buat Laporan</h4>
                            <p style="color: #6b7280; font-size: 14px; margin: 0;">
                                Laporkan barang hilang atau temuan dengan detail lengkap
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #eff6ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #2563eb; font-weight: 700; font-size: 20px; flex-shrink: 0;">
                            3
                        </div>
                        <div>
                            <h4 style="color: #1f2937; margin-bottom: 5px;">Cari & Temukan</h4>
                            <p style="color: #6b7280; font-size: 14px; margin: 0;">
                                Cari barang yang Anda cari atau tunggu dihubungi
                            </p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 30px; padding: 20px; background: #f9fafb; border-radius: 8px; text-align: center;">
                    <p style="color: #6b7280; margin: 0; font-size: 14px;">
                        <i class="fas fa-shield-alt" style="color: #10b981;"></i>
                        Semua laporan akan diverifikasi oleh admin untuk keamanan bersama
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>