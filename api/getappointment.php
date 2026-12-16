<?php

session_start();

header('Content-Type: application/json; charset=utf-8');

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'staff';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');

if (!$ket_noi) {
    echo json_encode([]);
    exit;
}
mysqli_set_charset($ket_noi, 'utf8mb4');

$sql = "SELECT l.*, k.name AS customer_name, k.phone AS customer_phone
        FROM lichhen l
        LEFT JOIN khachhang k ON l.customer_id = k.id";

if ($role !== 'admin') {
    $sql .= " WHERE l.assigned_to = $user_id";
}

$sql .= " ORDER BY l.starts_at ASC";
$ket_qua = mysqli_query($ket_noi, $sql);

$events = [];
$defaultColors = ['event-blue', 'event-purple', 'event-green', 'event-orange'];
$index = 0;

if ($ket_qua) {
    while ($row = mysqli_fetch_assoc($ket_qua)) {
        $title = $row['title'];
        $type = !empty($row['type']) ? $row['type'] : '';

        if ($type === 'VIP' || stripos($title, 'VIP') !== false) {
            $colorClass = 'event-green';
            $typeLabel = 'Chăm sóc VIP';
        } elseif ($type === 'Demo' || stripos($title, 'Demo') !== false || stripos($title, 'Hợp đồng') !== false) {
            $colorClass = 'event-orange';
            $typeLabel = 'Hợp đồng / Demo';
        } elseif ($type === 'Call' || stripos($title, 'Tư vấn') !== false || stripos($title, 'Gọi') !== false) {
            $colorClass = 'event-purple';
            $typeLabel = 'Tư vấn / Gọi điện';
        } elseif ($type === 'Meeting' || stripos($title, 'Gặp') !== false) {
            $colorClass = 'event-blue';
            $typeLabel = 'Gặp trực tiếp';
        } else {
            $colorClass = $defaultColors[$index % 4];
            $typeLabel = 'Cuộc hẹn';
        }
        $index++;

        $events[] = [
            'id'          => $row['id'],
            'title'       => $row['title'],
            'start'       => $row['starts_at'],
            'end'         => $row['ends_at'],
            'extendedProps' => [
                'customer_id'    => $row['customer_id'],
                'customer_name'  => !empty($row['customer_name']) ? $row['customer_name'] : 'Không có khách hàng',
                'customer_phone' => !empty($row['customer_phone']) ? $row['customer_phone'] : '',
                'type'           => $type,
                'type_label'     => $typeLabel,
                'status'         => !empty($row['status']) ? $row['status'] : 'Scheduled',
                'notes'          => !empty($row['notes']) ? $row['notes'] : '',
                'color_class'    => $colorClass
            ]
        ];
    }
}

echo json_encode($events);
mysqli_close($ket_noi);
?>
