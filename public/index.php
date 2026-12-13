<?php
require_once dirname(__DIR__) . '/core/constants/Dir.php';

// The page comes from the url, e.g. index.php?page=reservation (home is the default)
$page = $_GET['page'] ?? 'home';

if ($page === 'reservation') {
    require_once dirname(__DIR__) . Dir::RESERVATION_CONTROLLER;
    $controller = new ReservationController();
} else {
    require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;
    $controller = new HomeController();
}

$controller->index();
?>
