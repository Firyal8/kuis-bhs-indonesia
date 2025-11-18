<?php
session_start();
require "config.php";

// Pastikan hanya admin yang boleh masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?type=admin");
    exit;
}

$msg = "";

// Ambil ID soal yang mau diedit
if (!isset($_GET['id'])) {
    header("Location: kelola_soal.php");
    exit;
}
$id = intval($_GET['id']);

// Ambil data soal dari database
$sql = "SELECT * FROM soal WHERE id=?";
$stmt = mysqli_prepare($db, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$soal = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$soal) {
    header("Location: kelola_soal.php");
    exit;
}

// Update soal
if (isset($_POST['update'])) {
    $p = trim($_POST['pertanyaan']);
    $a = trim($_POST['opsi_a']);
    $b = trim($_POST['opsi_b']);
    $c = trim($_POST['opsi_c']);
    $d = trim($_POST['opsi_d']);
    $e = trim($_POST['opsi_e']);
    $j = trim($_POST['jawaban']);

    $sql = "UPDATE soal SET pertanyaan=?, opsi_a=?, opsi_b=?, opsi_c=?, opsi_d=?, opsi_e=?, jawaban=? WHERE id=?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssi", $p, $a, $b, $c, $d, $e, $j, $id);

    if (mysqli_stmt_execute($stmt)) {
        $msg = "Soal berhasil diperbarui!";
        // refresh data
        $soal = ['pertanyaan'=>$p,'opsi_a'=>$a,'opsi_b'=>$b,'opsi_c'=>$c,'opsi_d'=>$d,'opsi_e'=>$e,'jawaban'=>$j];
    } else {
        $msg = "Gagal memperbarui soal.";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Soal</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
        h1 { color: #667eea; }
        form { background: #fff; padding: 20px; border-radius: 10px; margin-top: 20px; }
        textarea, input, select, button { display: block; width: 100%; margin-bottom: 15px; padding: 10px; font-size: 14px; }
        button { background: #667eea; color: #fff; border: none; cursor: pointer; }
        a { color: #667eea; text-decoration: none; }
        .msg { padding: 10px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Edit Soal</h1>
    <a href="kelola_soal.php">← Kembali ke Kelola Soal</a>

    <?php if($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post">
        <textarea name="pertanyaan" required><?= htmlspecialchars($soal['pertanyaan']) ?></textarea>
        <input type="text" name="opsi_a" value="<?= htmlspecialchars($soal['opsi_a']) ?>" required>
        <input type="text" name="opsi_b" value="<?= htmlspecialchars($soal['opsi_b']) ?>" required>
        <input type="text" name="opsi_c" value="<?= htmlspecialchars($soal['opsi_c']) ?>" required>
        <input type="text" name="opsi_d" value="<?= htmlspecialchars($soal['opsi_d']) ?>" required>
        <input type="text" name="opsi_e" value="<?= htmlspecialchars($soal['opsi_e']) ?>" required>
        <select name="jawaban" required>
            <option value="A" <?= $soal['jawaban']=='A'?'selected':'' ?>>A</option>
            <option value="B" <?= $soal['jawaban']=='B'?'selected':'' ?>>B</option>
            <option value="C" <?= $soal['jawaban']=='C'?'selected':'' ?>>C</option>
            <option value="D" <?= $soal['jawaban']=='D'?'selected':'' ?>>D</option>
            <option value="E" <?= $soal['jawaban']=='E'?'selected':'' ?>>E</option>
        </select>
        <button type="submit" name="update">Update Soal</button>
    </form>
</body>
</html>
