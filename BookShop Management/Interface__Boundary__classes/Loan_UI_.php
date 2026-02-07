<?php
namespace Interface__Boundary__classes;

$root = dirname(__DIR__); 
require_once $root . '/db.php'; 

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// --- 1. تنفيذ عملية الإعارة ---
if (isset($_POST['borrow_btn'])) {
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $due_date = $_POST['due_date'];
    $issue_date = date('Y-m-d');

    $b_check = mysqli_query($conn, "SELECT status FROM books WHERE book_id = '$book_id' AND status = 'AVAILABLE'");
    
    if (mysqli_num_rows($b_check) > 0) {
        mysqli_query($conn, "UPDATE books SET status = 'BORROWED' WHERE book_id = '$book_id'");
        $sql = "INSERT INTO loans (book_id, member_id, issue_date, due_date, status) 
                VALUES ('$book_id', '$member_id', '$issue_date', '$due_date', 'Active')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Loan Created Successfully!'); window.location.href='Loan_UI_.php';</script>";
        }
    } else {
        echo "<script>alert('Error: Book not available or ID incorrect.');</script>";
    }
}

// --- 2. تنفيذ عملية الإرجاع مع حساب الغرامة ---
if (isset($_POST['return_btn'])) {
    $loanID = $_POST['loan_id'];
    $res = mysqli_query($conn, "SELECT book_id, due_date FROM loans WHERE id = '$loanID'");
    
    if ($loan = mysqli_fetch_assoc($res)) {
        $bid = $loan['book_id'];
        $dueDate = $loan['due_date'];
        $today = strtotime(date('Y-m-d'));
        $due = strtotime($dueDate);
        
        $message = "Book Returned Successfully!";
        if ($today > $due) {
            $daysLate = floor(($today - $due) / (60 * 60 * 24));
            $fine = $daysLate * 5;
            $message = "Book Returned LATE!\\nDays Late: $daysLate\\nTotal Fine: $fine SAR";
        }

        mysqli_query($conn, "UPDATE books SET status = 'AVAILABLE' WHERE book_id = '$bid'");
        mysqli_query($conn, "DELETE FROM loans WHERE id = '$loanID'");
        echo "<script>alert('$message'); window.location.href='Loan_UI_.php';</script>";
    }
}

// --- 3. جلب البيانات للعرض ---
$query = "SELECT l.id, b.title, m.member_name, l.issue_date, l.due_date, l.status 
          FROM loans l 
          JOIN books b ON l.book_id = b.book_id 
          JOIN members m ON l.member_id = m.id";
$loansList = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loan Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: url("../background.jpg") no-repeat center center fixed; background-size: cover; min-height: 100vh; display: flex; justify-content: center; align-items: flex-start; padding: 40px 20px; position: relative; }
        body::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.6); z-index: 1; }
        .main-wrapper { position: relative; z-index: 2; display: flex; flex-direction: column; gap: 30px; width: 100%; max-width: 1100px; }
        .glass-panel { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px); border-radius: 30px; padding: 30px; border: 1px solid rgba(255, 255, 255, 0.2); color: white; }
        .back-btn { color: #f3e5ab; text-decoration: none; font-weight: 600; display: inline-block; margin-bottom: 10px; }
        .borrow-form { display: flex; gap: 10px; justify-content: center; margin-top: 15px; }
        .borrow-form input { padding: 12px; border-radius: 10px; border: none; width: 180px; }
        .btn-issue { background: #8b4513; color: white; border: none; padding: 12px 30px; border-radius: 10px; cursor: pointer; font-weight: 600; }
        .table-container { background: white; color: #333; border-radius: 20px; overflow: hidden; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #8b4513; color: white; padding: 15px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .btn-return { background: #27ae60; color: white; border: none; padding: 7px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .fine-badge { background: #ffebee; color: #c62828; padding: 4px 8px; border-radius: 5px; font-weight: bold; font-size: 13px; }
        .no-fine { color: #2e7d32; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <a href="Dashboard_UI.php" class="back-btn">← Back to Dashboard</a>

        <div class="glass-panel">
            <h2 style="text-align: center;">🆕 New Loan Request</h2>
            <form class="borrow-form" method="POST">
                <input type="number" name="book_id" placeholder="Book ID" required>
                <input type="number" name="member_id" placeholder="Member ID" required>
                <input type="date" name="due_date" required>
                <button name="borrow_btn" class="btn-issue">Issue Loan</button>
            </form>
        </div>

        <div class="glass-panel">
            <h2 style="text-align: center; margin-bottom: 20px;">📑 Loan Registry</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Book Title</th>
                            <th>Member</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Fine Status</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($loansList && mysqli_num_rows($loansList) > 0): ?>
                            <?php while($loan = mysqli_fetch_assoc($loansList)): 
                                // حساب الغرامة للعرض الفوري
                                $today = strtotime(date('Y-m-d'));
                                $due = strtotime($loan['due_date']);
                                $fine = 0;
                                if ($today > $due) {
                                    $days = floor(($today - $due) / (60 * 60 * 24));
                                    $fine = $days * 5;
                                }
                            ?>
                            <tr>
                                <td>#<?php echo $loan['id']; ?></td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($loan['title']); ?></td>
                                <td><?php echo htmlspecialchars($loan['member_name']); ?></td>
                                <td><?php echo $loan['issue_date']; ?></td>
                                <td><?php echo $loan['due_date']; ?></td>
                                <td>
                                    <?php if($fine > 0): ?>
                                        <span class="fine-badge"><?php echo $fine; ?> SAR (Late)</span>
                                    <?php else: ?>
                                        <span class="no-fine">No Fine</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center;">
                                    <form method="POST">
                                        <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                                        <button name="return_btn" class="btn-return">Return Book</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align:center; padding: 20px;">No active loans found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>