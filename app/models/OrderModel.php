<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;
require_once dirname(__DIR__, 2) . Dir::CUSTOMERMODEL;

class OrderModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Saves the customer, the order and its items. Returns the new order id.
    // $items: [product id => quantity]
    public function place($name, $phone, $email, $table, $items)
    {
        $customerModel = new CustomerModel();

        // Everything is saved or nothing is: if one query fails, the others are undone
        mysqli_begin_transaction($this->db);

        try {
            $customerId = $customerModel->save($name, $phone, $email, $table);
            $orderId = $this->addOrder($customerId);
            $this->addItems($orderId, $items);
            $customerModel->setOrderId($customerId, $orderId);

            mysqli_commit($this->db);
        } catch (Throwable $e) {
            mysqli_rollback($this->db);
            throw $e;
        }

        return $orderId;
    }

    // Adds a row to the orders table and returns its id
    private function addOrder($customerId)
    {
        $query = "INSERT INTO orders (customer_id, order_date) VALUES (?, CURDATE())";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "i", $customerId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return mysqli_insert_id($this->db);
    }

    // Adds one order_item row for every product of the order
    private function addItems($orderId, $items)
    {
        $query = "INSERT INTO order_item (order_id, product_id, quantity) VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($this->db, $query);
        mysqli_stmt_bind_param($stmt, "iii", $orderId, $productId, $quantity);

        foreach ($items as $productId => $quantity) {
            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}
