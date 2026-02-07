<?php
namespace Entity_classes;

// استدعاء الملفات المرتبطة من نفس المجلد مباشرة
require_once(realpath(dirname(__FILE__)) . '/FindRecord.php');
require_once(realpath(dirname(__FILE__)) . '/Book.php');

// استخدام الكلاسات من نفس الـ namespace
use Entity_classes\FindRecord;
use Entity_classes\Book;

/**
 * @access public
 * @author VICTUS
 * @package Entity_classes
 */
class Loan_Record {
    private $_loanID;
    private $_borrowDate;
    private $_dueDate;

    /**
     * ربط السجل بكلاس الغرامة (FindRecord)
     * @var \Entity_classes\FindRecord
     */
    public $_unnamed_FindRecord_;

    /**
     * ربط السجل بكتاب معين (Book)
     * @var \Entity_classes\Book
     */
    public $_unnamed_Book_;

    /**
     * دالة للتحقق مما إذا كان هناك تأخير في الإرجاع
     * @access public
     * @return bool
     */
    public function IsLate() {
        $today = date("Y-m-d");
        // إذا كان تاريخ اليوم أكبر من تاريخ الاستحقاق، إذن هناك تأخير
        return (strtotime($today) > strtotime($this->_dueDate));
    }

    /**
     * دالة لجلب تفاصيل الغرامة في حال التأخير
     * @access public
     */
    public function getPenalty() {
        if ($this->IsLate()) {
            return "Attention: This loan is late. Please check FindRecord for penalty calculation.";
        }
        return "No penalty. The book is within the return period.";
    }

    /**
     * دالة لتعيين بيانات الإعارة
     */
    public function setLoanDetails($id, $borrowDate, $dueDate) {
        $this->_loanID = $id;
        $this->_borrowDate = $borrowDate;
        $this->_dueDate = $dueDate;
    }
}
?>