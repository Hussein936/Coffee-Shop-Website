<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;

class CustomerModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function emailExists($email)
    {
        return $this->exists('email', $email);
    }

    public function phoneExists($phone)
    {
        return $this->exists('phone_number', $phone);
    }

    public function tableExists($table)
    {
        return $this->exists('table_reserved', $table);
    }

    // True if a saved customer already has this value (only called with fixed column names)
    private function exists($column, $value)
    {
        $query = "SELECT 1 FROM customer WHERE $column = ? LIMIT 1";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "s", $value);
        mysqli_stmt_execute($stmt);
        $found = mysqli_stmt_get_result($stmt)->num_rows > 0;
        mysqli_stmt_close($stmt);

        return $found;
    }

    // Saves a new customer and returns the customer id
    public function save($name, $phone, $email, $table)
    {
        $query = "INSERT INTO customer (name, phone_number, email, table_reserved)
                  VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "sssi", $name, $phone, $email, $table);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return mysqli_insert_id($this->db);
    }

    // Links the customer to the order that was just processed
    public function setOrderId($customerId, $orderId)
    {
        $query = "UPDATE customer SET order_id = ? WHERE id = ?";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "ii", $orderId, $customerId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
