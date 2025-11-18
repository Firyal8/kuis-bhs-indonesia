<?php
session_start();
require "config.php";

$msg = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirm_password = trim($_POST["confirm_password"] ?? "");
    
    // Validasi input
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $msg = "Semua field harus diisi!";
    } elseif ($password !== $confirm_password) {
        $msg = "Konfirmasi password tidak sesuai!";
    } elseif (strlen($password) < 6) {
        $msg = "Password minimal 6 karakter!";
    } else {
        // Cek apakah username sudah ada
        $stmt = mysqli_prepare($db, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = "Username sudah digunakan. Silakan pilih username lain.";
        } else {
            // Tambahkan user baru
            $insert = mysqli_prepare($db, "INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            mysqli_stmt_bind_param($insert, "ss", $username, $password);
            
            if (mysqli_stmt_execute($insert)) {
                $msg = "Pendaftaran berhasil! Silakan login.";
                $success = true;
            } else {
                $msg = "Terjadi kesalahan. Silakan coba lagi.";
            }
            
            mysqli_stmt_close($insert);
        }
        
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Kuis Bahasa Indonesia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        --error: #FF6B6B;         /* Merah untuk pesan error */
        --success: #6BCB77;       /* Hijau untuk pesan sukses */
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

      .register-container {
        background: var(--card-bg);
        padding: 3rem;
        border-radius: 1.2rem;
        width: 100%;
        max-width: 500px;
        position: relative;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.6s ease-out;
      }

      .back-btn {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        color: var(--text);
        font-size: 1.2rem;
        text-decoration: none;
        transition: all 0.3s ease;
      }

      .back-btn:hover {
        color: var(--primary-light);
        transform: translateX(-3px);
      }

      .register-header {
        text-align: center;
        margin-bottom: 2.5rem;
      }

      .register-header h1 {
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
        color: var(--text);
      }

      .register-header p {
        color: var(--text-secondary);
        font-weight: 300;
      }

      .form-group {
        margin-bottom: 1.5rem;
      }

      .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text);
      }

      .form-control {
        width: 100%;
        padding: 0.9rem 1.2rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        color: var(--text);
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        transition: all 0.3s ease;
      }

      .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(179, 136, 255, 0.2);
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
        width: 100%;
        margin-top: 1rem;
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

      .login-link {
        text-align: center;
        margin-top: 1.5rem;
        color: var(--text-secondary);
        font-size: 0.95rem;
      }

      .login-link a {
        color: var(--primary-light);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
      }

      .login-link a:hover {
        color: white;
        text-decoration: underline;
      }

      .message {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 4px;
        font-size: 0.95rem;
        text-align: center;
      }

      .error {
        background: rgba(255, 107, 107, 0.1);
        border-left: 4px solid var(--error);
        color: #ffcccb;
      }

      .success {
        background: rgba(107, 203, 119, 0.1);
        border-left: 4px solid var(--success);
        color: #b3ffb3;
      }

      .password-strength {
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-secondary);
      }

      .strength-bar {
        height: 4px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        margin-top: 0.5rem;
        overflow: hidden;
      }

      .strength-fill {
        height: 100%;
        width: 0%;
        background: var(--error);
        transition: all 0.3s ease;
      }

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

      @media (max-width: 576px) {
        .register-container {
          padding: 2rem 1.5rem;
        }
        
        .register-header h1 {
          font-size: 1.8rem;
        }
        
        .btn {
          padding: 0.9rem 1.5rem;
          font-size: 1rem;
        }
      }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #6A0DAD 0%, #9D4EDD 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: #333;
        }

        .register-container {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
            position: relative;
            animation: fadeIn 0.5s ease-out;
        }

        .back-btn {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            color: #6A0DAD;
            text-decoration: none;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            color: #9D4EDD;
            transform: translateX(-3px);
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo h1 {
            color: #6A0DAD;
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }

        .logo p {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #495057;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #9D4EDD;
            box-shadow: 0 0 0 0.2rem rgba(157, 78, 221, 0.25);
            outline: none;
        }

        .btn-register {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #6A0DAD 0%, #9D4EDD 100%);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 13, 173, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: #6c757d;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }

        .divider::before {
            margin-right: 1rem;
        }

        .divider::after {
            margin-left: 1rem;
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
        }

        .login-link a {
            color: #6A0DAD;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #9D4EDD;
            text-decoration: underline;
        }

        .alert {
            padding: 0.75rem 1.25rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            border-radius: 0.5rem;
            font-size: 0.9rem;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .password-requirements {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 576px) {
            .register-container {
                padding: 2rem 1.5rem;
            }
            
            .logo h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        
        <div class="logo">
            <h1>Buat Akun Baru</h1>
            <p>Isi form di bawah untuk mendaftar</p>
        </div>

        <?php if (!empty($msg)): ?>
            <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="registerForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-control" 
                    placeholder="Masukkan username"
                    required
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Buat password (minimal 6 karakter)"
                    required
                    minlength="6"
                >
                <div class="password-requirements">Minimal 6 karakter</div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    class="form-control" 
                    placeholder="Ketik ulang password"
                    required
                    minlength="6"
                >
            </div>
            
            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="divider">ATAU</div>
        
        <div class="login-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>

    <script>
        // Client-side validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi password tidak sesuai!');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>
