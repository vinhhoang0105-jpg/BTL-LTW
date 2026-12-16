<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = isset($pageTitle) ? $pageTitle : 'Quản lý khách hàng';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="assets/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
    <script src="assets/vendor/jquery/jquery-3.7.1.min.js"></script>
</head>
<body class="<?= (isset($activePage) && $activePage == 'appointments') ? 'page-calendar' : '' ?>">

<?php if (basename($_SERVER['PHP_SELF']) != 'login.php'): ?>
<div class="app-wrapper">
<?php endif; ?>
