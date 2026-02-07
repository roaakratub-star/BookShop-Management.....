<?php
namespace Interface__Boundary__classes;

// 1. استدعاء ملف الاتصال بقاعدة البيانات (المحدث ليعمل بنظام mysqli)
$root = dirname(__DIR__); 
require_once $root . '/db.php'; 

// إدارة الجلسة لحماية الصفحة من الدخول غير المصرح به
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['username'])) { header("Location: ../index.php"); exit(); }

/**
 * كلاس واجهة البحث (Search Boundary Class)
 * وظيفته: استقبال كلمات البحث من المستخدم وعرض النتائج من قاعدة البيانات
 */
if (!class_exists(__NAMESPACE__ . '\Search_UI')) {
    class Search_UI {
        
        /**
         * دالة معالجة زر البحث
         * @param string $query الكلمة التي كتبها المستخدم
         * @param string $filter نوع البحث (عنوان، مؤلف، عضو)
         */
        public function SearchBtn($query, $filter) {
            global $conn; // استخدام اتصال mysqli المعرف في db.php
            
            // تنظيف المدخلات لمنع هجمات SQL Injection
            $safeQuery = mysqli_real_escape_string($conn, $query);

            if (empty($safeQuery)) {
                return "<p style='color:#ff6b6b;'>Please enter a search term.</p>";
            }

            // --- منطق بناء الاستعلام بناءً على الفلتر المختار ---
            if ($filter == "Member") {
                // البحث في جدول members حسب عمود member_name
                $sql = "SELECT id, member_name, national_id, email FROM members WHERE member_name LIKE '%$safeQuery%'";
                $headers = ["ID", "Name", "National ID", "Email"];
            } else {
                // البحث في جدول books حسب الأعمدة المختارة (Title, Author, ISBN)
                $column = strtolower($filter); 
                $sql = "SELECT book_id, title, author, isbn, status FROM books WHERE $column LIKE '%$safeQuery%'";
                $headers = ["ID", "Title", "Author", "ISBN", "Status"];
            }

            $result = mysqli_query($conn, $sql);

            // --- بناء جدول النتائج بتنسيق HTML ---
            if ($result && mysqli_num_rows($result) > 0) {
                $html = "<div style='overflow-x:auto; margin-top:20px;'>";
                $html .= "<table style='width:100%; background:white; color:#333; border-radius:15px; border-collapse:collapse; overflow:hidden;'>";
                $html .= "<tr style='background:#8b4513; color:white;'>";
                foreach($headers as $h) { $html .= "<th style='padding:15px; text-align:left;'>$h</th>"; }
                $html .= "</tr>";

                while($row = mysqli_fetch_assoc($result)) {
                    $html .= "<tr style='border-bottom:1px solid #eee;'>";
                    foreach($row as $value) {
                        // استخدام htmlspecialchars لحماية البيانات المعروضة
                        $html .= "<td style='padding:12px;'>" . htmlspecialchars($value) . "</td>";
                    }
                    $html .= "</tr>";
                }
                $html .= "</table></div>";
                return $html;
            } else {
                return "<p style='color:#f3e5ab; margin-top:20px; font-weight:bold;'>❌ No results found for '$query' in $filter.</p>";
            }
        }
    }
}

// معالجة البيانات عند إرسال الفورم (POST)
$searchResult = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $ui = new Search_UI();
    // تمرير قيم المدخلات (query و filter) للدالة
    $searchResult = $ui->SearchBtn($_POST['query'], $_POST['filter']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search System | Library DB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: url("../background.jpg") no-repeat center center fixed;
            background-size: cover; min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
            position: relative; padding: 20px;
        }
        body::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 1; }
        
        .container {
            position: relative; z-index: 2; background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px); padding: 50px 40px; border-radius: 30px;
            width: 95%; max-width: 1000px; /* توسيع الحاوية قليلاً */
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5); color: white;
        }

        /* إصلاح العنوان ليصبح في المنتصف تماماً */
        h1 { 
            text-align: center; 
            display: block; 
            width: 100%; 
            margin-bottom: 30px; 
            font-size: 32px; 
        }

        /* جعل صندوق البحث يمتد بعرض الصفحة */
        .search-box { 
            background: rgba(255,255,255,0.95); 
            padding: 25px; 
            border-radius: 20px; 
            display: flex; 
            gap: 15px; 
            justify-content: center; 
            width: 100%; /* ضمان التمدد الكامل داخل الحاوية */
        }

        /* توسيع مدخل النص */
        input[type="text"] { 
            padding: 12px 20px; 
            border-radius: 10px; 
            border: 1px solid #ddd; 
            flex: 2; /* إعطاء مساحة أكبر للكتابة */
            color: #333; 
            font-size: 16px;
        }

        select { 
            padding: 12px; 
            border-radius: 10px; 
            border: 1px solid #ddd; 
            background: white; 
            color: #333; 
            flex: 0.5; 
        }

        .search-btn { 
            background: #8b4513; 
            color: white; 
            border: none; 
            padding: 12px 25px; 
            border-radius: 10px; 
            cursor: pointer; 
            font-weight: 600; 
            flex: 0.5;
            transition: 0.3s;
        }
        
        .search-btn:hover { background: #5d2e0d; }

        .back-btn { 
            color: #f3e5ab; 
            text-decoration: none; 
            margin-bottom: 20px; 
            display: inline-block; 
            font-weight: 600;
        }

        .results { width: 100%; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div style="text-align: left; width: 100%;">
            <a href="Dashboard_UI.php" class="back-btn">← Back to Dashboard</a>
        </div>

        <h1>🔍 Library Search System</h1>
        
        <form method="POST" class="search-box">
            <input type="text" name="query" placeholder="Search books or members..." required>
            <select name="filter">
                <option value="Title">By Title</option>
                <option value="Author">By Author</option>
                <option value="ISBN">By ISBN</option>
                <option value="Member">By Member Name</option>
            </select>
            <button type="submit" name="search" class="search-btn">Search Now</button>
        </form>

        <div class="results">
            <?= $searchResult ?>
        </div>
    </div>
</body>
</html>