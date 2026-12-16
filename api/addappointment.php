<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo 'Bạn chưa đăng nhập!';
    exit;
}

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');

if (!$ket_noi) {
    echo "Lỗi kết nối database: " . mysqli_connect_error();
    exit;
}
mysqli_set_charset($ket_noi, 'utf8mb4');

$customer_id = isset($_POST['customer_id']) ? (int)$_POST['customer_id'] : 0;
$assigned_to = (int)$_SESSION['user_id'];
$title       = isset($_POST['title']) ? mysqli_real_escape_string($ket_noi, trim($_POST['title'])) : '';
$starts_at   = isset($_POST['starts_at']) ? mysqli_real_escape_string($ket_noi, $_POST['starts_at']) : '';
$ends_at     = !empty($_POST['ends_at']) ? "'" . mysqli_real_escape_string($ket_noi, $_POST['ends_at']) . "'" : "NULL";
$type        = isset($_POST['type']) ? mysqli_real_escape_string($ket_noi, $_POST['type']) : 'Meeting';
$notes       = isset($_POST['notes']) ? mysqli_real_escape_string($ket_noi, trim($_POST['notes'])) : '';
$status      = 'Scheduled';

if (empty($title) || empty($starts_at)) {
    echo "Vui lòng nhập đầy đủ tiêu đề và thời gian!";
    exit;
}

$sql = "INSERT INTO lichhen (customer_id, assigned_to, title, type, starts_at, ends_at, status, notes, created_at)
        VALUES ($customer_id, $assigned_to, '$title', '$type', '$starts_at', $ends_at, '$status', '$notes', NOW())";

$ket_qua = mysqli_query($ket_noi, $sql);

if ($ket_qua) {
    echo "success";
} else {
    echo "Lỗi: " . mysqli_error($ket_noi);
}
mysqli_close($ket_noi);
?>
