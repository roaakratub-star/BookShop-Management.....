<?php
namespace Controller_Classes;

class Report_Generator {
    /**
     * دالة جلب البيانات باستخدام mysqli
     */
    public function callectDate($conn, $table) {
        // 1. تنفيذ الاستعلام باستخدام mysqli
        $sql = "SELECT * FROM $table";
        $result = mysqli_query($conn, $sql);

        // 2. التحقق من نجاح الاستعلام
        if ($result) {
            // جلب كل البيانات وتحويلها إلى مصفوفة (Array)
            // هذه الدالة هي البديل المباشر لـ fetchAll في mysqli
            return mysqli_fetch_all($result, MYSQLI_ASSOC);
        }
        
        // في حال فشل الاستعلام أو كان الجدول فارغاً
        return [];
    }

    public function exportrPdf() {
        return "Exporting report to PDF...";
    }
}
?>