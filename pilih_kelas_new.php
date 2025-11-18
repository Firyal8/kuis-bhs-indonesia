<?php
session_start();
require "config.php";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pilih Kelas - Kuis Bahasa Indonesia</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #6A0DAD 0%, #9D4EDD 100%);
      color: white;
      padding: 2rem 1rem;
    }

    .header {
      text-align: center;
      margin-bottom: 3rem;
      animation: fadeIn 0.8s ease-out;
    }

    .welcome-text {
      max-width: 700px;
      margin: 0 auto 1.5rem;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 1rem;
      padding: 1.5rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .kelas-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      max-width: 1000px;
      margin: 0 auto;
    }

    .kelas-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 1rem;
      padding: 2rem;
      text-align: center;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      cursor: pointer;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .kelas-card:hover {
      transform: translateY(-5px);
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .kelas-icon {
      font-size: 3.5rem;
      color: white;
      background: rgba(255, 255, 255, 0.15);
      width: 100px;
      height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      margin: 0 auto 1.5rem;
      transition: all 0.3s ease;
    }

    .kelas-card:hover .kelas-icon {
      transform: scale(1.1);
      background: rgba(255, 255, 255, 0.25);
    }

    .kelas-card h3 {
      font-size: 1.75rem;
      margin-bottom: 0.75rem;
      color: white;
    }

    .kelas-card p {
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 1.5rem;
      flex-grow: 1;
    }

    .btn-logout {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      margin: 0.5rem;
      padding: 0.75rem 1.5rem;
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 50px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-logout:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
      text-decoration: none;
    }

    .btn-outline {
      background: transparent;
      border: 2px solid white;
      color: white;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      text-decoration: none;
      display: inline-block;
      margin-top: 1rem;
      transition: all 0.3s ease;
    }

    .btn-outline:hover {
      background: white;
      color: #6A0DAD;
    }

    @media (max-width: 768px) {
      .kelas-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
      }
      
      .kelas-card {
        padding: 1.5rem 1rem;
      }
      
      .kelas-card h3 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Pilih Kelas Kuis</h1>
      
      <div class="welcome-text">
        <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Siswa'); ?></strong>!</p>
        <p>Silakan pilih kelas yang ingin Anda ikuti kuisnya. Pilihlah sesuai dengan tingkat pendidikan Anda untuk pengalaman belajar yang optimal.</p>
      </div>
    </div>

    <div class="kelas-grid">
      <div class="kelas-card" onclick="window.location.href='materi10.php'">
        <div class="kelas-icon">
          <i class="fas fa-book"></i>
        </div>
        <h3>Kelas 10</h3>
        <p>Pelajari materi dasar Bahasa Indonesia untuk kelas 10 dengan kuis interaktif yang menyenangkan.</p>
        <a href="materi10.php" class="btn-outline">Mulai Belajar</a>
      </div>
      
      <div class="kelas-card" onclick="window.location.href='materi11.php'">
        <div class="kelas-icon">
          <i class="fas fa-book-open"></i>
        </div>
        <h3>Kelas 11</h3>
        <p>Tingkatkan pemahaman Bahasa Indonesia dengan materi kelas 11 yang lebih mendalam.</p>
        <a href="materi11.php" class="btn-outline">Mulai Belajar</a>
      </div>
      
      <div class="kelas-card" onclick="window.location.href='materi12.php'">
        <div class="kelas-icon">
          <i class="fas fa-graduation-cap"></i>
        </div>
        <h3>Kelas 12</h3>
        <p>Persiapan ujian akhir dengan bank soal lengkap dan pembahasan mendetail.</p>
        <a href="materi12.php" class="btn-outline">Mulai Belajar</a>
      </div>
    </div>

    <div style="text-align: center; margin-top: 3rem;">
      <a href="index.php" class="btn-logout">
        <i class="fas fa-home"></i> Kembali ke Beranda
      </a>
      <a href="logout.php" class="btn-logout">
        <i class="fas fa-sign-out-alt"></i> Keluar
      </a>
    </div>
  </div>
</body>
</html>
