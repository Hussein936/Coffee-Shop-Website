<?php
require_once dirname(__DIR__, 2) . '/core/constants/Dir.php';

class ReservationController
{
    public function index()
    {
        // The products table and the cart will be added in the next tasks
        require_once dirname(__DIR__, 2) . Dir::RESERVATION;
    }
}
