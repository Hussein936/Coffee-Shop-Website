<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::PRODUCTMODEL;
require_once dirname(__DIR__, 2) . Dir::FEEDBACKMODEL;

// var_dump(file_exists(dirname(__DIR__, 2) . Dir::HOME));
class HomeController
{
    public function index()
    {

        $errors = [];
        $feedbackSubmitted = false;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $message = $_POST['message'] ?? '';

            if (empty(trim($name))) {
                $errors[] = "Name is required ";

            }
            if (empty(trim($email))) {
                $errors[] = "Email is required ";

            }
            if (empty(trim($message))) {
                $errors[] = "Message is required ";

            }
            if (!empty(trim($email)) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid format Email ";

            }
            if (empty($errors)) {

                $feedbackModel = new FeedbackModel();

                if ($feedbackModel->save($name, $email, $message)) {
                    $feedbackSubmitted = true;
                } else {
                    $errors[] = "Something went wrong. Please try again.";
                }

            }


        }


        // Create Product Model
        $productModel = new ProductModel();

        // Seed the portfolio products (safe to run repeatedly)
        $productModel->seedPortfolioProducts();
        // Get all products from database
        $products = $productModel->getAll();

        //  var_dump(isset($products));
        // Load View
        $content = dirname(__DIR__, 2) . Dir::HOME;
        require_once dirname(__DIR__, 2) . Dir::MAIN_LAYOUT;
    }
}
