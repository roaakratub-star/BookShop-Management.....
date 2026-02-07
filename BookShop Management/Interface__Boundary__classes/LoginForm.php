<?php
// 1. إدارة الجلسة
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// 2. حل مشكلة المسارات للوصول لملفات الـ Controller والقاعدة
// نستخدم __DIR__ للوصول للمجلد الحالي ثم نخرج للمجلد الرئيسي
require_once __DIR__ . '/../db.php'; 
require_once __DIR__ . '/../Controller_Classes/Auth_Controller.php'; 

use Controller_Classes\Auth_Controller;

$auth = new Auth_Controller();
$errorMsg = "";

// 3. منطق تسجيل الدخول
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التأكد من أن أسماء الحقول تطابق الـ HTML في الأسفل
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    
    // التحقق الفعلي من قاعدة البيانات
    $userData = $auth->veryfyCredentials($conn, $user, $pass);

    if ($userData) {
        $_SESSION['username'] = $userData['userName'];
        $_SESSION['user_id'] = $userData['user_id'];
        
        // التوجيه للوحة التحكم (تأكدي أن الملف موجود في نفس المجلد الحالي)
        header("Location: Dashboard_UI.php");
        exit();
    } else {
        $errorMsg = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookshop Management | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            /* استخدمتِ ../ للوصول للصورة الموجودة في المجلد الرئيسي */
            background: url("../background.jpg") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex; justify-content: center; align-items: center;
            position: relative;
        }
        body::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(44, 34, 24, 0.45); z-index: 1;
        }
        .login-card {
            position: relative; z-index: 2;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            padding: 55px 45px; border-radius: 30px;
            width: 100%; max-width: 420px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
            text-align: center; color: white;
        }
        h2 { font-size: 34px; font-weight: 600; margin-bottom: 5px; }
        .sub-title { color: #f3e5ab; font-size: 13px; font-weight: 600; letter-spacing: 1.5px; margin-bottom: 35px; text-transform: uppercase; }
        .input-group { margin-bottom: 25px; text-align: left; }
        label { display: block; margin-bottom: 8px; font-size: 14px; color: #ffffff; }
        input {
            width: 100%; padding: 14px 18px; border-radius: 12px; border: none;
            background: rgba(255, 255, 255, 0.9); font-size: 16px; outline: none; color: #333;
        }
        /* لمنع تغيير اللون عند التعبئة التلقائية */
        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
        }
        .login-btn {
            width: 100%; padding: 15px; margin-top: 10px; border: none;
            border-radius: 12px; background: #8b4513; color: white;
            font-size: 18px; font-weight: 600; cursor: pointer; transition: 0.3s;
            text-transform: uppercase;
        }
        .login-btn:hover { background: #6f370f; transform: translateY(-2px); }
        .footer-text { margin-top: 35px; font-size: 12px; color: rgba(255, 255, 255, 0.7); }
        .footer-text strong { color: #f3e5ab; }
        .error { color: #ff6b6b; margin-top: 15px; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Welcome Back</h2>
        <div class="sub-title">Bookshop Management System</div>
        
        <form method="POST" autocomplete="off">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="user" placeholder="Enter your username" required autocomplete="new-password">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="pass" placeholder="Enter your password" required autocomplete="new-password">
            </div>
            <button type="submit" class="login-btn">Sign In</button>
        </form>

        <?php if($errorMsg): ?>
            <p class="error"><?= $errorMsg ?></p>
        <?php endif; ?>

        <div class="footer-text">
            © 2024 Library System • Crafted by <strong>Roa'a</strong>
        </div>
    </div>
</body>
</html>