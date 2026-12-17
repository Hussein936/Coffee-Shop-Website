<?php

// تحميل ملف Dir الذي يحتوي على ثوابت مسارات الملفات داخل المشروع
require_once dirname(__DIR__) . '/core/constants/Dir.php';

// الحصول على قيمة page من URL، والصفحة الافتراضية هي home
$page = $_GET['page'] ?? 'home';

// تحديد الصفحة المطلوبة
switch ($page) {

    // الصفحة الرئيسية
    case 'home':

        // تحميل HomeController
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

        // إنشاء Object من HomeController
        $controller = new HomeController();

        // عرض الصفحة الرئيسية
        $controller->index();

        break;

    // صفحة تسجيل الدخول
    case 'login':

        // تحديد مسار ملف View الخاص بالـ Login
        $content = dirname(__DIR__) . Dir::LOGIN;

        // تحميل Main Layout
        require dirname(__DIR__) . Dir::MAIN_LAYOUT;

        break;

    // صفحة إنشاء حساب جديد
    case 'signup':

        // تحديد مسار ملف View الخاص بالـ Signup
        $content = dirname(__DIR__) . Dir::SIGNUP;

        // تحميل Main Layout
        require dirname(__DIR__) . Dir::MAIN_LAYOUT;

        break;

    // صفحة الحجز
    case 'reservation':

        // تحميل ReservationController
        require_once dirname(__DIR__) . Dir::RESERVATION_CONTROLLER;

        // إنشاء Object من ReservationController
        $controller = new ReservationController();

        // عرض صفحة الحجز
        $controller->index();

        break;

    // صفحة الـ Cart
    case 'cart':

        // تحميل CartController
        require_once dirname(__DIR__) . Dir::CART_CONTROLLER;

        // إنشاء Object من CartController
        $controller = new CartController();

        // عرض صفحة الـ Cart أو معالجة الطلب
        $controller->index();

        break;

    // في حالة إدخال Page غير موجودة
    default:

        // تحميل HomeController كصفحة افتراضية
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

        // إنشاء Object من HomeController
        $controller = new HomeController();

        // عرض الصفحة الرئيسية
        $controller->index();

        break;
}
?>