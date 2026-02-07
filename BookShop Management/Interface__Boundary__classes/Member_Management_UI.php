<?php
namespace Interface__Boundary__classes;

// 1. استدعاء الملفات الأساسية
$root = dirname(__DIR__); 
require_once $root . '/db.php'; 
require_once $root . '/Controller_Classes/Report_Generator.php';

use Controller_Classes\Report_Generator;

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['username'])) { header("Location: ../index.php"); exit(); }

// --- 2. معالجة الإضافة المباشرة (التي نجحت معكِ) ---
if (isset($_POST['register_member_btn'])) {
    $m_name = mysqli_real_escape_string($conn, $_POST['member_name']);
    $m_id   = mysqli_real_escape_string($conn, $_POST['national_id']);
    $m_email = mysqli_real_escape_string($conn, $_POST['email']);
    $m_date  = date('Y-m-d');

    $sql = "INSERT INTO members (member_name, national_id, email, registration_date) 
            VALUES ('$m_name', '$m_id', '$m_email', '$m_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Member Registered Successfully!'); window.location.href='Member_Management_UI.php';</script>";
    } else {
        $error = mysqli_error($conn);
        echo "<script>alert('Database Error: $error');</script>";
    }
}

// 3. جلب البيانات للعرض
$report = new Report_Generator();
$membersList = $report->callectDate($conn, "members"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Management | Library System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* إعادة التنسيقات الفخمة (Glassmorphism) كما في صورك السابقة */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        .back-btn {
    color: #f3e5ab; /* لون بيج فاتح للنص */
    text-decoration: none; /* إزالة الخط تحت الرابط */
    font-weight: 600;
    font-size: 16px;
    display: inline-block;
    margin-bottom: 20px;
    transition: 0.3s;
}

.back-btn:hover {
    color: #fff; /* يتغير للأبيض عند مرور الماوس */
    transform: translateX(-5px); /* حركة بسيطة لليسار لإعطاء تأثير تفاعلي */
}
        body {
            background: url("../background.jpg") no-repeat center center fixed;
            background-size: cover; min-height: 100vh;
            display: flex; flex-direction: column; align-items: center; padding: 20px; position: relative;
        }
        body::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 1; }
        
        .container {
            position: relative; z-index: 2; background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px); padding: 30px; border-radius: 30px;
            width: 95%; max-width: 1100px; border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5); color: white;
        }

        h1, h2 { font-family: 'Playfair Display', serif; text-align: center; margin-bottom: 20px; }
        .back-btn { color: #f3e5ab; text-decoration: none; margin-bottom: 20px; display: inline-block; font-size: 14px; }

        /* تنسيق النموذج العلوي */
        .register-form { display: flex; gap: 10px; margin-bottom: 30px; justify-content: center; flex-wrap: wrap; }
        .register-form input { padding: 12px; border-radius: 10px; border: none; width: 220px; outline: none; background: white; color: #333; }
        .btn-register { background: #8b4513; color: white; border: none; padding: 12px 25px; border-radius: 10px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn-register:hover { background: #a0522d; transform: scale(1.05); }

        /* تنسيق جدول سجل الأعضاء */
        .table-box { background: rgba(255,255,255,0.95); color: #333; border-radius: 20px; overflow: hidden; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #8b4513; color: white; padding: 15px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .id-cell { font-weight: bold; color: #8b4513; }
    </style>
</head>
<body>
    <div class="container">
        <a href="Dashboard_UI.php" class="back-btn">← Back to Dashboard</a>
        
        <h2>👥 Register New Member</h2>
        <form class="register-form" method="POST">
            <input type="text" name="member_name" placeholder="Full Name" required>
            <input type="text" name="national_id" placeholder="National ID" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <button name="register_member_btn" class="btn-register">Register Member</button>
        </form>

        <hr style="opacity: 0.2; margin-bottom: 20px;">
        

        <h1>📋 Members Registry</h1>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>National ID</th>
                        <th>Email</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($membersList)): ?>
                        <?php foreach($membersList as $member): ?>
                        <tr>
                            <td class="id-cell">#<?php echo $member['id']; ?></td>
                            <td><?php echo htmlspecialchars($member['member_name']); ?></td>
                            <td><?php echo htmlspecialchars($member['national_id']); ?></td>
                            <td><?php echo htmlspecialchars($member['email']); ?></td>
                            <td><?php echo htmlspecialchars($member['registration_date']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 20px;">No registered members found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>