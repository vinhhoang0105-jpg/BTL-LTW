<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

$pageTitle = 'Quản lý nhân sự';
$activePage = 'users';
include 'layout/header.php';
include 'layout/sidebar.php';

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

$sql = "SELECT id, name, email, role, created_at FROM nguoidung ORDER BY id ASC";
$ket_qua = mysqli_query($ket_noi, $sql);
$totalUsers = $ket_qua ? mysqli_num_rows($ket_qua) : 0;
?>

<div class="page-wrapper">

    <div class="page-header">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <div class="page-header-icon icon-purple">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h1 class="page-title mb-0">Quản lý nhân sự</h1>
            </div>
            <p class="page-subtitle ms-1">Danh sách toàn bộ nhân sự và phân quyền trong hệ thống</p>
        </div>
    </div>

    <div class="content-card">
        <div class="content-card-header">
            <div class="content-card-title">
                <i class="bi bi-person-lines-fill me-2 text-muted"></i>Danh sách tài khoản (<?= $totalUsers ?>)
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center table-col-id">ID</th>
                        <th>Tên nhân viên</th>
                        <th>Email</th>
                        <th class="text-center table-col-role">Vai trò</th>
                        <th class="text-center table-col-date">Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($ket_qua && $totalUsers > 0) {
                        while($nv = mysqli_fetch_assoc($ket_qua)) {
                            $isAdmin = ($nv['role'] === 'admin');
                            $badgeClass = $isAdmin ? 'badge-role-admin' : 'badge-role-staff';
                            $roleName = $isAdmin ? 'Admin' : 'Staff (Sales)';
                            $roleIcon = $isAdmin ? 'bi-shield-lock-fill' : 'bi-person-badge-fill';

                            $nameParts = preg_split('/\s+/', trim($nv['name']));
                            $lastWord = end($nameParts);
                            $initial = mb_strtoupper(mb_substr($lastWord, 0, 1, 'UTF-8'), 'UTF-8');
                    ?>
                        <tr>
                            <td class="text-center text-muted fw-semibold">#<?= htmlspecialchars($nv['id']) ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="user-avatar-sm"><?= $initial ?: 'U' ?></span>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars($nv['name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted"><i class="bi bi-envelope me-1 text-secondary"></i><?= htmlspecialchars($nv['email']) ?></span>
                            </td>
                            <td class="text-center">
                                <span class="<?= $badgeClass ?>">
                                    <i class="bi <?= $roleIcon ?> me-1"></i><?= $roleName ?>
                                </span>
                            </td>
                            <td class="text-center text-muted small">
                                <i class="bi bi-calendar3 me-1 text-secondary"></i><?= date('d/m/Y', strtotime($nv['created_at'])) ?>
                            </td>
                        </tr>
                    <?php
                        }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Chưa có dữ liệu nhân sự</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php

if ($ket_noi) {
    mysqli_close($ket_noi);
}
include 'layout/footer.php';
?>
