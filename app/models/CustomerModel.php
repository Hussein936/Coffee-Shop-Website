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

 // Returns the customer with this email (including the password hash), or null
 public function findByEmail($email)
 {
  $stmt = mysqli_prepare($this->db, "SELECT id, name, email, password FROM customer WHERE email = ? LIMIT 1");
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);

  $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  mysqli_stmt_close($stmt);

  return $customer ? $customer : null;
 }

 // Saves a new customer. $passwordHash must come from password_hash(), never the plain password.
// Returns the new customer id. Throws mysqli_sql_exception if the email already exists (UNIQUE key).
public function create($name, $phone, $email, $passwordHash)
{
 $stmt = mysqli_prepare($this->db, "INSERT INTO customer (name, phone_number, email, password) VALUES (?, ?, ?, ?)");
 mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $passwordHash);
 mysqli_stmt_execute($stmt);

 $id = mysqli_insert_id($this->db);
 mysqli_stmt_close($stmt);

 return $id;
}
}
