<?php
namespace Controller_Classes;

class Auth_Controller {
    /**
     * التحقق من بيانات الدخول بنظام mysqli
     */
    public function veryfyCredentials($conn, $username, $password) {
        // 1. تجهيز الاستعلام (لحماية قاعدة البيانات)
        $sql = "SELECT * FROM users WHERE userName = ? AND password = ?";
        $stmt = mysqli_prepare($conn, $sql);
        
        // 2. ربط القيم (الاسم وكلمة المرور)
        mysqli_stmt_bind_param($stmt, "ss", $username, $password);
        
        // 3. تنفيذ الاستعلام
        mysqli_stmt_execute($stmt);
        
        // 4. جلب النتيجة
        $result = mysqli_stmt_get_result($stmt);
        
        // 5. التحقق إذا كان هناك مستخدم مطابق
        if ($user = mysqli_fetch_assoc($result)) {
            return $user; // يعيد بيانات المستخدم في حال النجاح
        }
        
        return false; // فشل تسجيل الدخول
    }
}
?>