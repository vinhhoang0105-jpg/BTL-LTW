<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$role = $_SESSION['role'];
$user_id = (int)$_SESSION['user_id'];
$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

$keyword = trim($_GET['keyword'] ?? '');

$keyword_condition = '';
if ($keyword !== '') {
    $keyword_condition = " AND (
        khachhang.name LIKE '%$keyword%'
        OR khachhang.phone LIKE '%$keyword%'
        OR khachhang.email LIKE '%$keyword%'
        OR khachhang.address LIKE '%$keyword%'
    )";
}

if ($role === 'admin') {
    $sql = "SELECT *
            FROM khachhang
            WHERE deleted_at IS NULL
              $keyword_condition
            ORDER BY id DESC";
} else {
    $sql = "SELECT DISTINCT khachhang.*
            FROM khachhang
            LEFT JOIN cohoi ON khachhang.id = cohoi.customer_id
            LEFT JOIN lichhen ON khachhang.id = lichhen.customer_id
            WHERE khachhang.deleted_at IS NULL
              AND (cohoi.assigned_to = $user_id OR lichhen.assigned_to = $user_id OR khachhang.assigned_to = $user_id)
              $keyword_condition
            ORDER BY khachhang.id DESC";
}

$ket_qua = mysqli_query($ket_noi, $sql);
$customers = [];

while ($row = mysqli_fetch_assoc($ket_qua)) {
    $customers[] = $row;
}

mysqli_close($ket_noi);

echo json_encode([
    'total' => count($customers),
    'customers' => $customers
], JSON_UNESCAPED_UNICODE);
?>