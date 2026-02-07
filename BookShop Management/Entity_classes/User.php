<?php
namespace Entity_classes;

/**
 * وظيفة الملف: تمثيل بيانات المستخدم (الآدمين) برمجياً
 * مطابق لجدول users في قاعدة البيانات
 */
class User {
    // الخصائص مطابقة تماماً لأسماء الأعمدة في صورتك
    private $_userID;   // مطابق لـ user_id
    private $_userName; // مطابق لـ userName
    private $_password; // مطابق لـ password

    /**
     * دالة تعيين بيانات المستخدم القادمة من الاستعلام
     */
    public function setUserData($id, $username, $password) {
        $this->_userID = $id;
        $this->_userName = $username;
        $this->_password = $password;
    }

    // دوال جلب البيانات (Getters) لاستخدامها في النظام
    public function getUserID() { return $this->_userID; }
    public function getUserName() { return $this->_userName; }

    /**
     * دالة التحقق من صلاحيات الدخول
     */
    public function validateLogin($inputPassword) {
        return ($this->_password === $inputPassword);
    }
}
?>