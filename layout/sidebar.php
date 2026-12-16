<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$activePage = isset($activePage) ? $activePage : '';

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Khách';
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';

$role_name = ($user_role === 'admin') ? 'Quản trị viên' : 'Nhân viên';
$avatar_text = mb_substr($user_name, 0, 1, 'UTF-8');
?>

<?php if (basename($_SERVER['PHP_SELF']) != 'login.php' && basename($_SERVER['PHP_SELF']) != 'index.php'): ?>
<div class="app-sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-people-fill"></i>
        </div>
        <span class="sidebar-brand-name">Quản lý khách hàng</span>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-user-avatar"><?= $avatar_text ?></div>
        <div class="ms-2">
            <div class="sidebar-user-name"><?= $user_name ?></div>
            <div class="sidebar-user-role"><?= $role_name ?></div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-label">Menu chính</div>

        <a href="dashboard.php" class="sidebar-item <?= ($activePage == 'dashboard') ? 'active' : '' ?>">
            <i class="bi bi-house-door"></i> Tổng quan
        </a>
        <a href="customer_list.php" class="sidebar-item <?= ($activePage == 'customers') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Khách hàng
        </a>
        <a href="appointment.php" class="sidebar-item <?= ($activePage == 'appointments') ? 'active' : '' ?>">
            <i class="bi bi-calendar-event"></i> Lịch hẹn
        </a>
        <a href="opportunities.php" class="sidebar-item <?= ($activePage == 'opportunities' || $activePage == 'pipeline') ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i> Cơ hội bán hàng
        </a>

        <?php if ($user_role === 'admin'): ?>
            <a href="manager.php" class="sidebar-item <?= ($activePage == 'users') ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> Quản lý nhân sự
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">

        <a href="logout.php" class="sidebar-item btn-logout">
            <i class="bi bi-box-arrow-left"></i> Đăng xuất
        </a>
    </div>

</div>
<div class="main-content">
<?php endif; ?>
