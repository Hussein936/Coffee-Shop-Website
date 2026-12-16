<?php

require_once dirname(__DIR__) . '/core/constants/Dir.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

        $controller = new HomeController();
        $controller->index();
        break;

    case 'login':
        $content = dirname(__DIR__) . Dir::LOGIN;
        require dirname(__DIR__) . Dir::MAIN_LAYOUT;
        break;
    case 'signup':
        $content = dirname(__DIR__) .Dir::SIGNUP ;
        require dirname(__DIR__) . Dir::MAIN_LAYOUT;
     break;
    default:
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

        $controller = new HomeController();
        $controller->index();
        break;
}