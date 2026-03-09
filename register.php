<?php
// File: register.php
session_start();
require 'config.php';
require 'db.php';

$message = '';
$secretKey = '';
$qrApiUrls = [];

if(isset($_POST['register'])){
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if($password !== $confirm_password) {
        $message = '<div style="color: red; margin-bottom: 10px;">Password tidak cocok!</div>';
    } elseif(strlen($password) < 6) {
        $message = '<div style="color: red; margin-bottom: 10px;">Password minimal 6 karakter!</div>';
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Generate secret untuk Google Authenticator
        $secret = $tfa->createSecret();
        
        // Cek email sudah terdaftar
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        
        if($check->num_rows > 0) {
            $message = '<div style="color: red; margin-bottom: 10px;">Email sudah terdaftar!</div>';
        } else {
            // Simpan ke database
            $stmt = $conn->prepare("INSERT INTO users (email, password, secret) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $hashed_password, $secret);
            
            if($stmt->execute()){
                $secretKey = $secret;
                $qrApiUrls = $tfa->getQRCodeOnline($email, $secret);
                $message = '<div style="color: green; margin-bottom: 10px;">Registrasi berhasil!</div>';
            } else {
                $message = '<div style="color: red; margin-bottom: 10px;">Registrasi gagal: ' . $conn->error . '</div>';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - 2FA System</title>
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
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease;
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
        
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        
        input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        /* Style untuk QR Code */
        .qr-container {
            text-align: center;
            margin: 20px 0;
            padding: 30px;
            background: #f8f9fa;
            border-radius: 15px;
            border: 2px dashed #667eea;
        }
        
        .qr-container h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .qr-container h3 i {
            color: #667eea;
            margin-right: 10px;
        }
        
        .qr-image {
            background: white;
            padding: 20px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
            margin-bottom: 20px;
        }
        
        .qr-image img {
            max-width: 250px;
            height: auto;
            display: block;
        }
        
        .qr-api-list {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        .api-btn {
            padding: 8px 15px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: all 0.3s;
        }
        
        .api-btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        
        .secret-box {
            background: #f0f4ff;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .secret-key {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            letter-spacing: 3px;
            font-family: 'Courier New', monospace;
            background: white;
            padding: 10px;
            border-radius: 5px;
            display: inline-block;
            border: 1px solid #667eea;
        }
        
        .instruction {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            text-align: left;
            color: #0369a1;
        }
        
        .instruction ol {
            margin-left: 20px;
            margin-top: 10px;
        }
        
        .instruction li {
            margin-bottom: 8px;
        }
        
        .btn-login {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            margin-top: 15px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .link {
            text-align: center;
            margin-top: 20px;
        }
        
        .link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-text {
            color: #666;
            font-size: 14px;
            margin-top: 15px;
        }
        
        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .copy-btn:hover {
            background: #5a67d8;
        }
        
        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
        }
        
        .tab-btn {
            padding: 10px 20px;
            border: none;
            background: #e0e0e0;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 500;
        }
        
        .tab-btn.active {
            background: #667eea;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>🔐 Register Akun</h2>
            
            <?php if($message): ?>
                <?php echo $message; ?>
            <?php endif; ?>
            
            <?php if($secretKey): ?>
                <!-- Tampilkan QR Code dari API Online -->
                <div class="qr-container">
                    <h3>
                        <i class="fas fa-qrcode"></i>
                        Scan QR Code dengan Google Authenticator
                    </h3>
                    
                    <!-- Tampilkan QR Code dari API pertama (Google Charts) -->
                    <div class="qr-image">
                        <img src="<?php echo $qrApiUrls[0]; ?>" alt="QR Code" id="qrImage" onerror="this.style.display='none'">
                    </div>
                    
                    <!-- Pilihan API Cadangan -->
                    <div class="qr-api-list">
                        <a href="<?php echo $qrApiUrls[0]; ?>" target="_blank" class="api-btn">Google Charts</a>
                        <a href="<?php echo $qrApiUrls[1]; ?>" target="_blank" class="api-btn">QR Server</a>
                        <a href="<?php echo $qrApiUrls[2]; ?>" target="_blank" class="api-btn">GoQR</a>
                    </div>
                    
                    <!-- Atau masukkan manual -->
                    <div class="secret-box">
                        <p style="margin-bottom: 10px;">🔑 Atau masukkan kode manual:</p>
                        <div class="secret-key" id="secretKey"><?php echo chunk_split($secretKey, 4, ' '); ?></div>
                        <br>
                        <button class="copy-btn" onclick="copySecret()">
                            <i class="fas fa-copy"></i> Copy Key
                        </button>
                    </div>
                    
                    <!-- Cara Penggunaan -->
                    <div class="instruction">
                        <p><strong>📱 Cara menggunakan:</strong></p>
                        <ol>
                            <li>Buka aplikasi <strong>Google Authenticator</strong> di HP</li>
                            <li>Tap tombol <strong>+</strong> (Tambah)</li>
                            <li>Pilih <strong>"Scan QR code"</strong> dan scan gambar di atas</li>
                            <li>Atau pilih <strong>"Enter setup key"</strong> dan masukkan secret key</li>
                            <li>Masukkan kode 6 digit saat login nanti</li>
                        </ol>
                    </div>
                    
                    <br>
                    <a href="login.php" class="btn-login">
                        <i class="fas fa-arrow-right"></i> Lanjut ke Login
                    </a>
                </div>
            <?php else: ?>
                <!-- Form Register -->
                <form method="POST">
                    <div class="form-group">
                        <label>📧 Email</label>
                        <input type="email" name="email" placeholder="Masukkan email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>🔑 Password</label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                    
                    <div class="form-group">
                        <label>🔑 Konfirmasi Password</label>
                        <input type="password" name="confirm_password" placeholder="Ulangi password" required>
                    </div>
                    
                    <button type="submit" name="register">Daftar Sekarang</button>
                    
                    <div class="link">
                        <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Script untuk copy dan ganti QR code -->
    <script>
    function copySecret() {
        // Ambil text secret key
        var secretText = document.getElementById('secretKey').innerText;
        // Buang spasi
        secretText = secretText.replace(/\s/g, '');
        
        // Copy ke clipboard
        navigator.clipboard.writeText(secretText).then(function() {
            alert('✅ Secret key berhasil di copy!');
        }, function() {
            alert('❌ Gagal copy. Silakan copy manual.');
        });
    }
    
    // Fungsi untuk ganti QR code jika yang pertama error
    function changeQRCode(url) {
        document.getElementById('qrImage').src = url;
        document.getElementById('qrImage').style.display = 'block';
    }
    </script>
</body>
</html>