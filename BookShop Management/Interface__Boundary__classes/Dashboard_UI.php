<?php
namespace Interface__Boundary__classes;

if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

// دالة الخروج
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: ../index.php");
    exit();
}

$adminName = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Control Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: url("../background.jpg") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex; justify-content: center; align-items: center;
            position: relative;
        }
        body::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(44, 34, 24, 0.5); z-index: 1;
        }
        .dashboard-container {
            position: relative; z-index: 2;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 50px 60px;
            border-radius: 40px;
            width: 95%; max-width: 1200px; /* قمت بزيادة العرض قليلاً ليناسب 4 مربعات */
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        h1 { font-family: 'Playfair Display', serif; color: #fff; font-size: 45px; margin-bottom: 10px; }
        .welcome-msg { color: #f3e5ab; margin-bottom: 40px; letter-spacing: 2px; text-transform: uppercase; font-size: 16px; }
        
        .menu-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); /* قمت بتعديله ليصبح 4 أعمدة بدلاً من 3 */
            gap: 20px; 
        }
        
        .menu-item {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 20px; 
            border-radius: 30px;
            text-decoration: none;
            color: #5d4037;
            transition: 0.4s;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .menu-item:hover { 
            transform: translateY(-12px); 
            background: #8b4513; 
            color: #fff; 
        }
        
        .icon { font-size: 60px; margin-bottom: 15px; }
        .menu-item span { font-weight: 600; font-size: 22px; }

        .logout-btn {
            margin-top: 40px; display: inline-block; padding: 12px 40px;
            background: #e74c3c; color: white; text-decoration: none;
            border-radius: 50px; font-size: 15px; transition: 0.3s;
        }
        .logout-btn:hover { background: #c0392b; }

        /* تعديل للموبايل */
        @media (max-width: 900px) {
            .menu-grid { grid-template-columns: repeat(2, 1fr); }
            .dashboard-container { padding: 30px; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Control Panel</h1>
        <p class="welcome-msg">Welcome, Admin <?php echo htmlspecialchars($adminName); ?></p>

        <div class="menu-grid">
            <a href="Book_Management_UI.php" class="menu-item">
                <div class="icon">📚</div>
                <span>Books</span>
            </a>

            <a href="Loan_UI_.php" class="menu-item">
                <div class="icon">📑</div>
                <span>Loans</span>
            </a>

            <a href="Member_Management_UI.php" class="menu-item">
                <div class="icon">👥</div>
                <span>Members</span>
            </a>

            <a href="Search_UI.php" class="menu-item">
                <div class="icon">🔍</div>
                <span>Search</span>
            </a>
        </div>

        <a href="?action=logout" class="logout-btn">Logout System</a>
    </div>
</body>
</html>