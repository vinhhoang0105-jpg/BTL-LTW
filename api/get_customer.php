<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

$id = (int)$_GET['id'];

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'staff';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($ket_noi, 'utf8mb4');

if ($role !== 'admin') {
    $check_sql = "SELECT k.id
                  FROM khachhang k
                  LEFT JOIN cohoi c ON k.id = c.customer_id
                  LEFT JOIN lichhen l ON k.id = l.customer_id
                  WHERE k.id = $id
                    AND (c.assigned_to = $user_id OR l.assigned_to = $user_id OR k.assigned_to = $user_id)
                  LIMIT 1";
    $check_rs = mysqli_query($ket_noi, $check_sql);

    if (mysqli_num_rows($check_rs) == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Bạn không có quyền xem hồ sơ của khách hàng này!'
        ], JSON_UNESCAPED_UNICODE);
        exit();
    }
}

$sql = "SELECT * FROM khachhang WHERE id = $id LIMIT 1";
$ket_qua = mysqli_query($ket_noi, $sql);

$sql_cohoi = "SELECT * FROM cohoi WHERE customer_id = $id";
$ket_qua_cohoi = mysqli_query($ket_noi, $sql_cohoi);
$danh_sach_cohoi = [];
while($cohoi = mysqli_fetch_assoc($ket_qua_cohoi)){
    $danh_sach_cohoi[] = $cohoi;
}

$sql_lichhen = "SELECT * FROM lichhen WHERE customer_id = $id";
$ket_qua_lichhen = mysqli_query($ket_noi, $sql_lichhen);
$danh_sach_lichhen = [];
while ($lichhen = mysqli_fetch_assoc($ket_qua_lichhen)) {
    $danh_sach_lichhen[] = $lichhen;
}

$sql_hd = "SELECT * FROM hoatdong WHERE customer_id = $id";
$ket_qua_hd = mysqli_query($ket_noi, $sql_hd);
$danh_sach_hd = [];
while($hd = mysqli_fetch_assoc($ket_qua_hd)){
    $danh_sach_hd[] = $hd;
}

if ($row = mysqli_fetch_assoc($ket_qua)) {

    $khach_hang = $row;
    $khach_hang['cohoi'] = $danh_sach_cohoi;
    $khach_hang['hd'] = $danh_sach_hd;
    $khach_hang['lichhen'] = $danh_sach_lichhen;

    echo json_encode([
        'success' => true,
        'data' => $khach_hang
    ], JSON_UNESCAPED_UNICODE);

} else {
    echo json_encode([
        'success' => false,
        'message' => 'Không tìm thấy khách hàng'
    ], JSON_UNESCAPED_UNICODE);
}

mysqli_close($ket_noi);
?>
