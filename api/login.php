<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM nguoidung WHERE email = '$email' AND password = '$password'";
$ket_qua = mysqli_query($ket_noi, $sql);
$user = mysqli_fetch_assoc($ket_qua);

if ($user) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role'] = $user['role'];

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Email hoặc mật khẩu không đúng!']);
}

mysqli_close($ket_noi);
?>
