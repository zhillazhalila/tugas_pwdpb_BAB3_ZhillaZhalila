<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $user = htmlspecialchars($_POST['username']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username=?");
    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $user, $pass);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Berhasil daftar! Silakan login.";
        } else {
            $error = "Gagal mendaftar!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AirTicket Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-card {
            width: 450px;
            max-width: 100%;
            background: rgba(255,255,255,0.98);
            border-radius: 32px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .logo-icon i {
            font-size: 35px;
            color: white;
        }

        .register-header h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 8px;
        }

        .register-header p {
            color: #666;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .input-group label i {
            margin-right: 8px;
            color: #667eea;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 14px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102,126,234,0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: #764ba2;
        }

        .alert {
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fed7d7;
            color: #c53030;
            border-left: 4px solid #c53030;
        }

        .alert-success {
            background: #c6f6d5;
            color: #276749;
            border-left: 4px solid #276749;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 12px;
        }

        .strength-bar {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            margin-top: 8px;
            transition: all 0.3s;
        }

        .strength-fill {
            height: 100%;
            border-radius: 2px;
            width: 0%;
            transition: all 0.3s;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="register-header">
        <div class="logo-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1>Daftar Akun</h1>
        <p>Buat akun baru untuk mulai memesan tiket</p>
    </div>

    <?php if (isset($error)): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= $error ?></span>
    </div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?= $success ?></span>
    </div>
    <?php endif; ?>

    <form method="post" id="registerForm">
        <div class="input-group">
            <label><i class="fas fa-user"></i> Username</label>
            <div class="input-wrapper">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
            </div>
            <div class="password-strength">
                <div>Kekuatan password: <span id="strengthText">Belum diisi</span></div>
                <div class="strength-bar">
                    <div class="strength-fill" id="strengthBar"></div>
                </div>
            </div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-check-circle"></i> Konfirmasi Password</label>
            <div class="input-wrapper">
                <i class="fas fa-check-circle"></i>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Konfirmasi password" required>
            </div>
            <div id="passwordMatch" style="font-size: 12px; margin-top: 5px;"></div>
        </div>

        <button type="submit" name="register" class="btn-register">
            <i class="fas fa-user-plus"></i>
            Daftar Sekarang
        </button>
    </form>

    <div class="login-link">
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>

<script>
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const strengthText = document.getElementById('strengthText');
    const strengthBar = document.getElementById('strengthBar');
    const passwordMatch = document.getElementById('passwordMatch');

    function checkStrength(pass) {
        let strength = 0;
        if (pass.length >= 6) strength++;
        if (pass.length >= 10) strength++;
        if (pass.match(/[a-z]/) && pass.match(/[A-Z]/)) strength++;
        if (pass.match(/\d/)) strength++;
        if (pass.match(/[^a-zA-Z\d]/)) strength++;
        
        let percentage = (strength / 5) * 100;
        let color, text;
        
        if (strength <= 2) {
            color = '#e53e3e';
            text = 'Lemah';
        } else if (strength <= 3) {
            color = '#ed8936';
            text = 'Sedang';
        } else if (strength <= 4) {
            color = '#ecc94b';
            text = 'Kuat';
        } else {
            color = '#48bb78';
            text = 'Sangat Kuat';
        }
        
        strengthBar.style.width = percentage + '%';
        strengthBar.style.backgroundColor = color;
        strengthText.textContent = text;
        strengthText.style.color = color;
    }
    
    function checkMatch() {
        if (confirmPassword.value === '') {
            passwordMatch.innerHTML = '';
            return;
        }
        
        if (password.value === confirmPassword.value) {
            passwordMatch.innerHTML = '<i class="fas fa-check-circle" style="color: #48bb78;"></i> Password cocok';
            passwordMatch.style.color = '#48bb78';
        } else {
            passwordMatch.innerHTML = '<i class="fas fa-times-circle" style="color: #e53e3e;"></i> Password tidak cocok';
            passwordMatch.style.color = '#e53e3e';
        }
    }
    
    password.addEventListener('input', function() {
        checkStrength(this.value);
        checkMatch();
    });
    
    confirmPassword.addEventListener('input', checkMatch);
</script>

</body>
</html>