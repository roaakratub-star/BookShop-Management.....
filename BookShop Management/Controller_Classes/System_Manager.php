<?php
namespace Controller_Classes;

class System_Manager {
    public function addRecord($conn, $table, $data) {
        if ($table == 'books') {
            $sql = "INSERT INTO books (title, author, isbn) VALUES (?, ?, ?)";
            return $conn->prepare($sql)->execute([$data['title'], $data['author'], $data['isbn']]);
        }
        return false;
    }

    public function modifyRecord($conn, $id, $status) {
        $sql = "UPDATE books SET status = ? WHERE book_id = ?";
        return $conn->prepare($sql)->execute([$status, $id]);
    }

    public function lendBook($conn, $bookID, $memberID) {
        $sql = "INSERT INTO loans (book_id, member_id, loan_date) VALUES (?, ?, CURRENT_DATE)";
        return $conn->prepare($sql)->execute([$bookID, $memberID]);
    }
}
?>