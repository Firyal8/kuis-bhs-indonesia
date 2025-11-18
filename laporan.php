<?php
session_start();
include "config.php";

// Cek login & level admin
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Ambil total soal
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total_soal FROM soal");
$total_soal = mysqli_fetch_assoc($result)['total_soal'] ?? 0;

// Ambil total user
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total_user FROM user WHERE level='user'");
$total_user = mysqli_fetch_assoc($result)['total_user'] ?? 0;

// Ambil skor peserta terakhir (asumsi ada tabel 'nilai' dengan kolom id_user, skor, tanggal)
$nilai_terbaru = [];
$result = mysqli_query($koneksi, "
    SELECT n.id_user, u.username, n.skor, n.tanggal 
    FROM nilai n 
    JOIN user u ON n.id_user = u.username
    ORDER BY n.tanggal DESC
    LIMIT 10
");
if ($result) {
    $nilai_terbaru = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Ambil user terbaru
$user_terbaru = [];
$result = mysqli_query($koneksi, "SELECT username, nama FROM user WHERE level='user' ORDER BY id DESC LIMIT 5");
if ($result) {
    $user_terbaru = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Kuis</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8f9fa; font-family: Arial, sans-serif; }
.container { margin-top: 40px; }
.card { margin-bottom: 20px; }
</style>
</head>
<body>
<div class="container">
    <h3 class="mb-4">Laporan Admin - Sistem Kuis</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Soal</h5>
                    <h3><?= $total_soal ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total User</h5>
                    <h3><?= $total_user ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Skor Peserta Terbaru</div>
        <div class="card-body">
            <?php if(!empty($nilai_terbaru)): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Skor</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($nilai_terbaru as $n): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($n['username']) ?></td>
                        <td><?= $n['skor'] ?></td>
                        <td><?= $n['tanggal'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-center">Belum ada skor peserta.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">User Terbaru</div>
        <div class="card-body">
            <?php if(!empty($user_terbaru)): ?>
            <ul class="list-group">
                <?php foreach($user_terbaru as $u): ?>
                <li class="list-group-item"><?= htmlspecialchars($u['username']) ?> - <?= htmlspecialchars($u['nama']) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php else: ?>
            <p class="text-center">Belum ada user terdaftar.</p>
            <?php endif; ?>
        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
</body>
</html>
