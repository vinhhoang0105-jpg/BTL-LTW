<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Bạn chưa đăng nhập!']);
    exit;
}

header('Content-Type: text/html; charset=utf-8');
$db = mysqli_connect('localhost', 'root', '', 'ltw');
mysqli_set_charset($db, 'utf8mb4');

$role   = $_SESSION['role'];
$uid    = (int)$_SESSION['user_id'];
$action = $_GET['action'];

if ($action == 'get_pipeline') {
    $sql = "SELECT c.id, c.title, c.value, c.stage, c.expected_close, 
                   k.name as customer_name, n.name as staff_name
            FROM cohoi c
            JOIN khachhang k ON c.customer_id = k.id
            LEFT JOIN nguoidung n ON c.assigned_to = n.id";

    if ($role != 'admin') {
        $sql .= " WHERE c.assigned_to = $uid";
    }

    $sql .= " ORDER BY c.id DESC";

    $res = mysqli_query($db, $sql);
    $data = [];
    
    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $data]);
}
else if ($action == 'add') {
    $cid    = $_POST['customer_id'];
    $assign = $_POST['assigned_to'];
    $title  = $_POST['title'];
    $val    = $_POST['value'];
    $stage  = $_POST['stage'];
    
    $exp = $_POST['expected_close'] ? "'" . $_POST['expected_close'] . "'" : "NULL";

    $sql = "INSERT INTO cohoi (customer_id, assigned_to, title, value, stage, expected_close)
            VALUES ($cid, $assign, '$title', $val, '$stage', $exp)";
    
    mysqli_query($db, $sql);
    echo "success";
}
else if ($action == 'update_stage') {
    $id    = $_POST['id'];
    $stage = $_POST['stage'];

    $sql = "UPDATE cohoi SET stage = '$stage' WHERE id = $id";
    
    mysqli_query($db, $sql);
    echo "success";
}

mysqli_close($db);
?>