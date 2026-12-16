<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::PRODUCTMODEL;

// var_dump(file_exists(dirname(__DIR__, 2) . Dir::HOME));
class HomeController 
{
 public function index(){
 // Create Product Model
 $productModel = new ProductModel();

// Seed the portfolio products (safe to run repeatedly)
 $productModel->seedPortfolioProducts();
 // Get all products from database
 $products = $productModel->getAll();

 var_dump(isset($products));
 // Load View
 $content = dirname(__DIR__, 2) . Dir::HOME;

 require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
 }
}
