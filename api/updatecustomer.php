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

if ($role !== 'admin') {
    $check = mysqli_query($ket_noi,
        "SELECT k.id FROM khachhang k
         LEFT JOIN cohoi c ON k.id = c.customer_id
         LEFT JOIN lichhen l ON k.id = l.customer_id
         WHERE k.id = $id AND (c.assigned_to = $user_id OR l.assigned_to = $user_id OR k.assigned_to = $user_id)
         LIMIT 1"
    );
    if (!$check || mysqli_num_rows($check) === 0) {
        echo 'Bạn không có quyền sửa khách hàng này!';
        exit;
    }
}

$name = $_POST['ho_ten'];
$phone = $_POST['sdt'];
$email = $_POST['email'];
$dob = !empty($_POST['ngay_sinh']) ? $_POST['ngay_sinh'] : NULL;
$company = $_POST['cong_ty'];
$group = $_POST['nkh'];
$source = $_POST['nguon'];
$address = $_POST['dia_chi'];

$dob_sql = $dob ? "'$dob'" : "NULL";

$sql = "UPDATE khachhang
        SET name = '$name',
            phone = '$phone',
            email = '$email',
            date_of_birth = $dob_sql,
            company = '$company',
            customer_group = '$group',
            source = '$source',
            address = '$address'
        WHERE id = $id";

$ket_qua = mysqli_query($ket_noi, $sql);

if ($ket_qua) {
    echo "success";
} else {
    echo "Lỗi: " . mysqli_error($ket_noi);
}

mysqli_close($ket_noi);
?>
