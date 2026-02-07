<?php
namespace Interface__Boundary__classes;

// 1. تحديد المسارات الأساسية والاتصال بقاعدة البيانات
// Root path definition and database connection
$root = realpath(dirname(__FILE__) . '/../');
require_once $root . '/db.php'; // Connection object ($conn)
require_once $root . '/Controller_Classes/System_Manager.php'; // For INSERT logic
require_once $root . '/Controller_Classes/Report_Generator.php'; // For SELECT logic
require_once $root . '/Entity_classes/Book.php'; // Entity class for Book objects

use Controller_Classes\System_Manager;
use Controller_Classes\Report_Generator;
use Entity_classes\Book; 

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['username'])) { header("Location: ../index.php"); exit(); }

// --- 2. معالجة إضافة كتاب جديد (Controller Interaction) ---
// Processing "Add New Book" when the save button is clicked
if(isset($_POST['add_book_btn'])){
    $sm = new System_Manager(); // إنشاء كائن من الكنترولر المسؤول عن إدارة النظام
    
    // Prepare data array to be sent to the 'books' table in the database
    $data = [
        'title'  => $_POST['title'],
        'author' => $_POST['author'],
        'isbn'   => $_POST['isbn'], 
        'status' => 'Available' // Default status for new books
    ];
    
    // Call addRecord method from the controller to execute the SQL INSERT
    if($sm->addRecord($conn, 'books', $data)) {
        echo "<script>alert('Book added successfully to the database!'); window.location.href='Book_Management_UI.php';</script>";
    }
}

// 3. جلب قائمة الكتب الحالية لعرضها (Report Generation)
// Fetch current books from the database to display in the table
$report = new Report_Generator();
$booksData = $report->callectDate($conn, "books"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Management | Library System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Global Styles & Glassmorphism Effect */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: url("../background.jpg") no-repeat center center fixed;
            background-size: cover; min-height: 100vh;
            display: flex; flex-direction: column; align-items: center; padding: 20px; position: relative;
        }
        body::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(44, 34, 24, 0.5); z-index: 1; }
        
        .container {
            position: relative; z-index: 2; background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px); padding: 30px; border-radius: 30px;
            width: 95%; max-width: 1100px; border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5); margin-bottom: 20px;
        }
        
        h1, h2 { font-family: 'Playfair Display', serif; color: #fff; text-align: center; margin-bottom: 20px; }
        
        /* Add Book Form Styling */
        .add-form { display: flex; gap: 10px; margin-bottom: 30px; justify-content: center; flex-wrap: wrap; }
        .add-form input { padding: 12px; border-radius: 10px; border: none; width: 220px; outline: none; background: rgba(255,255,255,0.9); }
        
        .btn-save { 
            background: #8b4513; color: white; border: none; padding: 12px 25px; 
            border-radius: 10px; cursor: pointer; font-weight: 600; transition: 0.3s; 
        }
        .btn-save:hover { background: #a0522d; transform: scale(1.05); }

        .back-btn { display: inline-block; color: #f3e5ab; text-decoration: none; margin-bottom: 20px; font-size: 14px; transition: 0.3s; }
        .back-btn:hover { color: #fff; }

        /* Data Table Styling */
        .table-wrapper { background: rgba(255, 255, 255, 0.95); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #8b4513; color: white; padding: 15px; text-align: left; font-weight: 600; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #5d4037; }
        
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .available { background: #d4edda; color: #155724; }
        .borrowed { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <a href="Dashboard_UI.php" class="back-btn">← Back to Dashboard</a>

        <h2>📚 Register New Book</h2>
        <form class="add-form" method="POST">
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="text" name="author" placeholder="Author Name" required>
            <input type="text" name="isbn" placeholder="ISBN Number" required>
            <button name="add_book_btn" class="btn-save">Save to System</button>
        </form>

        <hr style="opacity: 0.2; margin-bottom: 30px;">

        <h1>📋 Library Inventory</h1>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($booksData)): ?>
                        <?php foreach($booksData as $row): ?>
                            <?php 
                                // استخدام الـ Entity لتحويل البيانات الخام من الداتا بيز إلى كائن برمجي منظم
                                $bookEntity = new Book();
                                $bookEntity->setBookData($row['book_id'], $row['title'], $row['author'], $row['isbn'], $row['status']);
                            ?>
                        <tr>
                            <td>#<?php echo $bookEntity->getID(); ?></td>
                            <td><strong><?php echo htmlspecialchars($bookEntity->getTitle()); ?></strong></td>
                            <td><?php echo htmlspecialchars($bookEntity->getAuthor()); ?></td>
                            <td><?php echo htmlspecialchars($bookEntity->getISBN()); ?></td>
                            <td>
                                <span class="status-badge <?php echo (strtolower($bookEntity->getStatus()) == 'available') ? 'available' : 'borrowed'; ?>">
                                    <?php echo $bookEntity->getStatus(); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 20px;">No books found in the library.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>