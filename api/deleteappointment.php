<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo 'Bạn chưa đăng nhập!';
    exit;
}

$role    = $_SESSION['role'];
$user_id = (int)$_SESSION['user_id'];
$id      = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    echo 'ID lịch hẹn không hợp lệ!';
    exit;
}

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

// Nhân viên chỉ được xóa lịch hẹn do chính mình tạo/phụ trách
$where = $role === 'admin' ? "id = $id" : "id = $id AND assigned_to = $user_id";
$ket_qua = mysqli_query($ket_noi, "DELETE FROM lichhen WHERE $where");

if (!$ket_qua || mysqli_affected_rows($ket_noi) === 0) {
    echo $ket_qua ? 'Bạn không có quyền xóa lịch hẹn này!' : 'Lỗi: ' . mysqli_error($ket_noi);
    exit;
}

echo 'success';

mysqli_close($ket_noi);
?>
