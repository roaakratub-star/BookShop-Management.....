<?php
namespace Entity_classes;

/**
 * وظيفة الملف: تمثيل بيانات الكتاب ككائن (Object)
 * لا يحتوي على أي وسوم HTML أو تكرار لوسم البداية
 */
class Book {
    private $_bookID;
    private $_title;
    private $_author;
    private $_isbn;
    private $_status;

    // دالة تعبئة بيانات الكتاب من قاعدة البيانات
    public function setBookData($id, $title, $author, $isbn, $status) {
        $this->_bookID = $id;
        $this->_title = $title;
        $this->_author = $author;
        $this->_isbn = $isbn;
        $this->_status = $status;
    }

    // دوال جلب البيانات لاستخدامها في واجهة المستخدم (UI)
    public function getID() { return $this->_bookID; }
    public function getTitle() { return $this->_title; }
    public function getAuthor() { return $this->_author; }
    public function getISBN() { return $this->_isbn; }
    public function getStatus() { return $this->_status; }

    /**
     * دالة اختيارية في حال أردتِ طباعة معلومات الكتاب كنص
     */
    public function getInfo() {
        return "Book ID: " . $this->_bookID . " | Title: " . $this->_title . " | Author: " . $this->_author;
    }
}
?>