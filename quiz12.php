<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
  header("Location: login.php");
  exit;
}

// Soal Kelas 12 berdasarkan materi di materi12.php
$questions = [
  // Editorial / Opini
  [
    'id' => 1201,
    'topic' => 'editorial',
    'question' => 'Bagian yang menyatakan pendapat/posisi redaksi terhadap isu pada teks editorial adalah ...',
    'options' => [
      'A' => 'Argumentasi',
      'B' => 'Tesis',
      'C' => 'Penegasan Ulang',
      'D' => 'Prolog'
    ],
    'answer' => 'B'
  ],
  [
    'id' => 1202,
    'topic' => 'editorial',
    'question' => 'Contoh kata modalitas yang lazim dipakai dalam teks editorial adalah ...',
    'options' => [
      'A' => 'Namun, sedangkan, tetapi',
      'B' => 'Harus, sebaiknya, perlu',
      'C' => 'Kemudian, selanjutnya, terakhir',
      'D' => 'Karena, sebab, akibatnya'
    ],
    'answer' => 'B'
  ],
  // Ceramah
  [
    'id' => 1203,
    'topic' => 'ceramah',
    'question' => 'Bagian ceramah yang memuat salam, sapaan, pengantar topik, dan tujuan adalah ...',
    'options' => [
      'A' => 'Pembukaan',
      'B' => 'Isi',
      'C' => 'Penutup',
      'D' => 'Evaluasi'
    ],
    'answer' => 'A'
  ],
  [
    'id' => 1204,
    'topic' => 'ceramah',
    'question' => 'Kalimat berikut yang termasuk kalimat ajakan adalah ...',
    'options' => [
      'A' => 'Hadirin yang saya hormati,',
      'B' => 'Mari kita budayakan hidup bersih.',
      'C' => 'Selain itu, data juga menunjukkan ...',
      'D' => 'Sebagai penutup, dapat disimpulkan ...'
    ],
    'answer' => 'B'
  ],
  // Tanggapan Kritis
  [
    'id' => 1205,
    'topic' => 'tanggapan',
    'question' => 'Urutan struktur “Evaluasi – Deskripsi Teks – Penilaian” merupakan struktur dari ...',
    'options' => [
      'A' => 'Teks Tanggapan Kritis',
      'B' => 'Teks Ceramah',
      'C' => 'Teks Editorial',
      'D' => 'Teks Drama'
    ],
    'answer' => 'A'
  ],
  [
    'id' => 1206,
    'topic' => 'tanggapan',
    'question' => 'Konjungsi yang umum dipakai untuk perbandingan dalam tanggapan kritis adalah ...',
    'options' => [
      'A' => 'Namun, tetapi, sedangkan',
      'B' => 'Karena, sehingga, akibatnya',
      'C' => 'Lalu, kemudian, selanjutnya',
      'D' => 'Akan tetapi, walaupun, meskipun'
    ],
    'answer' => 'A'
  ],
  // Karya Ilmiah
  [
    'id' => 1207,
    'topic' => 'karyailmiah',
    'question' => 'Bagian karya ilmiah yang berisi latar belakang, rumusan masalah, dan tujuan adalah ...',
    'options' => [
      'A' => 'Pendahuluan',
      'B' => 'Metode',
      'C' => 'Pembahasan',
      'D' => 'Simpulan'
    ],
    'answer' => 'A'
  ],
  [
    'id' => 1208,
    'topic' => 'karyailmiah',
    'question' => 'Kaidah yang menunjukkan penggunaan kutipan dan daftar pustaka dalam karya ilmiah disebut ...',
    'options' => [
      'A' => 'Kohesi-koherensi',
      'B' => 'Rujukan/sitasi',
      'C' => 'Kalimat direktif',
      'D' => 'Metode deduktif'
    ],
    'answer' => 'B'
  ],
  // Drama
  [
    'id' => 1209,
    'topic' => 'drama',
    'question' => 'Bagian drama yang berisi pengantar suasana, tokoh, dan konflik awal adalah ...',
    'options' => [
      'A' => 'Prolog',
      'B' => 'Adegan/Dialog',
      'C' => 'Epilog',
      'D' => 'Orientasi'
    ],
    'answer' => 'A'
  ],
  [
    'id' => 1210,
    'topic' => 'drama',
    'question' => 'Teks dalam tanda kurung seperti (hening), (berjalan), (menoleh) pada naskah drama disebut ...',
    'options' => [
      'A' => 'Kalimat direktif',
      'B' => 'Petunjuk laku',
      'C' => 'Monolog',
      'D' => 'Narasi'
    ],
    'answer' => 'B'
  ],
  [
    'id' => 1211,
    'topic' => 'editorial',
    'question' => 'Tujuan utama teks editorial adalah ...',
    'options' => [
      'A' => 'Menghibur pembaca dengan cerita',
      'B' => 'Mendeskripsikan suatu objek secara rinci',
      'C' => 'Mempengaruhi pendapat pembaca (persuasif)',
      'D' => 'Menjelaskan langkah-langkah suatu proses'
    ],
    'answer' => 'C'
  ],
  [
    'id' => 1212,
    'topic' => 'ceramah',
    'question' => 'Metode penyampaian ceramah dengan membaca naskah secara penuh disebut ...',
    'options' => [
      'A' => 'Impromptu',
      'B' => 'Manuskrip',
      'C' => 'Ekstemporan',
      'D' => 'Memoriter'
    ],
    'answer' => 'B'
  ],
  [
    'id' => 1213,
    'topic' => 'tanggapan',
    'question' => 'Tujuan teks tanggapan kritis adalah ...',
    'options' => [
      'A' => 'Menilai dan memberikan masukan terhadap suatu pernyataan/teks',
      'B' => 'Menghibur pembaca',
      'C' => 'Menceritakan pengalaman pribadi',
      'D' => 'Menjelaskan prosedur suatu kegiatan'
    ],
    'answer' => 'A'
  ],
  [
    'id' => 1214,
    'topic' => 'karyailmiah',
    'question' => 'Bagian karya ilmiah yang menjelaskan cara pengumpulan data dan analisisnya adalah ...',
    'options' => [
      'A' => 'Pendahuluan',
      'B' => 'Metode Penelitian',
      'C' => 'Hasil dan Pembahasan',
      'D' => 'Daftar Pustaka'
    ],
    'answer' => 'B'
  ],
  [
    'id' => 1215,
    'topic' => 'drama',
    'question' => 'Percakapan seorang tokoh yang diucapkan seorang diri di atas panggung disebut ...',
    'options' => [
      'A' => 'Dialog',
      'B' => 'Monolog',
      'C' => 'Aside',
      'D' => 'Prolog'
    ],
    'answer' => 'B'
  ],
];

// Penilaian lokal saat POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $score = 0; $answered = 0; $total = count($questions); $details = [];
  foreach ($questions as $q) {
    $name = 'q' . $q['id'];
    $user = isset($_POST[$name]) ? strtoupper(trim($_POST[$name])) : '';
    if ($user !== '') { $answered++; }
    $ok = ($user === $q['answer']);
    if ($ok) { $score++; }
    $details[] = [
      'id' => $q['id'],
      'question' => $q['question'],
      'user' => $user,
      'correct' => $q['answer'],
      'ok' => $ok,
    ];
  }
  $percentage = $total ? round($score / $total * 100, 1) : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kuis - Bahasa Indonesia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/quiz.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>🎯 Kuis Bahasa Indonesia</h1>
      <p class="subtitle">Tes pengetahuan Anda tentang materi Kelas 12</p>
    </div>

    <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
      <div class="nav-bar">
        <div class="nav-info">👨‍🎓 <?= htmlspecialchars($_SESSION["username"]) ?></div>
        <a href="materi12.php" class="nav-btn">📚 Kembali ke Materi</a>
      </div>

      <div class="timer-container"><div id="timer" class="timer">Waktu tersisa: 10:00</div></div>
      <div class="progress-container">
        <div class="progress-header">
          <div class="progress-title">📊 Progress Pengerjaan</div>
          <div class="progress-stats"><span id="answered-count">0</span> / <?= count($questions) ?> soal</div>
        </div>
        <div class="progress-bar"><div id="progress-fill" class="progress-fill"></div></div>
      </div>

      <form id="quiz-form" method="post" action="quiz12.php">
        <?php foreach ($questions as $i => $q): ?>
          <div class="question-card" data-question="<?= $i + 1 ?>" style="animation-delay: <?= $i * 0.1 ?>s">
            <div class="question-text">
              <span class="question-number"><?= $i + 1 ?></span>
              <?= htmlspecialchars($q['question']) ?>
            </div>
            <div class="options-container">
              <?php foreach ($q['options'] as $key => $text): ?>
                <label class="option-label">
                  <input type="radio" name="q<?= $q['id'] ?>" value="<?= $key ?>" required>
                  <span class="option-prefix"><?= $key ?></span>
                  <span class="option-text"><?= htmlspecialchars($text) ?></span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <div class="form-actions">
          <div class="btn-container">
            <button type="button" id="submit-btn" class="btn submit-btn">✅ Selesai & Submit</button>
            <a href="materi12.php" class="btn">📚 Kembali ke Materi</a>
            <a href="logout.php" class="btn danger">🚪 Logout</a>
          </div>
          <div style="margin-top: 20px; color: #666; font-size: 0.9rem;">💡 <strong>Tips:</strong> Pastikan semua soal telah dijawab sebelum submit</div>
        </div>
      </form>

      <div id="modal-overlay" class="modal-overlay">
        <div id="confirmation-modal" class="modal">
          <h3>⚠️ Konfirmasi Submit</h3>
          <p id="modal-message">Apakah Anda yakin ingin menyelesaikan kuis ini?</p>
          <div class="btn-container" style="margin-top:10px">
            <button id="confirm-submit" class="btn submit-btn">Ya, Submit</button>
            <button id="cancel-submit" class="btn">Batal</button>
          </div>
        </div>
      </div>

    <?php else: ?>
      <div class="score-card">
        <div class="percentage"><?= $percentage ?>%</div>
        <div class="score-text">Skor: <?= $score ?> dari <?= $total ?></div>
        <div class="mini-progress"><div class="mini-fill" style="width: <?= $percentage ?>%"></div></div>
        <div style="color:#666; font-size: .95rem;">📊 Terjawab: <strong><?= $answered ?></strong> dari <strong><?= $total ?></strong> soal</div>
        <div class="result-actions">
          <a class="btn" href="materi12.php">📚 Kembali ke Materi</a>
          <a class="btn" href="quiz12.php">🔄 Ulangi Kuis</a>
          <a class="btn" href="logout.php">🚪 Logout</a>
        </div>
      </div>

      <div class="detail-title">📋 Rangkuman Jawaban</div>
      <?php foreach ($details as $index => $d): ?>
        <div class="answer-line">
          <div style="font-weight:600; color:#2c3e50; margin-bottom:6px;"><?= htmlspecialchars($d['question']) ?></div>
          <div>
            <strong>Jawaban kamu:</strong>
            <?php if ($d['user'] === ''): ?>
              <span class="unanswered">Tidak dijawab</span>
            <?php else: ?>
              <span class="<?= $d['ok'] ? 'correct' : 'wrong' ?>"><?= htmlspecialchars($d['user']) ?></span>
            <?php endif; ?>
            <br>
            <strong>Jawaban yang benar:</strong> <span class="answer-key"><?= htmlspecialchars($d['correct']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
  <?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
  <script>
    // Timer
    let time = 600; // 10 minutes
    const timerEl = document.getElementById('timer');
    let timerInterval;
    function updateTimer() {
      let m = Math.floor(time / 60); let s = time % 60; s = s < 10 ? '0' + s : s;
      timerEl.textContent = `Waktu tersisa: ${m}:${s}`;
      if (time <= 60) { timerEl.className = 'timer critical'; }
      else if (time <= 180) { timerEl.className = 'timer warning'; }
      time--; if (time < 0) { clearInterval(timerInterval); document.getElementById('quiz-form').submit(); }
    }
    timerInterval = setInterval(updateTimer, 1000); updateTimer();

    // Progress
    const totalQuestions = <?= count($questions) ?>;
    const answeredCountEl = document.getElementById('answered-count');
    const progressFillEl = document.getElementById('progress-fill');
    function updateProgress() {
      const answered = document.querySelectorAll('input[type="radio"]:checked').length;
      answeredCountEl.textContent = answered; progressFillEl.style.width = (answered/totalQuestions*100) + '%';
      document.querySelectorAll('.question-card').forEach(card => {
        const checked = card.querySelector('input[type="radio"]:checked');
        if (checked) card.classList.add('answered'); else card.classList.remove('answered');
      });
    }
    document.querySelectorAll('input[type="radio"]').forEach(r => r.addEventListener('change', updateProgress));

    // Modal submit
    const submitBtn = document.getElementById('submit-btn');
    const modalOverlay = document.getElementById('modal-overlay');
    const modal = document.getElementById('confirmation-modal');
    const confirmBtn = document.getElementById('confirm-submit');
    const cancelBtn = document.getElementById('cancel-submit');
    const form = document.getElementById('quiz-form');
    const modalMessage = document.getElementById('modal-message');
    submitBtn?.addEventListener('click', (e) => {
      e.preventDefault();
      const answered = document.querySelectorAll('input[type="radio"]:checked').length;
      const unanswered = totalQuestions - answered;
      modalMessage.innerHTML = unanswered > 0
        ? `<strong>⚠️ Peringatan!</strong><br>Anda masih memiliki <strong>${unanswered} soal</strong> yang belum dijawab. Lanjutkan?`
        : `<strong>🎉 Semua soal telah dijawab!</strong><br>Apakah Anda yakin ingin menyelesaikan kuis ini?`;
      modalOverlay.style.display = 'flex'; setTimeout(()=>modal.classList.add('show'), 10);
    });
    function closeModal(){ modal.classList.remove('show'); setTimeout(()=>modalOverlay.style.display='none', 300); }
    cancelBtn.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', (e)=>{ if(e.target===modalOverlay) closeModal(); });
    confirmBtn.addEventListener('click', ()=>{ closeModal(); form.submit(); });
  </script>
  <?php endif; ?>
</body>
</html>
