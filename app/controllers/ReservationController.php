<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';
require_once dirname(__DIR__, 2) . Dir::PRODUCTMODEL;

class ReservationController
{
    public function index()
    {
        // The page must still open when there are no products (or no product table yet)
        try {
            $productModel = new ProductModel();
            $products = $productModel->getAll();
        } catch (Exception $e) {
            $products = [];
        }

        require_once dirname(__DIR__, 2) . Dir::RESERVATION;
    }
}
