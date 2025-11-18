<?php
require "config.php";

echo "<h1>Pemeriksaan Database</h1>";

// Cek koneksi database
if (!$db) {
    die("<p style='color:red'>Koneksi database gagal: " . mysqli_connect_error() . "</p>");
} else {
    echo "<p style='color:green'>✓ Koneksi database berhasil</p>";
}

// Cek tabel soal
$result = mysqli_query($db, "SHOW TABLES LIKE 'soal'");
if (mysqli_num_rows($result) > 0) {
    echo "<p style='color:green'>✓ Tabel 'soal' ditemukan</p>";
    
    // Hitung total soal
    $count = mysqli_query($db, "SELECT COUNT(*) as total FROM soal");
    $total = mysqli_fetch_assoc($count)['total'];
    echo "<p>Total soal: " . $total . "</p>";
    
    // Tampilkan beberapa soal terbaru
    echo "<h3>Daftar Soal (5 terbaru):</h3>";
    $soal = mysqli_query($db, "SELECT id, pertanyaan FROM soal ORDER BY id DESC LIMIT 5");
    if (mysqli_num_rows($soal) > 0) {
        echo "<ul>";
        while ($row = mysqli_fetch_assoc($soal)) {
            echo "<li>" . htmlspecialchars($row['id'] . ": " . $row['pertanyaan']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Tidak ada soal yang ditemukan</p>";
    }
} else {
    echo "<p style='color:red'>✗ Tabel 'soal' tidak ditemukan</p>";
}

echo "<hr>";

// Cek tabel users
$result = mysqli_query($db, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p style='color:green'>✓ Tabel 'users' ditemukan</p>";
    
    // Hitung total user
    $count = mysqli_query($db, "SELECT COUNT(*) as total FROM users");
    $total = mysqli_fetch_assoc($count)['total'];
    echo "<p>Total user: " . $total . "</p>";
    
    // Tampilkan beberapa user terbaru
    echo "<h3>Daftar User (5 terbaru):</h3>";
    $users = mysqli_query($db, "SELECT id, username, role FROM users ORDER BY id DESC LIMIT 5");
    if (mysqli_num_rows($users) > 0) {
        echo "<ul>";
        while ($row = mysqli_fetch_assoc($users)) {
            echo "<li>" . htmlspecialchars($row['id'] . ": " . $row['username'] . " (" . $row['role'] . ")") . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Tidak ada user yang ditemukan</p>";
    }
} else {
    echo "<p style='color:red'>✗ Tabel 'users' tidak ditemukan</p>";
}

echo "<hr><p><a href='admin.php'>Kembali ke Admin</a></p>";
?>
