<?php
session_start();
// Enforce single login: only allow access if already logged in as admin via login.php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php?type=admin');
    exit();
}

// Database connection - SESUAIKAN DENGAN SETTING DATABASE ANDA
$host = 'localhost';
$dbname = 'kuis_bhs_indonesia';            // Ganti dengan nama database Anda
$username = 'root';              // Biasanya 'root' untuk XAMPP/WAMP
$password = '';                  // Kosongkan jika menggunakan XAMPP, atau isi password MySQL Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Detect optional columns existence to adapt queries
try {
    $colCheckStmt = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'soal' AND COLUMN_NAME = ?");
    $colCheckStmt->execute(['tingkat_kesulitan']);
    $hasDifficultyCol = $colCheckStmt->fetchColumn() > 0;
    $colCheckStmt->execute(['kategori']);
    $hasKategoriCol = $colCheckStmt->fetchColumn() > 0;
} catch (Exception $e) {
    $hasDifficultyCol = false;
    $hasKategoriCol = true;
}

// no local login form; access is restricted by the check above

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $columns = [
                    'pertanyaan', 'pilihan_a', 'pilihan_b', 'pilihan_c', 'pilihan_d', 'jawaban_benar'
                ];
                $params = [
                    $_POST['pertanyaan'],
                    $_POST['pilihan_a'],
                    $_POST['pilihan_b'],
                    $_POST['pilihan_c'],
                    $_POST['pilihan_d'],
                    $_POST['jawaban_benar']
                ];
                if (!empty($hasKategoriCol)) { $columns[] = 'kategori'; $params[] = $_POST['kategori'] ?? null; }
                if (!empty($hasDifficultyCol)) { $columns[] = 'tingkat_kesulitan'; $params[] = $_POST['tingkat_kesulitan'] ?? null; }
                $placeholders = rtrim(str_repeat('?, ', count($columns)), ', ');
                $stmt = $pdo->prepare("INSERT INTO soal (" . implode(', ', $columns) . ") VALUES ($placeholders)");
                $stmt->execute($params);
                $message = "Soal berhasil ditambahkan!";
                break;
                
            case 'update':
                $setParts = [
                    'pertanyaan = ?',
                    'pilihan_a = ?',
                    'pilihan_b = ?',
                    'pilihan_c = ?',
                    'pilihan_d = ?',
                    'jawaban_benar = ?'
                ];
                $params = [
                    $_POST['pertanyaan'],
                    $_POST['pilihan_a'],
                    $_POST['pilihan_b'],
                    $_POST['pilihan_c'],
                    $_POST['pilihan_d'],
                    $_POST['jawaban_benar']
                ];
                if (!empty($hasKategoriCol)) { $setParts[] = 'kategori = ?'; $params[] = $_POST['kategori'] ?? null; }
                if (!empty($hasDifficultyCol)) { $setParts[] = 'tingkat_kesulitan = ?'; $params[] = $_POST['tingkat_kesulitan'] ?? null; }
                $params[] = $_POST['id'];
                $sql = "UPDATE soal SET " . implode(', ', $setParts) . " WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $message = "Soal berhasil diupdate!";
                break;
                
            case 'delete':
                $stmt = $pdo->prepare("DELETE FROM soal WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $message = "Soal berhasil dihapus!";
                break;
        }
    }
}

// Get question for editing
$editSoal = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM soal WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editSoal = $stmt->fetch();
}

// Fetch all questions with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$searchCondition = '';
$searchParams = [];

if (!empty($search)) {
    $conditions = ["pertanyaan LIKE ?"]; // always available
    $searchParams[] = "%$search%";
    if (!empty($hasKategoriCol)) {
        $conditions[] = "kategori LIKE ?";
        $searchParams[] = "%$search%";
    }
    $searchCondition = " WHERE " . implode(' OR ', $conditions);
}

// Get total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM soal" . $searchCondition);
$countStmt->execute($searchParams);
$totalRecords = $countStmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);

// Fetch questions
// NOTE: MySQL cannot use quoted/bound strings for LIMIT/OFFSET. Interpolate validated ints.
$limit = (int)$limit;
$offset = (int)$offset;
$query = "SELECT * FROM soal" . $searchCondition . " ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($searchParams);
$soalList = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kelola Soal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 2em;
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logout-btn {
            background-color: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f3f4;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input[type="text"], textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            height: 120px;
            resize: vertical;
        }
        
        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12 0%, #d68910 100%);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
        }
        
        .search-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
            align-items: end;
        }
        
        .search-input {
            flex: 1;
        }
        
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .actions button, .actions a {
            padding: 6px 12px;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .difficulty-mudah { color: #27ae60; font-weight: bold; }
        .difficulty-sedang { color: #f39c12; font-weight: bold; }
        .difficulty-sulit { color: #e74c3c; font-weight: bold; }
        
        .correct-answer {
            background-color: #d4edda;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: #155724;
            display: inline-block;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            padding: 20px;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
        }
        
        .pagination .current {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination a:hover {
            background-color: #f8f9fa;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .options-grid, .form-row {
                grid-template-columns: 1fr;
            }
            
            .search-form {
                flex-direction: column;
                align-items: stretch;
            }
            
            .actions {
                flex-direction: column;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>🎯 Admin Panel - Kelola Soal</h1>
            <div class="admin-info">
                <span>👋 Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="?logout=1" class="logout-btn">🚪 Logout</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($message)): ?>
            <div class="alert">✅ <?php echo $message; ?></div>
        <?php endif; ?>

        <?php
        // Stats (guard difficulty columns)
        $totalSoal = $pdo->query("SELECT COUNT(*) FROM soal")->fetchColumn();
        if (!empty($hasDifficultyCol)) {
            $mudah = $pdo->query("SELECT COUNT(*) FROM soal WHERE tingkat_kesulitan = 'mudah'")->fetchColumn();
            $sedang = $pdo->query("SELECT COUNT(*) FROM soal WHERE tingkat_kesulitan = 'sedang'")->fetchColumn();
            $sulit = $pdo->query("SELECT COUNT(*) FROM soal WHERE tingkat_kesulitan = 'sulit'")->fetchColumn();
        } else { $mudah = $sedang = $sulit = 0; }
        ?>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalSoal; ?></div>
                <div class="stat-label">Total Soal</div>
            </div>
            <?php if (!empty($hasDifficultyCol)): ?>
            <div class="stat-card">
                <div class="stat-number" style="color:#27ae60; "><?php echo $mudah; ?></div>
                <div class="stat-label">Soal Mudah</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color:#f39c12; "><?php echo $sedang; ?></div>
                <div class="stat-label">Soal Sedang</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color:#e74c3c; "><?php echo $sulit; ?></div>
                <div class="stat-label">Soal Sulit</div>
            </div>
            <?php endif; ?>
        </div>

        <div class="form-container">
            <div class="form-header">
                <h2><?php echo $editSoal ? '✏️ Edit Soal' : '➕ Tambah Soal Baru'; ?></h2>
                <?php if ($editSoal): ?>
                    <a href="kelola_soal.php" class="btn-secondary" style="text-decoration:none;">❌ Batal Edit</a>
                <?php endif; ?>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $editSoal ? 'update' : 'add'; ?>">
                <?php if ($editSoal): ?>
                    <input type="hidden" name="id" value="<?php echo (int)$editSoal['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="pertanyaan">📝 Pertanyaan:</label>
                    <textarea name="pertanyaan" id="pertanyaan" required placeholder="Masukkan pertanyaan soal..."><?php echo $editSoal ? htmlspecialchars($editSoal['pertanyaan']) : ''; ?></textarea>
                </div>

                <div class="options-grid">
                    <div class="form-group">
                        <label for="pilihan_a">🅰️ Pilihan A:</label>
                        <input type="text" name="pilihan_a" id="pilihan_a" value="<?php echo $editSoal ? htmlspecialchars($editSoal['pilihan_a']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pilihan_b">🅱️ Pilihan B:</label>
                        <input type="text" name="pilihan_b" id="pilihan_b" value="<?php echo $editSoal ? htmlspecialchars($editSoal['pilihan_b']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pilihan_c">🅾️ Pilihan C:</label>
                        <input type="text" name="pilihan_c" id="pilihan_c" value="<?php echo $editSoal ? htmlspecialchars($editSoal['pilihan_c']) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pilihan_d">🆔 Pilihan D:</label>
                        <input type="text" name="pilihan_d" id="pilihan_d" value="<?php echo $editSoal ? htmlspecialchars($editSoal['pilihan_d']) : ''; ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jawaban_benar">✅ Jawaban Benar:</label>
                        <select name="jawaban_benar" id="jawaban_benar" required>
                            <option value="">Pilih jawaban benar</option>
                            <?php foreach (['A','B','C','D'] as $opt): ?>
                                <option value="<?php echo $opt; ?>" <?php echo ($editSoal && $editSoal['jawaban_benar'] === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (!empty($hasKategoriCol)): ?>
                    <div class="form-group">
                        <label for="kategori">🏷️ Kelas:</label>
                        <select name="kategori" id="kategori" required>
                            <option value="">Pilih kelas</option>
                            <option value="10" <?php echo ($editSoal && ($editSoal['kategori'] ?? '') === '10') ? 'selected' : ''; ?>>Kelas 10</option>
                            <option value="11" <?php echo ($editSoal && ($editSoal['kategori'] ?? '') === '11') ? 'selected' : ''; ?>>Kelas 11</option>
                            <option value="12" <?php echo ($editSoal && ($editSoal['kategori'] ?? '') === '12') ? 'selected' : ''; ?>>Kelas 12</option>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($hasDifficultyCol)): ?>
                <div class="form-group">
                    <label for="tingkat_kesulitan">⚡ Tingkat Kesulitan:</label>
                    <select name="tingkat_kesulitan" id="tingkat_kesulitan">
                        <option value="">Pilih tingkat kesulitan</option>
                        <?php foreach ([['mudah','🟢 Mudah'],['sedang','🟡 Sedang'],['sulit','🔴 Sulit']] as $item): ?>
                            <option value="<?php echo $item[0]; ?>" <?php echo ($editSoal && $editSoal['tingkat_kesulitan'] === $item[0]) ? 'selected' : ''; ?>><?php echo $item[1]; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <button type="submit"><?php echo $editSoal ? '💾 Update Soal' : '➕ Tambah Soal'; ?></button>
            </form>
        </div>

        <div class="search-container">
            <form method="GET" class="search-form">
                <div class="search-input">
                    <label for="search">🔍 Cari Soal:</label>
                    <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari berdasarkan pertanyaan<?php echo !empty($hasKategoriCol) ? ' atau kelas' : ''; ?>...">
                </div>
                <div>
                    <button type="submit">🔍 Cari</button>
                    <?php if (!empty($search)): ?>
                        <a href="kelola_soal.php" style="margin-left:10px;">
                            <button type="button" class="btn-secondary">🗑️ Reset</button>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>📋 Daftar Soal (<?php echo $totalRecords; ?> soal)</h2>
                <?php if (!empty($search)): ?>
                    <span>Hasil pencarian: "<?php echo htmlspecialchars($search); ?>"</span>
                <?php endif; ?>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pertanyaan</th>
                        <?php if (!empty($hasKategoriCol)): ?><th>Kelas</th><?php endif; ?>
                        <?php if (!empty($hasDifficultyCol)): ?><th>Kesulitan</th><?php endif; ?>
                        <th>Jawaban</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($soalList)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#666;">📝 Belum ada soal. Tambah soal pertama Anda!</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($soalList as $soal): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$soal['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($soal['pertanyaan'], 0, 80)) . (strlen($soal['pertanyaan']) > 80 ? '...' : ''); ?></td>
                                <?php if (!empty($hasKategoriCol)): ?>
                                <td><span style="background:#e3f2fd; padding:4px 8px; border-radius:4px; font-size:12px; ">Kelas <?php echo htmlspecialchars($soal['kategori'] ?? '-'); ?></span></td>
                                <?php endif; ?>
                                <?php if (!empty($hasDifficultyCol)): ?>
                                <td class="difficulty-<?php echo htmlspecialchars($soal['tingkat_kesulitan'] ?? ''); ?>">
                                    <?php
                                        $dk = $soal['tingkat_kesulitan'] ?? '';
                                        echo $dk === 'mudah' ? '🟢 Mudah' : ($dk === 'sedang' ? '🟡 Sedang' : ($dk === 'sulit' ? '🔴 Sulit' : '-'));
                                    ?>
                                </td>
                                <?php endif; ?>
                                <td><span class="correct-answer"><?php echo htmlspecialchars($soal['jawaban_benar']); ?></span></td>
                                <td>
                                    <div class="actions">
                                        <a href="?edit=<?php echo (int)$soal['id']; ?>" class="btn-warning">✏️ Edit</a>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('⚠️ Yakin ingin menghapus soal ini?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int)$soal['id']; ?>">
                                            <button type="submit" class="btn-danger">🗑️ Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page-1; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>">« Sebelumnya</a>
                    <?php endif; ?>
                    <?php for ($i = max(1, $page-2); $i <= min($totalPages, $page+2); $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="current"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page+1; ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>">Selanjutnya »</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Auto-hide success messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }, 5000);
            });
        });
        
        // Confirm before leaving page if form is being edited
        let formChanged = false;
        const formInputs = document.querySelectorAll('input, textarea, select');
        
        formInputs.forEach(function(input) {
            input.addEventListener('change', function() {
                formChanged = true;
            });
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (formChanged && !confirm('Ada perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?')) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        
        // Reset form changed flag when form is submitted
        document.querySelector('form').addEventListener('submit', function() {
            formChanged = false;
        });
        
        // Enhanced search functionality
        document.getElementById('search').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
        
        // Auto-focus on search input when page loads (if search is active)
        <?php if (!empty($search)): ?>
            document.getElementById('search').focus();
        <?php endif; ?>
        
        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + / untuk focus ke search
            if ((e.ctrlKey || e.metaKey) && e.key === '/') {
                e.preventDefault();
                document.getElementById('search').focus();
            }
            
            // Escape untuk clear search
            if (e.key === 'Escape' && document.activeElement === document.getElementById('search')) {
                document.getElementById('search').value = '';
            }
        });
        
        // Real-time form validation
        function validateForm() {
            const pertanyaan = document.getElementById('pertanyaan').value.trim();
            const pilihan_a = document.getElementById('pilihan_a').value.trim();
            const pilihan_b = document.getElementById('pilihan_b').value.trim();
            const pilihan_c = document.getElementById('pilihan_c').value.trim();
            const pilihan_d = document.getElementById('pilihan_d').value.trim();
            const jawaban_benar = document.getElementById('jawaban_benar').value;
            const kategoriEl = document.getElementById('kategori');
            const kategori = kategoriEl ? kategoriEl.value : '';
            const tingkat_kesulitan = document.getElementById('tingkat_kesulitan').value;
            
            let isValid = true;
            let errorMessage = '';
            
            if (pertanyaan.length < 10) {
                errorMessage += '• Pertanyaan harus minimal 10 karakter\n';
                isValid = false;
            }
            
            if (!pilihan_a || !pilihan_b || !pilihan_c || !pilihan_d) {
                errorMessage += '• Semua pilihan jawaban harus diisi\n';
                isValid = false;
            }
            
            if (!jawaban_benar) {
                errorMessage += '• Jawaban benar harus dipilih\n';
                isValid = false;
            }
            
            if (kategoriEl && !kategori) {
                errorMessage += '• Kelas harus dipilih\n';
                isValid = false;
            }
            
            if (!tingkat_kesulitan) {
                errorMessage += '• Tingkat kesulitan harus dipilih\n';
                isValid = false;
            }
            
            if (!isValid) {
                alert('⚠️ Mohon perbaiki kesalahan berikut:\n\n' + errorMessage);
                return false;
            }
            
            return true;
        }
        
        // Add form validation on submit
        document.querySelector('form[method="POST"]').addEventListener('submit', function(e) {
            if (this.querySelector('input[name="action"]').value === 'add' || 
                this.querySelector('input[name="action"]').value === 'update') {
                if (!validateForm()) {
                    e.preventDefault();
                }
            }
        });
        
        // Auto-save draft functionality (in localStorage for demo purposes)
        function saveDraft() {
            const formData = {
                pertanyaan: document.getElementById('pertanyaan').value,
                pilihan_a: document.getElementById('pilihan_a').value,
                pilihan_b: document.getElementById('pilihan_b').value,
                pilihan_c: document.getElementById('pilihan_c').value,
                pilihan_d: document.getElementById('pilihan_d').value,
                jawaban_benar: document.getElementById('jawaban_benar').value,
                kategori: document.getElementById('kategori').value,
                tingkat_kesulitan: document.getElementById('tingkat_kesulitan').value
            };
            
            localStorage.setItem('quiz_draft', JSON.stringify(formData));
        }
        
        function loadDraft() {
            const draft = localStorage.getItem('quiz_draft');
            if (draft && !<?php echo $editSoal ? 'true' : 'false'; ?>) {
                const formData = JSON.parse(draft);
                if (confirm('🔄 Ditemukan draft yang belum tersimpan. Ingin memuat draft?')) {
                    Object.keys(formData).forEach(key => {
                        const element = document.getElementById(key);
                        if (element) {
                            element.value = formData[key];
                        }
                    });
                }
            }
        }
        
        function clearDraft() {
            localStorage.removeItem('quiz_draft');
        }
        
        // Auto-save every 30 seconds
        setInterval(saveDraft, 30000);
        
        // Load draft on page load
        window.addEventListener('load', loadDraft);
        
        // Clear draft when form is successfully submitted
        <?php if (isset($message)): ?>
            clearDraft();
        <?php endif; ?>
        
        // Add tooltips for better UX
        function addTooltips() {
            const tooltips = {
                'pertanyaan': 'Masukkan pertanyaan yang jelas dan mudah dipahami (minimal 10 karakter)',
                'jawaban_benar': 'Pilih opsi yang merupakan jawaban benar dari pertanyaan',
                'kategori': 'Pilih kelas: 10, 11, atau 12',
                'tingkat_kesulitan': 'Mudah: untuk pemula, Sedang: tingkat menengah, Sulit: untuk ahli'
            };
            
            Object.keys(tooltips).forEach(id => {
                const element = document.getElementById(id);
                if (element) {
                    element.title = tooltips[id];
                }
            });
        }
        
        addTooltips();
        
        // Add character counter for question textarea
        const pertanyaanTextarea = document.getElementById('pertanyaan');
        const charCounter = document.createElement('div');
        charCounter.style.cssText = 'font-size: 12px; color: #666; text-align: right; margin-top: 5px;';
        pertanyaanTextarea.parentNode.appendChild(charCounter);
        
        function updateCharCounter() {
            const length = pertanyaanTextarea.value.length;
            charCounter.textContent = `${length}/500 karakter`;
            charCounter.style.color = length > 450 ? '#e74c3c' : length > 400 ? '#f39c12' : '#666';
        }
        
        pertanyaanTextarea.addEventListener('input', updateCharCounter);
        updateCharCounter();
        
        // Limit textarea to 500 characters
        pertanyaanTextarea.addEventListener('input', function() {
            if (this.value.length > 500) {
                this.value = this.value.substring(0, 500);
                updateCharCounter();
            }
        });
    </script>
</body>
</html>