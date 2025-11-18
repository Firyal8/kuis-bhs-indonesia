<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
  header("Location: index.php");
  exit;
}

// Pastikan halaman kuis tidak di-cache agar form tidak terisi otomatis saat ulangi
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
  header("Cache-Control: post-check=0, pre-check=0", false);
  header("Pragma: no-cache");
  header("Expires: 0");
}

// Ambil soal dari DB tabel 'soal' untuk kelas 11
require_once 'config.php';
$qres = mysqli_query($db, "SELECT id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, jawaban_benar FROM soal WHERE kategori='11' ORDER BY RAND()");
$questions = [];
if ($qres) {
  while ($row = mysqli_fetch_assoc($qres)) {
    $questions[] = [
      'id' => (int)$row['id'],
      'question' => $row['pertanyaan'],
      'options' => [
        'A' => $row['pilihan_a'],
        'B' => $row['pilihan_b'],
        'C' => $row['pilihan_c'],
        'D' => $row['pilihan_d'],
      ],
      'answer' => strtoupper($row['jawaban_benar'])
    ];
  }
}

// Tidak menampilkan hasil di halaman ini; submit ke hasil.php agar konsisten dengan quiz10
?>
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
      <p class="subtitle">Tes pengetahuan Anda tentang materi yang telah dipelajari</p>
    </div>

      <div class="nav-bar">
        <div class="nav-info">👨‍🎓 <?= htmlspecialchars($_SESSION["username"]) ?></div>
        <a href="materi11.php" class="nav-btn">📚 Kembali ke Materi</a>
      </div>

      <div class="timer-container"><div id="timer" class="timer">Waktu tersisa: 10:00</div></div>
      <div class="progress-container">
        <div class="progress-header">
          <div class="progress-title">📊 Progress Pengerjaan</div>
          <div class="progress-stats"><span id="answered-count">0</span> / <?= count($questions) ?> soal</div>
        </div>
        <div class="progress-bar"><div id="progress-fill" class="progress-fill"></div></div>
      </div>

      <form id="quiz-form" method="post" action="hasil.php" autocomplete="off">
        <input type="hidden" name="source" value="soal">
        <input type="hidden" name="kelas" value="11">
        <?php foreach ($questions as $i => $q): ?>
          <div class="question-card" data-question="<?= $i + 1 ?>" style="animation-delay: <?= $i * 0.1 ?>s">
            <div class="question-text">
              <span class="question-number"><?= $i + 1 ?></span>
              <?= htmlspecialchars($q['question']) ?>
            </div>
            <div class="options-container">
              <?php foreach ($q['options'] as $key => $text): ?>
                <label class="option-label">
                  <input type="radio" name="q<?= $q['id'] ?>" value="<?= $key ?>" required autocomplete="off">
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
            <a href="materi11.php" class="btn">📚 Kembali ke Materi</a>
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
  </div>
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

    // Pastikan tidak ada pilihan yang tersisa dari cache browser saat halaman dimuat ulang
    window.addEventListener('pageshow', () => {
      document.querySelectorAll('input[type="radio"]').forEach(r => { r.checked = false; });
      updateProgress();
    });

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
</body>
</html>
