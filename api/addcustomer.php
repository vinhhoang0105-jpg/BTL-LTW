<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo 'Bạn chưa đăng nhập!';
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

$ho_ten    = $_POST['ho_ten'];
$sdt       = $_POST['sdt'];
$email     = $_POST['email'];
$dia_chi   = $_POST['dia_chi'];
$nkh       = $_POST['nkh'];
$cong_ty   = $_POST['cong_ty'];
$ngay_sinh = $_POST['ngay_sinh'];
$nguon     = $_POST['nguon'];

if (empty($ho_ten) || empty($sdt)) {
    echo "Vui lòng nhập đầy đủ họ tên và số điện thoại!";
    exit;
}

$regex_email = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
if (!empty($email) && !preg_match($regex_email, $email)) {
    echo "Email không đúng định dạng!";
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$role    = $_SESSION['role'];

// Admin không gắn assigned_to (NULL = quản lý chung), nhân viên gắn chính mình
$assigned_to_value = ($role === 'admin') ? 'NULL' : $user_id;

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

$sql = "INSERT INTO khachhang (name, company, email, phone, date_of_birth, address, customer_group, source, assigned_to, created_at, updated_at)
        VALUES ('$ho_ten', '$cong_ty', '$email', '$sdt', '$ngay_sinh', '$dia_chi', '$nkh', '$nguon', $assigned_to_value, NOW(), NOW())";

$ket_qua = mysqli_query($ket_noi, $sql);

if ($ket_qua) {
    echo "success";
} else {
    echo "Lỗi: " . mysqli_error($ket_noi);
}

mysqli_close($ket_noi);
?>
