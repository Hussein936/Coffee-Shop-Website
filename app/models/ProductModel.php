<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::DATABASE;

class ProductModel
{
 private $db;

 public function __construct()
 {
  $this->db = Database::connect();
 }

 public function getAll()
 {
  $query = "SELECT * FROM product";

  $result = mysqli_query($this->db, $query);

  if (!$result) {
   die("Query Failed: " . mysqli_error($this->db));
  }

  return mysqli_fetch_all($result, MYSQLI_ASSOC);
 }

 // Adds one product. If the image is already in the table, nothing changes. (the function that will get repeated over time)
 public function addProduct($name, $price, $description, $imageName)
 {
  $query = "INSERT INTO product (name, price, description, image_name)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE image_name = image_name";

  $stmt = mysqli_prepare($this->db, $query);
  if (!$stmt) {
   die("Query Failed: " . mysqli_error($this->db));
  }

  mysqli_stmt_bind_param($stmt, "siss", $name, $price, $description, $imageName);

  if (!mysqli_stmt_execute($stmt)) {
   die("Insert Failed: " . mysqli_stmt_error($stmt));
  }

  mysqli_stmt_close($stmt);
 }

 // Adds one product for every image file in $directory, in the order scandir() lists them (alphabetical, like ls).
 // $details: optional, keyed by file name, e.g. ['tea.png' => ['name' => 'Tea', 'price' => 300, 'description' => '...']]
 // $skip: file names that are not products (logo, background, ...)
 public function addProductsFromImageDirectory($directory, $details = [], $skip = [])
 {
  foreach (scandir($directory) as $file) {
   if (!is_file($directory . '/' . $file)) {
    continue;
   }
   if (!preg_match('/\.(png|jpe?g|gif|webp)$/i', $file) || in_array($file, $skip, true)) {
    continue;
   }

   $info = $details[$file] ?? [];
   $name = $info['name'] ?? pathinfo($file, PATHINFO_FILENAME);
   $price = $info['price'] ?? 0;
   $description = $info['description'] ?? null;

   $this->addProduct($name, $price, $description, $file);
  }
 }
  // Adds the portfolio products. (use addProduct repeatedly)
 public function seedPortfolioProducts()
 {
  $products = [
   ['name' => 'Chocolate Cake', 'price' => 100, 'description' => "A cake flavored with chocolate and vanilla. We are sure it will be your favorite!", 'image_name' => 'folio01.jpg'],
   ['name' => 'Rose Cake', 'price' => 120, 'description' => "Going on a date? Take this and you will thank us later!", 'image_name' => 'folio02.jpg'],
   ['name' => 'Cookies', 'price' => 150, 'description' => "Who doesn't love some delicious cookies with warm milk!", 'image_name' => 'folio03.jpg'],
   ['name' => 'Green Tea', 'price' => 30, 'description' => "Ready for the best green tea you will ever have!", 'image_name' => 'folio04.jpg'],
   ['name' => 'Nescafé', 'price' => 40, 'description' => "Make Your Day Tastier with one cup of Nescafé!", 'image_name' => 'folio05.jpg'],
   ['name' => 'Cappuccino', 'price' => 50, 'description' => "A light, foamy cappuccino is a beloved drink for many coffee enthusiasts!", 'image_name' => 'folio06.jpg'],
  ];

// Delete the old rows for these images, so they don't stack up on every reload.
  $query = "DELETE FROM product WHERE image_name = ?";
  $stmt = mysqli_prepare($this->db, $query);
  if (!$stmt) {
   die("Query Failed: " . mysqli_error($this->db));
  }

  foreach ($products as $p) {
   mysqli_stmt_bind_param($stmt, "s", $p['image_name']);
   if (!mysqli_stmt_execute($stmt)) {
    die("Delete Failed: " . mysqli_stmt_error($stmt));
   }
  }
  mysqli_stmt_close($stmt);

  // Insert them again
  foreach ($products as $p) {
   $this->addProduct($p['name'], $p['price'], $p['description'], $p['image_name']);
  }
}
}
