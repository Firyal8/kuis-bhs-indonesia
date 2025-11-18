<?php
session_start();
require "config.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
    header("Location: index.php");
    exit;
}

// jika tidak lewat POST, redirect ke quiz
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: quiz10.php");
    exit;
}

// Tentukan sumber soal: 'question' (legacy) atau 'soal' (baru)
$source = $_POST['source'] ?? 'question';
$kelas = isset($_POST['kelas']) ? preg_replace('/[^0-9]/', '', $_POST['kelas']) : '';

if ($source === 'soal') {
    // Ambil dari tabel soal; jika ada kelas, filter kategori=kelas
    if ($kelas !== '') {
        $stmt = mysqli_prepare($db, "SELECT id, pertanyaan AS question, UPPER(jawaban_benar) AS answer FROM soal WHERE kategori=?");
        mysqli_stmt_bind_param($stmt, 's', $kelas);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
    } else {
        $res = mysqli_query($db, "SELECT id, pertanyaan AS question, UPPER(jawaban_benar) AS answer FROM soal");
    }
} else {
    // Legacy: ambil semua soal dari tabel question
    $res = mysqli_query($db, "SELECT id, question, answer FROM question");
}

if (!$res) {
    die("Query error: " . mysqli_error($db));
}

$questions = mysqli_fetch_all($res, MYSQLI_ASSOC);

if (!$questions) {
    echo "<p>Tidak ada soal di database.</p>";
    exit;
}

$score = 0;
$total = count($questions);
$answered = 0;
$details = [];

foreach ($questions as $q) {
    $qid = $q['id'];
    $correct = strtoupper(trim($q['answer']));
    $inputName = "q{$qid}";
    $userAns = isset($_POST[$inputName]) ? strtoupper(trim($_POST[$inputName])) : null;

    if ($userAns !== null && $userAns !== '') {
        $answered++;
    }

    $isCorrect = ($userAns === $correct);
    if ($isCorrect) $score++;

    $details[] = [
        'id' => $qid,
        'question' => $q['question'],
        'user' => $userAns,
        'correct' => $correct,
        'ok' => $isCorrect
    ];
}

// Hitung persentase
$percentage = $total > 0 ? round(($score / $total) * 100, 1) : 0;

// Tentukan grade berdasarkan persentase
$grade = '';
$gradeColor = '';
if ($percentage >= 90) {
    $grade = 'A';
    $gradeColor = '#28a745';
} elseif ($percentage >= 80) {
    $grade = 'B';
    $gradeColor = '#17a2b8';
} elseif ($percentage >= 70) {
    $grade = 'C';
    $gradeColor = '#ffc107';
} elseif ($percentage >= 60) {
    $grade = 'D';
    $gradeColor = '#fd7e14';
} else {
    $grade = 'E';
    $gradeColor = '#dc3545';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis - Kuis Bahasa Indonesia</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            animation: float 20s ease-in-out infinite;
            pointer-events: none;
            z-index: -1;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #667eea);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
            border-radius: 25px 25px 0 0;
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 40px;
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }
        
        h1::after {
            content: '🎯';
            position: absolute;
            right: -60px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 2rem;
            animation: bounce 2s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(-50%) scale(1); }
            50% { transform: translateY(-70%) scale(1.1); }
        }
        
        .score-container {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 30px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
            border-radius: 20px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .score-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            animation: shine 2s ease-in-out 0.5s;
        }
        
        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        .score-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            position: relative;
            animation: scaleIn 0.8s ease-out 0.3s both;
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0) rotate(-180deg);
                opacity: 0;
            }
            to {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }
        
        .grade {
            font-size: 3rem;
            font-weight: 800;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .score-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .percentage {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        
        .small {
            font-size: 1rem;
            color: #666;
            margin-top: 10px;
            padding: 15px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 40px;
        }
        
        .btn {
            padding: 15px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            display: inline-block;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        
        .btn:nth-child(1) {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .btn:nth-child(1):hover {
            box-shadow: 0 15px 35px rgba(40, 167, 69, 0.4);
        }
        
        .btn:nth-child(2) {
            background: linear-gradient(135deg, #17a2b8, #138496);
        }
        
        .btn:nth-child(2):hover {
            box-shadow: 0 15px 35px rgba(23, 162, 184, 0.4);
        }
        
        .detail {
            margin-top: 30px;
        }
        
        .detail h3 {
            color: #667eea;
            font-size: 1.8rem;
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        .detail h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 2px;
        }
        
        .q {
            margin-bottom: 20px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            border: 2px solid rgba(102, 126, 234, 0.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            animation: slideInLeft 0.6s ease-out;
            animation-fill-mode: both;
        }
        
        .q:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.1);
            border-color: rgba(102, 126, 234, 0.3);
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .q strong {
            font-size: 1.1rem;
            color: #333;
            line-height: 1.6;
            display: block;
            margin-bottom: 15px;
        }
        
        .answer-section {
            padding: 15px;
            background: rgba(248, 249, 250, 0.8);
            border-radius: 10px;
            border-left: 4px solid #667eea;
            font-size: 0.95rem;
        }
        
        .correct {
            color: #28a745;
            font-weight: 700;
            padding: 4px 8px;
            background: rgba(40, 167, 69, 0.1);
            border-radius: 6px;
            display: inline-block;
            margin: 2px;
        }
        
        .wrong {
            color: #dc3545;
            font-weight: 700;
            padding: 4px 8px;
            background: rgba(220, 53, 69, 0.1);
            border-radius: 6px;
            display: inline-block;
            margin: 2px;
        }
        
        .unanswered {
            color: #6c757d;
            font-weight: 600;
            font-style: italic;
            padding: 4px 8px;
            background: rgba(108, 117, 125, 0.1);
            border-radius: 6px;
            display: inline-block;
            margin: 2px;
        }
        
        .answer-key {
            font-weight: 700;
            color: #667eea;
            padding: 4px 8px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 6px;
            display: inline-block;
            margin: 2px;
        }
        
        /* Progress bar */
        .progress-container {
            width: 100%;
            height: 8px;
            background: rgba(102, 126, 234, 0.2);
            border-radius: 4px;
            overflow: hidden;
            margin: 20px 0;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            border-radius: 4px;
            animation: progressAnimation 2s ease-out;
            transition: width 0.3s ease;
        }
        
        @keyframes progressAnimation {
            from { width: 0%; }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 25px;
                margin: 10px;
            }
            
            h1 {
                font-size: 2rem;
            }
            
            h1::after {
                right: -40px;
                font-size: 1.5rem;
            }
            
            .score-circle {
                width: 100px;
                height: 100px;
                font-size: 2rem;
            }
            
            .percentage {
                font-size: 1.5rem;
            }
            
            .actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn {
                text-align: center;
            }
            
            .q {
                padding: 20px 15px;
            }
        }
        
        /* Celebration animation for high scores */
        .celebration {
            position: relative;
            overflow: hidden;
        }
        
        .celebration::before {
            content: '🎉';
            position: absolute;
            top: -20px;
            left: 20%;
            font-size: 2rem;
            animation: fall 3s ease-in-out infinite;
            animation-delay: 0.5s;
        }
        
        .celebration::after {
            content: '🌟';
            position: absolute;
            top: -20px;
            right: 20%;
            font-size: 1.5rem;
            animation: fall 3s ease-in-out infinite;
            animation-delay: 1s;
        }
        
        @keyframes fall {
            0% {
                transform: translateY(-50px) rotate(0deg);
                opacity: 0;
            }
            50% {
                opacity: 1;
            }
            100% {
                transform: translateY(200px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
<div class="container <?= $percentage >= 80 ? 'celebration' : '' ?>">
    <h1>Hasil Kuis</h1>

    <div class="score-container">
        <div class="score-circle" style="background: linear-gradient(135deg, <?= $gradeColor ?>, <?= $gradeColor ?>aa);">
            <div class="grade"><?= $grade ?></div>
        </div>
        
        <div class="percentage"><?= $percentage ?>%</div>
        <div class="score-text">Skor: <?= $score ?> dari <?= $total ?></div>
        
        <div class="progress-container">
            <div class="progress-bar" style="width: <?= $percentage ?>%;"></div>
        </div>
        
        <div class="small">
            📊 Terjawab: <strong><?= $answered ?></strong> dari <strong><?= $total ?></strong> soal
            <br>
            <?php if ($percentage >= 90): ?>
                🌟 Luar biasa! Kamu sangat menguasai materi!
            <?php elseif ($percentage >= 80): ?>
                👍 Bagus sekali! Terus pertahankan!
            <?php elseif ($percentage >= 70): ?>
                👌 Cukup baik, masih bisa ditingkatkan!
            <?php elseif ($percentage >= 60): ?>
                💪 Perlu belajar lebih giat lagi!
            <?php else: ?>
                📚 Yuk belajar lagi supaya lebih baik!
            <?php endif; ?>
        </div>
    </div>

    <?php
      // Tentukan rute materi/quiz sesuai kelas
      $k = ($kelas !== '' ? $kelas : '10');
      $materi = "materi{$k}.php";
      $quiz = "quiz{$k}.php";
    ?>
    <div class="actions">
        <a class="btn" href="<?php echo $materi; ?>">📚 Kembali ke Materi</a>
        <a class="btn" href="<?php echo $quiz; ?>">🔄 Ulangi Kuis</a>
        <a class="btn" href="logout.php">🚪 Logout</a>
    </div>

    <div class="detail">
        <h3>📋 Rangkuman Jawaban</h3>
        <?php foreach ($details as $index => $d): ?>
            <div class="q" style="animation-delay: <?= $index * 0.1 ?>s;">
                <strong><?= htmlspecialchars($d['question']) ?></strong>
                <div class="answer-section">
                    <strong>Jawaban kamu:</strong>
                    <?php if ($d['user'] === null || $d['user'] === ''): ?>
                        <span class="unanswered">Tidak dijawab</span>
                    <?php else: ?>
                        <span class="<?= $d['ok'] ? 'correct' : 'wrong' ?>">
                            <?= $d['ok'] ? '✓ ' : '✗ ' ?><?= htmlspecialchars($d['user']) ?>
                        </span>
                    <?php endif; ?>
                    <br>
                    <strong>Jawaban yang benar:</strong> <span class="answer-key">✓ <?= htmlspecialchars($d['correct']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Animate score circle on load
document.addEventListener('DOMContentLoaded', function() {
    const scoreCircle = document.querySelector('.score-circle');
    const percentage = <?= $percentage ?>;
    
    setTimeout(() => {
        scoreCircle.style.transform = 'scale(1.1)';
        setTimeout(() => {
            scoreCircle.style.transform = 'scale(1)';
        }, 200);
    }, 800);
    
    // Add celebration effect for high scores
    if (percentage >= 80) {
        createCelebration();
    }
});

function createCelebration() {
    const container = document.querySelector('.container');
    const emojis = ['🎉', '🌟', '✨', '🎊', '🏆'];
    
    for (let i = 0; i < 10; i++) {
        setTimeout(() => {
            const emoji = document.createElement('div');
            emoji.textContent = emojis[Math.floor(Math.random() * emojis.length)];
            emoji.style.position = 'absolute';
            emoji.style.top = '-20px';
            emoji.style.left = Math.random() * 100 + '%';
            emoji.style.fontSize = '1.5rem';
            emoji.style.pointerEvents = 'none';
            emoji.style.zIndex = '1000';
            emoji.style.animation = 'fall 3s ease-in-out forwards';
            
            container.appendChild(emoji);
            
            setTimeout(() => {
                emoji.remove();
            }, 3000);
        }, i * 300);
    }
}

// Button click effects
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        let ripple = document.createElement('span');
        ripple.classList.add('ripple');
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    const kls = <?php echo json_encode($k); ?>;
    if (e.key === 'r' || e.key === 'R') {
        window.location.href = `quiz${kls}.php`;
    }
    if (e.key === 'm' || e.key === 'M') {
        window.location.href = `materi${kls}.php`;
    }
    if (e.key === 'Escape') {
        window.location.href = 'materi10.php';
    }
});

// Add ripple effect styles
const style = document.createElement('style');
style.textContent = `
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-effect 0.6s linear;
        pointer-events: none;
        width: 20px;
        height: 20px;
        left: 50%;
        top: 50%;
        margin-left: -10px;
        margin-top: -10px;
    }
    
    @keyframes ripple-effect {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>
</body>
</html>