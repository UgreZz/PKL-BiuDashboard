<?php
// File: dashboard.php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - 2FA System</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 600px;
        }
        
        .card {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease;
            text-align: center;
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
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }
        
        .success-icon i {
            font-size: 40px;
            color: white;
        }
        
        h1 {
            color: #333;
            margin-bottom: 15px;
            font-size: 32px;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin: 30px 0;
        }
        
        .user-info .email {
            font-size: 18px;
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .badge {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .security-note {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            color: #0369a1;
            font-size: 14px;
        }
        
        .logout-btn {
            display: inline-block;
            padding: 12px 35px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        
        .features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 30px 0;
        }
        
        .feature {
            text-align: center;
        }
        
        .feature i {
            font-size: 24px;
            color: #667eea;
            margin-bottom: 5px;
        }
        
        .feature span {
            display: block;
            font-size: 12px;
            color: #666;
        }
    </style>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <?php if(isset($_GET['setup']) && $_GET['setup'] == 'success'): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    ✅ Setup 2FA berhasil! Akun Anda sekarang lebih aman.
                </div>
            <?php endif; ?>
            
            <div class="success-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            
            <h1>Selamat Datang! 🎉</h1>
            
            <div class="user-info">
                <div class="email">
                    <i class="fas fa-user"></i> 
                    <?php echo htmlspecialchars($user); ?>
                </div>
                <div class="badge">
                    <i class="fas fa-lock"></i> 2FA Active
                </div>
            </div>
            
            <p style="color: #666; margin-bottom: 20px;">
                Anda berhasil login dengan Two-Factor Authentication. 
                Halaman ini hanya bisa diakses setelah verifikasi 2FA.
            </p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-check-circle" style="color: #28a745;"></i>
                    <span>Login Aman</span>
                </div>
                <div class="feature">
                    <i class="fas fa-clock" style="color: #667eea;"></i>
                    <span>30s Code</span>
                </div>
                <div class="feature">
                    <i class="fas fa-shield-alt" style="color: #764ba2;"></i>
                    <span>Terproteksi</span>
                </div>
            </div>
            
            <div class="security-note">
                <i class="fas fa-info-circle"></i>
                Akun Anda dilindungi dengan Two-Factor Authentication (2FA)
            </div>
            
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</body>
</html>