<?php
$pageTitle = isset($pageTitle) ? $pageTitle : 'Quản lý khách hàng';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists('assets/css/style.css') ? filemtime('assets/css/style.css') : time() ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="<?= (isset($activePage) && $activePage == 'appointments') ? 'page-calendar' : '' ?>">

<?php if (basename($_SERVER['PHP_SELF']) != 'login.php'): ?>
<div class="app-wrapper">
<?php endif; ?>
