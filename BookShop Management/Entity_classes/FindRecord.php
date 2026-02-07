<?php
namespace Entity_classes;

require_once(realpath(dirname(__FILE__)) . '/Loan_Record.php');
use Entity_classes\Loan_Record;

/**
 * FineRecord (Entity Class)
 * المسؤول عن سجلات الغرامات المالية في النظام
 */
class FindRecord {
    private $_fineID;
    private $_loanID;
    private $_amount;
    private $_paymentStatus; // إضافة حالة الدفع المطلوبة في التوثيق
    
    public $_unnamed_Loan_Record_;

    public function __construct($fineID, $loanID, Loan_Record $loan) {
        $this->_fineID = $fineID;
        $this->_loanID = $loanID;
        $this->_unnamed_Loan_Record_ = $loan;
        $this->_amount = 0.0;
        $this->_paymentStatus = "Unpaid"; // الحالة الافتراضية
    }

    /**
     * وظيفة الكلاس: حساب الغرامة بناءً على عدد الأيام
     */
    public function calculateFine($daysLate) {
        $ratePerDay = 0.50; 
        $this->_amount = $daysLate * $ratePerDay;
        return $this->_amount;
    }

    /**
     * دالة حفظ الغرامة في قاعدة البيانات
     * لضمان بقاء البيانات حتى بعد إغلاق النظام
     */
    public function saveFineToDB($conn) {
        $sql = "INSERT INTO fine_records (loan_id, amount, payment_status) 
                VALUES ('$this->_loanID', '$this->_amount', '$this->_paymentStatus')";
        return mysqli_query($conn, $sql);
    }

    public function markAsPaid() {
        $this->_paymentStatus = "Paid";
        return "Fine ID: " . $this->_fineID . " has been marked as PAID.";
    }

    // Getters
    public function getAmount() { return $this->_amount; }
    public function getFineID() { return $this->_fineID; }
    public function getStatus() { return $this->_paymentStatus; }
}
?>