<?php

// تحميل ملف Dir الذي يحتوي على ثوابت مسارات الملفات داخل المشروع
require_once dirname(__DIR__) . '/core/constants/Dir.php';

// الحصول على قيمة page من URL
// إذا لم يتم إرسال page، يتم تحديد home كصفحة افتراضية
$page = $_GET['page'] ?? 'home';

// استخدام switch لتحديد الصفحة التي سيتم عرضها بناءً على قيمة page
switch ($page) {

    // في حالة طلب الصفحة الرئيسية
    case 'home':

        // تحميل HomeController المسؤول عن التعامل مع الصفحة الرئيسية
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

        // إنشاء Object من HomeController
        $controller = new HomeController();

        // استدعاء index() لتنفيذ الوظيفة الخاصة بعرض الصفحة الرئيسية
        $controller->index();

        // إنهاء الحالة الحالية داخل switch
        break;

    // في حالة طلب صفحة تسجيل الدخول
    case 'login':

        // تحديد المسار الكامل لملف View الخاص بصفحة تسجيل الدخول
        $content = dirname(__DIR__) . Dir::LOGIN;

        // تحميل Main Layout لعرض الصفحة داخل التصميم العام للموقع
        require dirname(__DIR__) . Dir::MAIN_LAYOUT;

        // إنهاء الحالة الحالية
        break;

    // في حالة طلب صفحة إنشاء حساب جديد
    case 'signup':

        // تحديد المسار الكامل لملف View الخاص بصفحة إنشاء الحساب
        $content = dirname(__DIR__) . Dir::SIGNUP;

        // تحميل Main Layout لعرض صفحة إنشاء الحساب داخل التصميم العام
        require dirname(__DIR__) . Dir::MAIN_LAYOUT;

        // إنهاء الحالة الحالية
        break;

    // في حالة إدخال قيمة page غير معروفة
    default:

        // تحميل HomeController كصفحة افتراضية
        require_once dirname(__DIR__) . Dir::HOME_CONTROLLER;

        // إنشاء Object من HomeController
        $controller = new HomeController();

        // عرض الصفحة الرئيسية
        $controller->index();

        // إنهاء الحالة الافتراضية
        break;
}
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
