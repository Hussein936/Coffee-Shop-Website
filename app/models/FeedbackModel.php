<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;

class FeedbackModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function save($name, $email, $message)
{
    $query = "INSERT INTO feedback (name, email, message)
              VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($this->db, $query);

    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);// ربط القيم بال placeholder ???

    $result = mysqli_stmt_execute($stmt); // عملية التنفيذ

    mysqli_stmt_close($stmt);      // اغلاق ال statement

    return $result;
}
}