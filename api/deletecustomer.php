<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo 'Bạn chưa đăng nhập!';
    exit;
}

$role    = $_SESSION['role'];
$user_id = (int)$_SESSION['user_id'];
$id      = (int)$_POST['id'];

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

// Nhân viên chỉ được xóa KH mà mình được phân công
if ($role !== 'admin') {
    $check = mysqli_query($ket_noi,
        "SELECT k.id FROM khachhang k
         LEFT JOIN cohoi c ON k.id = c.customer_id
         LEFT JOIN lichhen l ON k.id = l.customer_id
         WHERE k.id = $id AND (c.assigned_to = $user_id OR l.assigned_to = $user_id OR k.assigned_to = $user_id)
         LIMIT 1"
    );
    if (!$check || mysqli_num_rows($check) === 0) {
        echo 'Bạn không có quyền xóa khách hàng này!';
        exit;
    }
}

$ket_qua = mysqli_query($ket_noi, "DELETE FROM khachhang WHERE id = $id");

echo $ket_qua ? 'success' : 'Lỗi: ' . mysqli_error($ket_noi);

mysqli_close($ket_noi);
?>
