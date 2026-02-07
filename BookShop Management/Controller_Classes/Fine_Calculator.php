<?php
namespace Controller_Classes;

// استدعاء ملف الـ Entity (FindRecord) ليتمكن الكنترولر من استخدامه
require_once(__DIR__ . '/../Entity_classes/FindRecord.php');
use Entity_classes\FindRecord;

class Fine_Calculator {
    private $_dailyRate = 5.0; // السعر اليومي للغرامة

    public function processReturn($conn, $loanID, $dueDate, $loanObject) {
        // 1. حساب مبلغ الغرامة
        $amount = $this->calculateTotalFine($dueDate);
        
        if ($amount > 0) {
            // 2. إذا وجد تأخير، ننشئ سجل غرامة جديد (Entity Object)
            $fineEntry = new FindRecord(uniqid(), $loanID, $loanObject);
            
            // 3. نستخدم دالة الحساب الموجودة في الـ Entity
            $fineEntry->calculateFine($this->getDaysLate($dueDate));
            
            // 4. حفظ الغرامة في قاعدة البيانات
            $fineEntry->saveFineToDB($conn);
            
            return "Book Returned with Fine: " . $amount . " $";
        }
        
        return "Book Returned Successfully (No Fine).";
    }

    public function calculateTotalFine($dueDate) {
        $days = $this->getDaysLate($dueDate);
        return ($days > 0) ? $days * $this->_dailyRate : 0;
    }

    private function getDaysLate($dueDate) {
        $diff = strtotime(date("Y-m-d")) - strtotime($dueDate);
        return floor($diff / (60 * 60 * 24));
    }

    public function checkDueDate($dueDate) {
        return (date("Y-m-d") > $dueDate) ? "Overdue" : "Valid";
    }
}
// --- كود المعالجة عند الضغط على الزر ---
if (isset($_POST['return_btn'])) {
    $calculator = new Fine_Calculator();
    $loanID = $_POST['loan_id'];
    
    // لنفرض أننا جلبنا تاريخ الاستحقاق من قاعدة البيانات
    // هنا نستخدم تاريخ افتراضي للتجربة (الموجود في صورتك)
    $dueDate = "2026-02-05"; 
    
    $fine = $calculator->calculateTotalFine($dueDate);

    if ($fine > 0) {
        echo "<script>alert('Book Returned. Fine Amount: " . $fine . " $'); window.location.href='../Interface__Boundary__classes/Loan_UI_.php';</script>";
    } else {
        echo "<script>alert('Book Returned Successfully with no fine.'); window.location.href='../Interface__Boundary__classes/Loan_UI_.php';</script>";
    }
}
?>