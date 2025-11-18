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
    :root {
      --primary: #B388FF;        /* Ungu pastel cerah */
      --primary-light: #D1C4E9;  /* Ungu pastel muda */
      --primary-dark: #7C4DFF;   /* Ungu pastel tua */
      --accent: #E1BEE7;        /* Ungu muda pastel */
      --text: #FFFFFF;          /* Putih */
      --text-secondary: #F3E5F5; /* Putih dengan sentuhan ungu muda */
      --bg: #4A148C;            /* Ungu tua sebagai latar belakang */
      --card-bg: rgba(255, 255, 255, 0.1);
      --card-hover: rgba(255, 255, 255, 0.15);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(135deg, var(--bg) 0%, var(--primary-dark) 100%);
      color: var(--text);
      font-family: 'Poppins', sans-serif;
      padding: 2rem 1rem;
      line-height: 1.6;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1rem;
    }

    .header {
      text-align: center;
      margin-bottom: 3.5rem;
      position: relative;
      z-index: 1;
    }

    .kelas-desc {
      color: var(--text-secondary);
      margin-bottom: 2rem;
      font-size: 1rem;
      line-height: 1.7;
      font-weight: 300;
    }

    .header h1 {
      font-size: 2.5rem;
      margin-bottom: 0.5rem;
      color: var(--text);
      font-weight: 700;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .header p {
      color: var(--text-secondary);
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto;
    }

    .kelas-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin: 3rem 0;
      position: relative;
      z-index: 1;
    }

    .kelas-card {
      background: var(--card-bg);
      border-radius: 1.2rem;
      padding: 2.5rem 2rem;
      text-align: center;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      cursor: pointer;
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .kelas-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--accent));
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .kelas-card:hover {
      transform: translateY(-8px) scale(1.02);
      background: var(--card-hover);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      border-color: rgba(255, 255, 255, 0.2);
    }

    .kelas-card:hover::before {
      opacity: 1;
    }

    .kelas-icon {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      background: linear-gradient(135deg, var(--primary-light), var(--accent));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      transition: all 0.3s ease;
    }

    .kelas-card:hover .kelas-icon {
      transform: scale(1.1);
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

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      padding: 0.9rem 2rem;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 1rem;
      border: none;
      cursor: pointer;
      background: var(--primary);
      color: white;
      width: auto;
      margin: 0 auto;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(60px);
      z-index: 0;
      animation: float 8s ease-in-out infinite;
    }

    .blob-1 {
      width: 500px;
      height: 500px;
      background: var(--primary);
      top: -150px;
      right: -150px;
      animation-delay: 0s;
      opacity: 0.15;
    }

    .blob-2 {
      width: 400px;
      height: 400px;
      background: var(--accent);
      bottom: -100px;
      left: -100px;
      animation-delay: 1s;
      opacity: 0.15;
    }

    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }

    @media (max-width: 768px) {
      .kelas-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }
      
      .header {
        margin-bottom: 2.5rem;
      }
      
      .header h1 {
        font-size: 2rem;
      }
      
      .kelas-card {
        padding: 2rem 1.5rem;
      }
      
      .blob {
        display: none;
      }
    }
    
    @media (max-width: 480px) {
      body {
        padding: 1.5rem 1rem;
      }
      
      .header h1 {
        font-size: 1.8rem;
      }
      
      .kelas-icon {
        font-size: 3rem;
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
