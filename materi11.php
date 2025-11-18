<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
  header("Location: login.php");
  exit;
}
// Data materi Kelas 11
$materi = [
  "prosedur" => [
    "judul" => "Teks Prosedur Kompleks",
    "penjelasan" => "Teks prosedur kompleks adalah jenis teks yang memberikan panduan langkah-langkah sistematis untuk menyelesaikan suatu aktivitas atau membuat sesuatu. Teks ini sangat penting karena membantu pembaca memahami cara melakukan sesuatu dengan benar dan terstruktur.",
    "struktur" => [
      ["judul" => "Tujuan", "isi" => "Menjelaskan hasil yang ingin dicapai dari prosedur."],
      ["judul" => "Alat/Bahan", "isi" => "Daftar alat atau bahan yang diperlukan (bila relevan)."],
      ["judul" => "Langkah-langkah", "isi" => "Urutan langkah kerja secara sistematis dari awal hingga akhir."]
    ],
    "kaidah" => [
      ["judul" => "Kata kerja perintah", "isi" => "Gunakan kata kerja imperatif seperti campurkan, panaskan, tekan."],
      ["judul" => "Konjungsi penanda urutan", "isi" => "Kemudian, selanjutnya, setelah itu, terakhir."],
      ["judul" => "Kalimat saran/larangan", "isi" => "Hindari..., sebaiknya..., jangan...."]
    ]
  ],
  "eksplanasi" => [
    "judul" => "Teks Eksplanasi",
    "penjelasan" => "Teks eksplanasi adalah teks yang berisi penjelasan tentang proses terjadinya atau terbentuknya suatu fenomena, baik fenomena alam maupun sosial. Teks ini bertujuan untuk memberikan pemahaman yang mendalam kepada pembaca tentang sebab-akibat dari suatu peristiwa.",
    "struktur" => [
      ["judul" => "Pernyataan Umum", "isi" => "Paparan topik/fenomena yang dibahas."],
      ["judul" => "Deretan Penjelas", "isi" => "Rangkaian sebab-akibat atau tahapan proses yang menjelaskan fenomena."],
      ["judul" => "Interpretasi", "isi" => "Simpulan atau opini penulis (opsional)."]
    ],
    "kaidah" => [
      ["judul" => "Konjungsi kausalitas", "isi" => "Sebab, karena, sehingga, akibatnya."],
      ["judul" => "Istilah ilmiah", "isi" => "Kosakata teknis sesuai fenomena yang dibahas."],
      ["judul" => "Kalimat pasif", "isi" => "Sering digunakan untuk menekankan proses."]
    ]
  ],
  "ceramah" => [
    "judul" => "Teks Ceramah",
    "penjelasan" => "Teks ceramah adalah naskah yang digunakan sebagai panduan saat menyampaikan pidato atau orasi di depan khalayak. Teks ini dirancang untuk menyampaikan informasi, pengetahuan, atau pandangan tertentu kepada pendengar dengan cara yang terstruktur dan menarik.",
    "struktur" => [
      ["judul" => "Pendahuluan", "isi" => "Salam pembuka, pengenalan topik, dan latar belakang."] ,
      ["judul" => "Isi", "isi" => "Pembahasan topik dengan argumen dan contoh yang relevan."],
      ["judul" => "Penutup", "isi" => "Simpulan, harapan, dan salam penutup."]
    ],
    "kaidah" => [
      ["judul" => "Bahasa baku", "isi" => "Menggunakan bahasa Indonesia yang baik dan benar."],
      ["judul" => "Kata sapaan", "isi" => "Hadirin, saudara-saudara, bapak/ibu sekalian."],
      ["judul" => "Kalimat persuasif", "isi" => "Mengajak, menyarankan, atau menganjurkan."]
    ]
  ],
  "cerpen" => [
    "judul" => "Cerita Pendek (Cerpen)",
    "penjelasan" => "Cerpen adalah bentuk karya sastra fiksi yang menceritakan sebagian kecil dari kehidupan tokoh dengan fokus pada satu konflik utama. Meskipun singkat, cerpen memiliki unsur-unsur pembangun yang lengkap seperti tokoh, latar, alur, dan tema.",
    "struktur" => [
      ["judul" => "Abstrak", "isi" => "Ringkasan singkat cerita (opsional)."],
      ["judul" => "Orientasi", "isi" => "Pengenalan latar, tokoh, dan suasana."],
      ["judul" => "Komplikasi", "isi" => "Munculnya konflik atau masalah."],
      ["judul" => "Evaluasi", "isi" => "Penyelesaian konflik."],
      ["judul" => "Koda", "isi" => "Pesan moral atau nilai kehidupan."]
    ],
    "kaidah" => [
      ["judul" => "Dialog", "isi" => "Percakapan antar tokoh."],
      ["judul" => "Bahasa konotatif", "isi" => "Menggunakan makna kias atau simbolik."],
      ["judul" => "Sudut pandang", "isi" => "Cara penceritaan (orang pertama/ketiga)."]
    ]
  ],
  "proposal" => [
    "judul" => "Proposal Kegiatan/Penelitian",
    "penjelasan" => "Proposal adalah dokumen tertulis yang disusun secara sistematis dan terperinci sebagai bentuk perencanaan awal dari suatu kegiatan atau penelitian. Tujuan utamanya adalah untuk mendapatkan persetujuan atau dukungan dari pihak terkait.",
    "struktur" => [
      ["judul" => "Pendahuluan", "isi" => "Latar belakang, rumusan masalah, tujuan."],
      ["judul" => "Landasan Teori", "isi" => "Dasar pemikiran atau teori pendukung."],
      ["judul" => "Metode", "isi" => "Cara pelaksanaan kegiatan/penelitian."],
      ["judul" => "Jadwal dan Anggaran", "isi" => "Rencana waktu dan biaya."]
    ],
    "kaidah" => [
      ["judul" => "Bahasa formal", "isi" => "Menggunakan bahasa baku dan ilmiah."],
      ["judul" => "Sistematika jelas", "isi" => "Urutan logis dan mudah dipahami."],
      ["judul" => "Fakta dan data", "isi" => "Didukung data yang valid dan akurat."]
    ]
  ],
  "karyailmiah" => [
    "judul" => "Karya Ilmiah",
    "penjelasan" => "Karya ilmiah adalah hasil pemikiran atau penelitian yang disusun secara sistematis dengan menggunakan metode ilmiah dan bahasa yang baku. Karya tulis ini bertujuan untuk mengungkapkan kebenaran ilmiah berdasarkan data dan fakta yang dapat dipertanggungjawabkan.",
    "struktur" => [
      ["judul" => "Pendahuluan", "isi" => "Latar belakang, rumusan masalah, tujuan."],
      ["judul" => "Kajian Pustaka", "isi" => "Teori dan penelitian terdahulu."],
      ["judul" => "Metodologi", "isi" => "Cara penelitian dilakukan."],
      ["judul" => "Pembahasan", "isi" => "Analisis hasil temuan."],
      ["judul" => "Simpulan dan Saran", "isi" => "Intisari hasil dan rekomendasi."]
    ],
    "kaidah" => [
      ["judul" => "Objektif", "isi" => "Berdasarkan fakta dan data."],
      ["judul" => "Sistematis", "isi" => "Mengikuti kaidah penulisan ilmiah."],
      ["judul" => "Kutipan dan daftar pustaka", "isi" => "Mencantumkan sumber referensi."]
    ]
  ],
  "resensi" => [
    "judul" => "Resensi Buku/Artikel",
    "penjelasan" => "Resensi adalah ulasan kritis yang berisi tinjauan terhadap suatu karya, baik buku, film, musik, atau karya seni lainnya. Tujuan utamanya adalah memberikan gambaran kepada pembaca tentang isi karya tersebut sekaligus memberikan penilaian objektif.",
    "struktur" => [
      ["judul" => "Identitas Karya", "isi" => "Judul, pengarang, penerbit, tahun terbit, tebal halaman."],
      ["judul" => "Sinopsis", "isi" => "Ringkasan isi karya."],
      ["judul" => "Kelebihan dan Kekurangan", "isi" => "Analisis aspek positif dan negatif."],
      ["judul" => "Nilai Karya", "isi" => "Manfaat dan kontribusi karya."]
    ],
    "kaidah" => [
      ["judul" => "Kritis-analitis", "isi" => "Memberikan penilaian objektif."],
      ["judul" => "Argumentatif", "isi" => "Didukung alasan yang logis."],
      ["judul" => "Komparatif", "isi" => "Membandingkan dengan karya sejenis."]
    ]
  ]
];

$id = $_GET["id"] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materi Kelas 11 - Kuis Bahasa Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --primary: #B388FF;
      --primary-light: #D1C4E9;
      --primary-dark: #7C4DFF;
      --accent: #E1BEE7;
      --text: #FFFFFF;
      --text-secondary: #F3E5F5;
      --bg: #4A148C;
      --card-bg: rgba(255, 255, 255, 0.1);
      --card-hover: rgba(255, 255, 255, 0.15);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--bg) 0%, var(--primary-dark) 100%);
      color: var(--text);
      line-height: 1.6;
      padding: 2rem;
      min-height: 100vh;
    }
    
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="books" width="50" height="50" patternUnits="userSpaceOnUse"><rect width="50" height="50" fill="rgba(255,255,255,0.02)"/><rect x="10" y="15" width="12" height="20" fill="rgba(255,255,255,0.05)" rx="2"/><rect x="25" y="12" width="10" height="25" fill="rgba(255,255,255,0.03)" rx="2"/><rect x="38" y="18" width="8" height="15" fill="rgba(255,255,255,0.04)" rx="1"/><circle cx="45" cy="8" r="2" fill="rgba(255,255,255,0.06)"/><circle cx="15" cy="40" r="1.5" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23books)"/></svg>');
      animation: float 20s ease-in-out infinite;
      pointer-events: none;
      z-index: 0;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-10px) rotate(0.5deg); }
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 1rem;
      position: relative;
      z-index: 1;
    }
    
    /* Header Section */
    .header {
      text-align: center;
      margin-bottom: 3rem;
      padding: 1.5rem 0;
      position: relative;
    }
    
    .header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--accent));
      border-radius: 2px;
    }
    
    .header h1 {
      color: white;
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 10px;
      text-shadow: 0 4px 20px rgba(0,0,0,0.3);
      animation: fadeInDown 1s ease-out;
    }
    
    .header .subtitle {
      color: rgba(255,255,255,0.9);
      font-size: 1.2rem;
      font-weight: 300;
      margin-bottom: 20px;
      animation: fadeInUp 1s ease-out 0.2s both;
    }
    
    .header-icon {
      font-size: 4rem;
      margin: 20px 0;
      animation: bounce 2s infinite;
      display: block;
    }
    
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-15px); }
      60% { transform: translateY(-8px); }
    }
    
    /* Navigation Bar */
    .nav-bar { 
      background: rgba(255, 255, 255, 0.1); 
      backdrop-filter: blur(15px); 
      padding: 12px 20px; 
      border-radius: 12px; 
      margin: 20px 0 30px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1); 
      display: flex; 
      justify-content: space-between; 
      align-items: center;
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: all 0.3s ease;
    }
    
    .nav-info { 
      color: var(--primary-light); 
      font-weight: 600; 
      font-size: 1.1rem; 
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .nav-actions { 
      display: flex; 
      gap: 10px; 
    }
    
    .nav-btn { 
      padding: 8px 18px; 
      background: rgba(255, 255, 255, 0.1); 
      color: var(--text); 
      text-decoration: none; 
      border-radius: 6px; 
      transition: all 0.3s ease; 
      font-size: 1rem;
      border: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      font-weight: 500;
      min-width: 100px;
    }   
    
    .nav-btn:hover { 
      background: rgba(179, 136, 255, 0.2); 
      transform: translateY(-2px); 
      box-shadow: 0 4px 12px rgba(179, 136, 255, 0.15);
      border-color: rgba(255, 255, 255, 0.2);
    }
    
    .welcome-msg {
      background: var(--card-bg);
      border-radius: 1.2rem;
      padding: 2.5rem;
      margin: 2.5rem 0;
      border: 1px solid rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }
    
    .welcome-msg h2 {
      color: white;
      font-size: 2rem;
      margin-bottom: 1rem;
      text-align: center;
    }
    
    .welcome-msg p {
      color: white;
      font-size: 1.1rem;
      margin: 0;
      opacity: 0.9;
      text-align: center;
    }
    
    @keyframes slideInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    /* Materi Grid */
    .materi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin: 3rem 0;
    }
    
    .materi-card { 
      background: var(--card-bg);
      padding: 30px; 
      border-radius: 20px; 
      border: 1px solid rgba(255, 255, 255, 0.2); 
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); 
      text-align: center; 
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
      position: relative; 
      overflow: hidden; 
      cursor: pointer;
    }
    
    .materi-card:hover { 
      transform: translateY(-8px) scale(1.02); 
      background: var(--card-hover); 
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2); 
      border-color: rgba(255, 255, 255, 0.2);
    }
    
    .materi-card a { 
      text-decoration: none; 
      font-weight: 600; 
      font-size: 1.3rem; 
      color: #ffffff; 
      display: block; 
      padding: 20px; 
      border-radius: 15px; 
      transition: all 0.3s ease; 
      position: relative; 
      z-index: 2; 
    }
    
    .materi-card a:hover { 
      color: var(--accent); 
      background: rgba(79, 172, 254, 0.05); 
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }
    
    .materi-card::before {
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

    .materi-card:hover::before {
      opacity: 1;
    }
    
    /* Materi Detail */
    .materi-detail {
      background: var(--card-bg);
      border-radius: 1.2rem;
      padding: 2.5rem;
      margin: 2.5rem 0;
      border: 1px solid rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      color: #ffffff;
    }
    
    .materi-detail h2 {
      color: #ffffff;
      font-size: 2rem;
      margin-bottom: 1.5rem;
      text-align: center;
      position: relative;
      padding-bottom: 1rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    .materi-detail h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, #4facfe, #00f2fe);
      border-radius: 2px;
    }
    
    .materi-detail > p {
      font-size: 1.2rem;
      line-height: 1.8;
      color: #ffffff;
      margin-bottom: 35px;
      padding: 25px;
      background: linear-gradient(135deg, rgba(79, 172, 254, 0.05), rgba(0, 242, 254, 0.05));
      border-radius: 15px;
      border-left: 4px solid #4facfe;
      position: relative;
    }
    
    .materi-detail > p::before {
      content: '💡';
      position: absolute;
      left: -2px;
      top: -2px;
      font-size: 1.5rem;
    }
    
    .materi-detail h3 {
      color: #ffffff;
      font-size: 1.5rem;
      margin: 2rem 0 1rem;
      position: relative;
      padding-left: 1.5rem;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }
    
    .materi-detail h3::before {
      content: '📝';
      font-size: 1.3rem;
    }
    
    .materi-detail ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .materi-detail ul li {
      margin: 18px 0;
      padding: 20px 25px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      transition: all 0.3s ease;
      list-style: none;
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #ffffff;
    }
    
    .materi-detail ul li::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(to bottom, #4facfe, #00f2fe);
    }
    
    .materi-detail ul li:hover {
      transform: translateX(8px);
      box-shadow: 0 12px 30px rgba(79, 172, 254, 0.15);
      background: linear-gradient(135deg, rgba(79, 172, 254, 0.05), rgba(255, 255, 255, 0.9));
    }
    
    .materi-detail ul li b {
      color: #00f2fe;
      font-weight: 600;
      font-size: 1.05rem;
    }
    
    /* Actions */
    .actions {
      margin-top: 40px;
      text-align: center;
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
    }
    
    .btn {
      background: linear-gradient(135deg, #4facfe, #00f2fe);
      color: white;
      padding: 15px 30px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
      min-width: 180px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    
    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s;
    }
    
    .btn:hover::before {
      left: 100%;
    }
    
    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(79, 172, 254, 0.4);
      border-color: rgba(255, 255, 255, 0.3);
    }
    
    .btn:active {
      transform: translateY(-1px);
    }
    
    .btn.secondary {
      background: linear-gradient(135deg, #667eea, #764ba2);
    }
    
    .btn.secondary:hover {
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }
    
    .btn.danger {
      background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
    }
    
    .btn.danger:hover {
      box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
    }
    
    /* Error Message */
    .error-msg {
      background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
      color: white;
      padding: 25px;
      border-radius: 15px;
      text-align: center;
      margin: 30px 0;
      box-shadow: 0 15px 35px rgba(255, 107, 107, 0.3);
      animation: shake 0.5s ease-in-out;
    }
    
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }
    
    .error-msg h3 {
      font-size: 1.5rem;
      margin-bottom: 10px;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      body { padding: 15px; }
      
      .header h1 { font-size: 2.2rem; }
      .header .subtitle { font-size: 1rem; }
      .header-icon { font-size: 3rem; }
      
      .nav-bar {
        flex-direction: column;
        gap: 15px;
        text-align: center;
      }
      
      .materi-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      
      .materi-card {
        padding: 25px;
      }
      
      .materi-detail {
        padding: 25px;
      }
      
      .materi-detail h2 {
        font-size: 1.8rem;
      }
      
      .actions {
        flex-direction: column;
        align-items: center;
      }
      
      .btn {
        width: 100%;
        max-width: 300px;
      }
    }
    
    @media (max-width: 480px) {
      .header h1 { font-size: 1.8rem; }
      .materi-card { margin: 0 10px; }
      .materi-detail { margin: 0 10px; padding: 20px; }
    }
    
    /* Loading State */
    .loading {
      text-align: center;
      padding: 50px;
      color: white;
      font-size: 1.2rem;
    }
    
    .loading::after {
      content: '';
      display: inline-block;
      width: 30px;
      height: 30px;
      border: 3px solid rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      border-top-color: white;
      animation: spin 1s linear infinite;
      margin-left: 15px;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header -->
    <div class="header">
      <h1>Materi Pembelajaran</h1>
      <p class="subtitle">Bahasa Indonesia - Kelas 11 SMK</p>
      <span class="header-icon">📚</span>
    </div>

    <!-- Navigation Bar -->
    <div class="nav-bar">
      <div class="nav-info">
        👨‍🎓 Selamat datang, <?= htmlspecialchars($_SESSION["username"]) ?>!
      </div>
      <div class="nav-actions">
        <a href="index.php" class="nav-btn">🏠 Beranda</a>
        <a href="logout.php" class="nav-btn">🚪 Logout</a>
      </div>
    </div>

    <?php if (!$id): ?>
      <!-- Welcome Message -->
      <div class="welcome-msg">
        <h2>🎓 Pilih Materi Pembelajaran</h2>
        <p>Pelajari materi dengan baik sebelum mengerjakan kuis untuk hasil yang maksimal</p>
      </div>

      <!-- Materi Grid -->
      <div class="materi-grid">
        <?php 
        $delay = 0;
        foreach ($materi as $key => $m): 
        ?>
          <div class="materi-card" style="animation-delay: <?= $delay ?>s">
            <a href="materi11.php?id=<?= $key ?>"><?= htmlspecialchars($m["judul"]) ?></a>
          </div>
        <?php 
        $delay += 0.1;
        endforeach; 
        ?>
      </div>
      
      <div class="actions">
        <a href="quiz11.php" class="btn">🚀 Langsung ke Kuis</a>
        <a href="logout.php" class="btn danger">🚪 Logout</a>
      </div>

    <?php else: ?>
      <?php if (!isset($materi[$id])): ?>
        <div class="error-msg">
          <h3>❌ Materi tidak ditemukan</h3>
          <p>Materi yang Anda cari tidak tersedia. Silakan pilih materi yang lain.</p>
        </div>
        <div class="actions">
          <a href="materi11.php" class="btn">📚 Kembali ke Daftar Materi</a>
        </div>
      <?php else: 
        $data = $materi[$id]; ?>
        <div class="materi-detail">
          <h2><?= htmlspecialchars($data["judul"]) ?></h2>
          <p><?= htmlspecialchars($data["penjelasan"]) ?></p>

          <h3>Struktur Teks</h3>
          <ul>
            <?php foreach ($data["struktur"] as $s): ?>
              <li><b><?= htmlspecialchars($s["judul"]) ?>:</b> <?= htmlspecialchars($s["isi"]) ?></li>
            <?php endforeach; ?>
          </ul>

          <h3>Kaidah Kebahasaan</h3>
          <ul>
            <?php foreach ($data["kaidah"] as $k): ?>
              <li><b><?= htmlspecialchars($k["judul"]) ?>:</b> <?= htmlspecialchars($k["isi"]) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="actions">
          <a href="quiz11.php?materi=<?= $id ?>" class="btn">🎯 Mulai Kuis <?= htmlspecialchars($data["judul"]) ?></a>
          <a href="quiz11.php" class="btn secondary">📝 Kuis Semua Materi</a>
          <a href="materi11.php" class="btn secondary">📚 Kembali ke Daftar Materi</a>
        </div>
      <?php endif; ?>
    <?php endif; ?>

    <!-- Footer Section -->
    <div style="text-align: center; margin-top: 50px; padding: 20px;">
      <p style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
        © 2024 Sistem Pembelajaran Bahasa Indonesia | SMK Kelas 11
      </p>
    </div>
  </div>

  <script>
    // Add smooth scrolling to anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
          behavior: 'smooth'
        });
      });
    });

    // Add loading state for navigation
    document.querySelectorAll('.btn, .nav-btn, .materi-card a').forEach(link => {
      link.addEventListener('click', function(e) {
        // Don't show loading for logout links
        if (this.href.includes('logout.php')) {
          return;
        }
        
        // Show loading state
        const originalText = this.innerHTML;
        this.innerHTML = '⏳ Memuat...';
        this.style.pointerEvents = 'none';
        
        // Restore after a short delay if navigation fails
        setTimeout(() => {
          if (this.innerHTML === '⏳ Memuat...') {
            this.innerHTML = originalText;
            this.style.pointerEvents = 'auto';
          }
        }, 3000);
      });
    });

    // Add entrance animation for cards
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0) scale(1)';
        }
      });
    }, observerOptions);

    // Observe all cards
    document.querySelectorAll('.materi-card, .materi-detail, .welcome-msg').forEach(el => {
      observer.observe(el);
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.btn').forEach(button => {
      button.addEventListener('click', function(e) {
        const ripple = document.createElement('div');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
          position: absolute;
          width: ${size}px;
          height: ${size}px;
          left: ${x}px;
          top: ${y}px;
          background: rgba(255,255,255,0.3);
          border-radius: 50%;
          transform: scale(0);
          animation: ripple 0.6s linear;
          pointer-events: none;
        `;

        const style = document.createElement('style');
        style.textContent = `
          @keyframes ripple {
            to { transform: scale(2); opacity: 0; }
          }
        `;
        document.head.appendChild(style);
        
        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
          if (document.head.contains(style)) {
            document.head.removeChild(style);
          }
        }, 600);
      });
    });

    // Auto-hide navigation on scroll down, show on scroll up
    let lastScrollTop = 0;
    const navbar = document.querySelector('.nav-bar');
    
    window.addEventListener('scroll', () => {
      const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
      
      if (scrollTop > lastScrollTop && scrollTop > 100) {
        navbar.style.transform = 'translateY(-100%)';
        navbar.style.opacity = '0';
      } else {
        navbar.style.transform = 'translateY(0)';
        navbar.style.opacity = '1';
      }
      lastScrollTop = scrollTop;
    });

    // Add keyboard navigation
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        <?php if ($id): ?>
          window.location.href = 'materi11.php';
        <?php else: ?>
          window.location.href = 'index.php';
        <?php endif; ?>
      }
    });

    console.log('🎓 Sistem Pembelajaran Bahasa Indonesia Kelas 11 - Ready!');
  </script>
</body>
</html>