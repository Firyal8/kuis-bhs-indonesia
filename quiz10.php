<?php
session_start();
require "config.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
  header("Location: index.php");
  exit;
}

$sql = "SELECT * FROM question ORDER BY RAND()";
$result = mysqli_query($db, $sql);
$questions = mysqli_fetch_all($result, MYSQLI_ASSOC);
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
        <!-- Header -->
        <div class="header">
            <h1>🎯 Kuis Bahasa Indonesia</h1>
            <p class="subtitle">Tes pengetahuan Anda tentang materi yang telah dipelajari</p>
        </div>

        <!-- Navigation Bar -->
        <div class="nav-bar">
            <div class="nav-info">
                👨‍🎓 <?= htmlspecialchars($_SESSION["username"]) ?>
            </div>
            <a href="materi10.php" class="nav-btn">📚 Kembali ke Materi</a>
        </div>

        <?php if ($questions): ?>
            <!-- Timer -->
            <div class="timer-container">
                <div id="timer" class="timer">Waktu tersisa: 10:00</div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-container">
                <div class="progress-header">
                    <div class="progress-title">📊 Progress Pengerjaan</div>
                    <div class="progress-stats">
                        <span id="answered-count">0</span> / <?= count($questions) ?> soal
                    </div>
                </div>
                <div class="progress-bar">
                    <div id="progress-fill" class="progress-fill"></div>
                </div>
            </div>

            <form id="quiz-form" method="post" action="hasil.php">
                <?php foreach ($questions as $i => $q): ?>
                    <div class="question-card" data-question="<?= $i + 1 ?>" style="animation-delay: <?= $i * 0.1 ?>s">
                        <div class="question-text">
                            <span class="question-number"><?= $i + 1 ?></span>
                            <?= htmlspecialchars($q["question"]) ?>
                        </div>
                        
                        <div class="options-container">
                            <label class="option-label">
                                <input type="radio" name="q<?= $q["id"] ?>" value="A" required>
                                <span class="option-prefix">A</span>
                                <span class="option-text"><?= htmlspecialchars($q["option_a"]) ?></span>
                            </label>
                            
                            <label class="option-label">
                                <input type="radio" name="q<?= $q["id"] ?>" value="B">
                                <span class="option-prefix">B</span>
                                <span class="option-text"><?= htmlspecialchars($q["option_b"]) ?></span>
                            </label>
                            
                            <label class="option-label">
                                <input type="radio" name="q<?= $q["id"] ?>" value="C">
                                <span class="option-prefix">C</span>
                                <span class="option-text"><?= htmlspecialchars($q["option_c"]) ?></span>
                            </label>
                            
                            <label class="option-label">
                                <input type="radio" name="q<?= $q["id"] ?>" value="D">
                                <span class="option-prefix">D</span>
                                <span class="option-text"><?= htmlspecialchars($q["option_d"]) ?></span>
                            </label>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="form-actions">
                    <div class="btn-container">
                        <button type="button" id="submit-btn" class="btn submit-btn">
                            ✅ Selesai & Submit
                        </button>
                        <a href="materi10.php" class="btn">📚 Kembali ke Materi</a>
                        <a href="logout.php" class="btn danger">🚪 Logout</a>
                    </div>
                    
                    <div style="margin-top: 20px; color: #666; font-size: 0.9rem;">
                        💡 <strong>Tips:</strong> Pastikan semua soal telah dijawab sebelum submit
                    </div>
                </div>
            </form>

        <?php else: ?>
            <div class="info-card">
                <span class="info-icon">📝</span>
                <h2>Belum Ada Soal</h2>
                <p>Maaf, saat ini belum ada soal yang tersedia di database. Silakan hubungi administrator atau coba lagi nanti.</p>
                <div class="btn-container">
                    <a href="materi10.php" class="btn">📚 Kembali ke Materi</a>
                    <a href="logout.php" class="btn danger">🚪 Logout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Confirmation Modal -->
    <div id="modal-overlay" class="modal-overlay">
        <div id="confirmation-modal" class="modal">
            <h3>⚠️ Konfirmasi Submit</h3>
            <p id="modal-message">Apakah Anda yakin ingin menyelesaikan kuis ini?</p>
            <div class="modal-actions">
                <button id="confirm-submit" class="btn submit-btn">Ya, Submit</button>
                <button id="cancel-submit" class="btn">Batal</button>
            </div>
        </div>
    </div>

    <script>
        // Timer functionality
        let time = 600; // 10 minutes
        const timerEl = document.getElementById("timer");
        let timerInterval;

        function updateTimer() {
            let minutes = Math.floor(time / 60);
            let seconds = time % 60;
            seconds = seconds < 10 ? "0" + seconds : seconds;
            timerEl.textContent = `Waktu tersisa: ${minutes}:${seconds}`;
            
            // Change timer color based on remaining time
            if (time <= 60) { // Last minute
                timerEl.className = "timer critical";
            } else if (time <= 180) { // Last 3 minutes
                timerEl.className = "timer warning";
            }
            
            time--;

            if (time < 0) {
                clearInterval(timerInterval);
                alert("⏰ Waktu habis! Kuis akan otomatis disubmit.");
                document.getElementById("quiz-form").submit();
            }
        }

        // Start timer if questions exist
        <?php if ($questions): ?>
            timerInterval = setInterval(updateTimer, 1000);
            updateTimer();
        <?php endif; ?>

        // Progress tracking
        const totalQuestions = <?= count($questions) ?>;
        const answeredCountEl = document.getElementById("answered-count");
        const progressFillEl = document.getElementById("progress-fill");
        
        function updateProgress() {
            const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
            const percentage = (answeredQuestions / totalQuestions) * 100;
            
            answeredCountEl.textContent = answeredQuestions;
            progressFillEl.style.width = percentage + '%';
            
            // Update question cards
            document.querySelectorAll('.question-card').forEach((card, index) => {
                const questionInputs = card.querySelectorAll('input[type="radio"]');
                const isAnswered = Array.from(questionInputs).some(input => input.checked);
                
                if (isAnswered) {
                    card.classList.add('answered');
                } else {
                    card.classList.remove('answered');
                }
            });
        }

        // Add event listeners to all radio buttons
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', updateProgress);
        });

        // Form submission with confirmation
        const submitBtn = document.getElementById("submit-btn");
        const modalOverlay = document.getElementById("modal-overlay");
        const confirmationModal = document.getElementById("confirmation-modal");
        const modalMessage = document.getElementById("modal-message");
        const confirmBtn = document.getElementById("confirm-submit");
        const cancelBtn = document.getElementById("cancel-submit");
        const quizForm = document.getElementById("quiz-form");

        submitBtn?.addEventListener("click", function(e) {
            e.preventDefault();
            
            const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
            const unansweredCount = totalQuestions - answeredQuestions;
            
            if (unansweredCount > 0) {
                modalMessage.innerHTML = `
                    <strong>⚠️ Peringatan!</strong><br>
                    Anda masih memiliki <strong>${unansweredCount} soal</strong> yang belum dijawab.<br>
                    Apakah Anda yakin ingin melanjutkan?
                `;
            } else {
                modalMessage.innerHTML = `
                    <strong>🎉 Semua soal telah dijawab!</strong><br>
                    Apakah Anda yakin ingin menyelesaikan kuis ini?
                `;
            }
            
            showModal();
        });

        function showModal() {
            modalOverlay.style.display = "flex";
            setTimeout(() => {
                confirmationModal.classList.add("show");
            }, 10);
        }

        function hideModal() {
            confirmationModal.classList.remove("show");
            setTimeout(() => {
                modalOverlay.style.display = "none";
            }, 300);
        }

        confirmBtn.addEventListener("click", function() {
            hideModal();
            
            // Show loading state
            submitBtn.innerHTML = "⏳ Memproses...";
            submitBtn.disabled = true;
            
            // Clear timer
            if (timerInterval) {
                clearInterval(timerInterval);
            }
            
            // Submit form
            setTimeout(() => {
                quizForm.submit();
            }, 500);
        });

        cancelBtn.addEventListener("click", hideModal);

        // Close modal when clicking outside
        modalOverlay.addEventListener("click", function(e) {
            if (e.target === modalOverlay) {
                hideModal();
            }
        });

        // Keyboard navigation
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape" && modalOverlay.style.display === "flex") {
                hideModal();
            }
        });

        // Auto-save functionality (optional - stores in sessionStorage)
        function autoSave() {
            const formData = new FormData(quizForm);
            const answers = {};
            
            for (let [key, value] of formData.entries()) {
                answers[key] = value;
            }
            
            sessionStorage.setItem('quiz_answers', JSON.stringify(answers));
        }

        // Load saved answers on page load
        function loadSavedAnswers() {
            const savedAnswers = sessionStorage.getItem('quiz_answers');
            if (savedAnswers) {
                const answers = JSON.parse(savedAnswers);
                
                Object.keys(answers).forEach(questionId => {
                    const radio = document.querySelector(`input[name="${questionId}"][value="${answers[questionId]}"]`);
                    if (radio) {
                        radio.checked = true;
                    }
                });
                
                updateProgress();
            }
        }

        // Save answers when user makes selections
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                autoSave();
                updateProgress();
            });
        });

        // Load saved answers on page load
        window.addEventListener('load', loadSavedAnswers);

        // Warn user about unsaved changes when leaving page
        let hasUnsavedChanges = false;

        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function() {
                hasUnsavedChanges = true;
            });
        });

        window.addEventListener('beforeunload', function(e) {
            if (hasUnsavedChanges && time > 0) {
                const message = 'Anda memiliki jawaban yang belum disimpan. Yakin ingin meninggalkan halaman?';
                e.returnValue = message;
                return message;
            }
        });

        // Remove warning when form is submitted
        quizForm.addEventListener('submit', function() {
            hasUnsavedChanges = false;
        });

        // Smooth scrolling to unanswered questions
        function scrollToFirstUnanswered() {
            const unansweredCards = document.querySelectorAll('.question-card:not(.answered)');
            if (unansweredCards.length > 0) {
                unansweredCards[0].scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                
                // Highlight the card briefly
                unansweredCards[0].style.boxShadow = '0 0 20px rgba(255, 107, 107, 0.5)';
                setTimeout(() => {
                    unansweredCards[0].style.boxShadow = '';
                }, 2000);
            }
        }

        // Add button to scroll to first unanswered question
        const formActions = document.querySelector('.form-actions');
        if (formActions && totalQuestions > 0) {
            const scrollBtn = document.createElement('button');
            scrollBtn.type = 'button';
            scrollBtn.className = 'btn';
            scrollBtn.innerHTML = '🔍 Cari Soal Belum Dijawab';
            scrollBtn.style.display = 'none';
            scrollBtn.addEventListener('click', scrollToFirstUnanswered);
            
            const btnContainer = formActions.querySelector('.btn-container');
            btnContainer.insertBefore(scrollBtn, btnContainer.firstChild);
            
            // Show/hide scroll button based on progress
            function toggleScrollButton() {
                const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
                const hasUnanswered = answeredQuestions < totalQuestions;
                scrollBtn.style.display = hasUnanswered ? 'inline-flex' : 'none';
            }
            
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', toggleScrollButton);
            });
            
            toggleScrollButton();
        }

        // Add visual feedback for selected options
        document.querySelectorAll('.option-label').forEach(label => {
            label.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    // Remove selection from siblings
                    const siblings = this.parentElement.querySelectorAll('.option-label');
                    siblings.forEach(sibling => {
                        sibling.classList.remove('selected');
                    });
                    
                    // Add selection to current
                    if (radio.checked) {
                        this.classList.add('selected');
                    }
                }
            });
        });

        // Initialize progress on page load
        updateProgress();

        // Performance optimization: Debounce auto-save
        let saveTimeout;
        function debouncedAutoSave() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(autoSave, 500);
        }

        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', debouncedAutoSave);
        });

        // Add animation to progress bar updates
        function animateProgressBar(targetWidth) {
            const progressBar = document.getElementById('progress-fill');
            const currentWidth = parseFloat(progressBar.style.width) || 0;
            const increment = (targetWidth - currentWidth) / 20;
            let currentStep = currentWidth;
            
            const animation = setInterval(() => {
                currentStep += increment;
                progressBar.style.width = Math.min(currentStep, targetWidth) + '%';
                
                if (Math.abs(currentStep - targetWidth) < 0.1) {
                    clearInterval(animation);
                    progressBar.style.width = targetWidth + '%';
                }
            }, 16);
        }

        // Show notification when all questions are answered
        let allAnsweredNotified = false;
        function checkAllAnswered() {
            const answeredQuestions = document.querySelectorAll('input[type="radio"]:checked').length;
            
            if (answeredQuestions === totalQuestions && !allAnsweredNotified) {
                allAnsweredNotified = true;
                
                // Show success notification
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: linear-gradient(135deg, #27ae60, #2ecc71);
                    color: white;
                    padding: 15px 25px;
                    border-radius: 10px;
                    box-shadow: 0 10px 25px rgba(39, 174, 96, 0.3);
                    z-index: 1000;
                    font-weight: 600;
                    transform: translateX(400px);
                    transition: transform 0.3s ease;
                `;
                notification.innerHTML = '🎉 Semua soal telah dijawab! Siap untuk submit?';
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 100);
                
                setTimeout(() => {
                    notification.style.transform = 'translateX(400px)';
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }
        }

        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', checkAllAnswered);
        });

        console.log('📚 Kuis Bahasa Indonesia loaded successfully!');
        console.log(`📊 Total questions: ${totalQuestions}`);
        console.log('⏰ Timer: 10 minutes');
        console.log('💾 Auto-save: Enabled');
    </script>
</body>
</html>