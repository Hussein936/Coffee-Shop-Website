<?php
$isLoginPage = isset($_GET['page']) && $_GET['page'] === 'login';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coffee Shop</title>

    <link href="/Coffee-Shop-Website/public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Coffee-Shop-Website/public/assets/css/all.min.css" rel="stylesheet">
    <link href="/Coffee-Shop-Website/public/assets/css/animate-custom.css" rel="stylesheet">
    <link href="/Coffee-Shop-Website/public/assets/css/styles.css" rel="stylesheet">

    <?php if ($isLoginPage): ?>
        <link rel="stylesheet" href="/Coffee-Shop-Website/public/assets/css/login.css">


    <?php endif; ?>
</head>

<body>

    <?php if ($isLoginPage): ?>



        <div class="login-header">
            <img
                src="/Coffee-Shop-Website/public/assets/img/logo.png"
                width="221"
                height="46"
                alt="Coffee Shop home">

            <nav class="login-navbar">
                <a href="?page=home" class="back-home">← Back to Home</a>
            </nav>
        </div>

    <?php else: ?>

        <?php require_once __DIR__ . '/navbar.php'; ?>

    <?php endif; ?>

    <?php
    if (isset($content)) {
        require $content;
    }
    ?>

    <?php require_once __DIR__ . '/footer.php'; ?>

    <script src="/Coffee-Shop-Website/public/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/Coffee-Shop-Website/public/assets/js/custom-scripts.js"></script>

</body>

</html>