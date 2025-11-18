<?php
session_start();

// Jika sudah login, arahkan ke halaman pilih kelas
if (isset($_SESSION['user_id'])) {
    header("Location: pilih_kelas.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kuis Interaktif Bahasa Indonesia</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">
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
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      line-height: 1.6;
    }

    .hero {
      text-align: center;
      max-width: 900px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
      width: 100%;
      animation: fadeIn 1s ease-out;
    }

    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      color: var(--text);
      font-weight: 700;
      line-height: 1.2;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .hero p {
      font-size: 1.3rem;
      margin-bottom: 2.5rem;
      color: var(--text-secondary);
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
      font-weight: 300;
    }

    .btn-container {
      display: flex;
      gap: 1.2rem;
      justify-content: center;
      flex-wrap: wrap;
      margin-bottom: 4rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      padding: 1rem 2.2rem;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 1.1rem;
      border: none;
      cursor: pointer;
      min-width: 200px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
      background: var(--primary);
      color: white;
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(179, 136, 255, 0.3);
      background: #9c64ff;
    }

    .btn-outline {
      background: transparent;
      border: 2px solid var(--primary);
      color: var(--primary);
    }

    .btn-outline:hover {
      background: rgba(179, 136, 255, 0.1);
      transform: translateY(-3px);
      color: white;
      border-color: white;
    }

    .guest-link {
      color: var(--primary-light);
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-block;
      margin-top: 1rem;
    }

    .guest-link:hover {
      color: white;
      text-decoration: underline;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2.5rem;
      margin: 5rem 0;
      text-align: center;
    }

    .feature {
      background: var(--card-bg);
      padding: 2.5rem 2rem;
      border-radius: 1.2rem;
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }

    .feature::before {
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

    .feature:hover {
      transform: translateY(-8px);
      background: var(--card-hover);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      border-color: rgba(255, 255, 255, 0.2);
    }

    .feature:hover::before {
      opacity: 1;
    }

    .feature i {
      font-size: 2.8rem;
      margin-bottom: 1.5rem;
      color: var(--primary);
      transition: all 0.3s ease;
    }

    .feature:hover i {
      transform: scale(1.1);
      color: var(--accent);
    }

    .feature h3 {
      font-size: 1.4rem;
      margin-bottom: 1rem;
      color: white;
      font-weight: 600;
    }

    .feature p {
      font-size: 1.05rem;
      color: var(--text-secondary);
      margin: 0;
      line-height: 1.7;
      font-weight: 300;
    }

    /* Animations */
    @keyframes fadeIn {
      from { 
        opacity: 0; 
        transform: translateY(20px); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0); 
      }
    }

    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }

    /* Decorative Elements */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(60px);
      z-index: -1;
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

    /* Responsive Design */
    @media (max-width: 1024px) {
      .hero h1 {
        font-size: 3rem;
      }
      
      .hero p {
        font-size: 1.2rem;
      }
      
      .features {
        gap: 2rem;
      }
    }

    @media (max-width: 768px) {
      body {
        padding: 1.5rem;
      }
      
      .hero h1 {
        font-size: 2.5rem;
        margin-bottom: 1.2rem;
      }
      
      .hero p {
        font-size: 1.1rem;
        margin-bottom: 2.5rem;
      }
      
      .btn {
        width: 100%;
        max-width: 300px;
        padding: 0.9rem 1.5rem;
        font-size: 1rem;
      }
      
      .btn-container {
        gap: 1rem;
        margin-bottom: 3rem;
      }
      
      .features {
        grid-template-columns: 1fr;
        margin: 3.5rem 0;
        gap: 1.5rem;
      }
      
      .feature {
        padding: 2rem 1.5rem;
      }
      
      .blob {
        display: none;
      }
    }

    @media (max-width: 480px) {
      .hero h1 {
        font-size: 2.2rem;
      }
      
      .hero p {
        font-size: 1rem;
      }
      
      .feature h3 {
        font-size: 1.3rem;
      }
      
      .feature p {
        font-size: 1rem;
      }
    }
    .main-title {
  font-family: 'Righteous', cursive;
  font-size: 3.7rem;
  font-weight: 700;
  color: #FFFFFF;
  text-transform: none;
  letter-spacing: 1px;
  margin-bottom: 1rem;
  text-shadow: 0 4px 25px rgba(0,0,0,0.25);
  animation: fadeInTitle 1s ease-out;
}

.main-title span {
  background: linear-gradient(90deg, #E1BEE7, #B388FF);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-size: 3.8rem;
}

@keyframes fadeInTitle {
  from {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
.hero h3 {
  background: linear-gradient(90deg, #E1BEE7, #B388FF);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: 600;
}
  </style>
</head>
<body>
  <!-- Decorative Blobs -->
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <div class="hero">
    <h1 class="main-title">QUIZ Khaya Bahasa: <span>Kuis Interaktif Anti Bosen!</span></h1>
    <h3>Belajar Bahasa Indonesia Kini Lebih Seru!</h3>
    <p>Ikuti kuis interaktif untuk kelas 10, 11, dan 12 — lengkap dengan materi, soal, dan skor otomatis.</p>

    <div class="btn-container">
      <a href="login.php" class="btn btn-primary">
        <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
      </a>
      <a href="register.php" class="btn btn-outline">
        <i class="fas fa-user-plus"></i> Daftar Akun Baru
      </a>
    </div>

    <a href="pilih_kelas.php" class="guest-link">
      <i class="fas fa-user"></i> Lanjut sebagai tamu
    </a>

    <div class="features">
      <div class="feature" style="animation-delay: 0.1s">
        <i class="fas fa-book-open"></i>
        <h3>Materi Komprehensif</h3>
        <p>Kurikulum lengkap untuk kelas 10-12 yang mencakup semua aspek penting dalam pembelajaran Bahasa Indonesia.</p>
      </div>
      
      <div class="feature" style="animation-delay: 0.2s">
        <i class="fas fa-tasks"></i>
        <h3>Bank Soal Berkualitas</h3>
        <p>Ribuan soal dengan berbagai tingkat kesulitan dan tipe soal untuk mengasah kemampuan Anda.</p>
      </div>
      
      <div class="feature" style="animation-delay: 0.3s">
        <i class="fas fa-chart-line"></i>
        <h3>Analisis Mendalam</h3>
        <p>Pantau perkembangan belajar dengan laporan detail dan rekomendasi pembelajaran yang personal.</p>
      </div>
    </div>
  </div>

  <script>
    // Add animation on scroll for features
    document.querySelectorAll('.feature').forEach((el, index) => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = `opacity 0.6s ease-out ${index * 0.2}s, transform 0.6s ease-out ${index * 0.2}s`;
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, { threshold: 0.1 });
      
      observer.observe(el);
    });
  </script>
</body>
</html>