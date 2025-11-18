<?php
session_start();
require "config.php";

// cek role di session, hanya admin boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?type=admin");
    exit;
}

$stats = [];

// Hitung jumlah soal - gunakan tabel 'soal' agar konsisten
$result = mysqli_query($db, "SELECT COUNT(*) as total FROM soal");
$stats['total_questions'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// Hitung jumlah user (role = user) dari tabel 'users'
$result = mysqli_query($db, "SELECT COUNT(*) as total FROM users WHERE role='user'");
$stats['total_users'] = mysqli_fetch_assoc($result)['total'] ?? 0;

// Ambil user terbaru (selain admin) tanpa created_at dari tabel 'users'
$recent_users = [];
$result = mysqli_query($db, "SELECT username FROM users WHERE role='user' ORDER BY id DESC LIMIT 5");
if ($result) {
    $recent_users = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Ujian Online</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f6fa;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 24px;
            text-align: center;
            position: relative;
        }

        .header::before { display: none; }

        .header h1 {
            font-size: 2em;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }

        .header .subtitle {
            opacity: 0.9;
            font-size: 1.1em;
            position: relative;
            z-index: 1;
        }

        .main-content {
            padding: 28px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: #ffffff;
            color: #1f2937;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before { display: none; }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .stat-value {
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
            color: #2563eb;
        }

        .stat-label {
            font-size: 0.95em;
            opacity: 0.8;
            text-transform: none;
            letter-spacing: 0.2px;
            position: relative;
            z-index: 1;
        }

        .recent-users {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
        }

        .recent-users h2 {
            color: #1f2937;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #2563eb;
            font-size: 1.2em;
        }

        .user-list {
            list-style: none;
        }

        .user-list li {
            padding: 12px 16px;
            margin-bottom: 8px;
            background: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid #2563eb;
            transition: all 0.2s ease;
            position: relative;
        }

        .user-list li:hover {
            transform: translateX(6px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.1);
            background: #2563eb;
            color: white;
        }

        .user-list li:before { content: ''; margin-right: 0; }

        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before { display: none; }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 28px;
            color: #666;
            font-style: italic;
        }

        .empty-state::before { content: ''; display: none; }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
            }

            .main-content {
                padding: 20px;
            }

            .header h1 {
                font-size: 2em;
            }

            .stat-value {
                font-size: 2em;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }

        .logout-btn {
            position: absolute;
            top: 16px;
            right: 16px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.9em;
            z-index: 2;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="logout.php" class="logout-btn">Logout</a>
            <h1>Dashboard Admin</h1>
            <div class="subtitle">Sistem Manajemen Ujian Online</div>
        </div>
        
        <div class="main-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?= $stats['total_questions'] ?></div>
                    <div class="stat-label">Total Soal</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $stats['total_users'] ?></div>
                    <div class="stat-label">Total User</div>
                </div>
            </div>

            <div class="recent-users">
                <h2>User Terbaru</h2>
                <?php if (!empty($recent_users)): ?>
                    <ul class="user-list">
                        <?php foreach ($recent_users as $u): ?>
                            <li><?= htmlspecialchars($u['username']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="empty-state">
                        Belum ada user yang terdaftar
                    </div>
                <?php endif; ?>
            </div>

            <div class="action-buttons">
                <a href="kelola_soal.php" class="btn">Kelola Soal</a>
                <a href="laporan.php" class="btn">Laporan</a>
            </div>
        </div>
    </div>
</body>
</html>