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

    // Saves the customer, or updates the saved one with the same email. Returns the customer id.
    public function save($name, $phone, $email, $table)
    {
        // LAST_INSERT_ID(id) makes mysqli_insert_id() return the id of an existing customer too
        $query = "INSERT INTO customer (name, phone_number, email, table_reserved)
                  VALUES (?, ?, ?, ?)
                  ON DUPLICATE KEY UPDATE
                      name = VALUES(name),
                      phone_number = VALUES(phone_number),
                      table_reserved = VALUES(table_reserved),
                      id = LAST_INSERT_ID(id)";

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
