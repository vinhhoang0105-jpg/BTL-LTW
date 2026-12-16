<?php

session_start();

header('Content-Type: application/json; charset=utf-8');
$ket_noi = mysqli_connect('localhost', 'root', '', 'ltw');

if (!$ket_noi) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
mysqli_set_charset($ket_noi, 'utf8mb4');

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'staff';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

$filter_cohoi = ($role === 'admin') ? "" : " AND assigned_to = $user_id";

if ($role === 'admin') {
    $q_kh = mysqli_query($ket_noi, "SELECT COUNT(*) as total FROM khachhang");
} else {
    $sql_kh = "SELECT COUNT(DISTINCT k.id) as total
               FROM khachhang k
               LEFT JOIN cohoi c ON k.id = c.customer_id
               LEFT JOIN lichhen l ON k.id = l.customer_id
               WHERE (c.assigned_to = $user_id OR l.assigned_to = $user_id OR k.assigned_to = $user_id)";
    $q_kh = mysqli_query($ket_noi, $sql_kh);
}
$total_kh = ($q_kh && $row = mysqli_fetch_assoc($q_kh)) ? (int)$row['total'] : 0;

$q_mo = mysqli_query($ket_noi, "SELECT COUNT(*) as total FROM cohoi WHERE stage IN ('New', 'Negotiating', 'Proposal', 'Negotiation') $filter_cohoi");
$co_hoi_mo = ($q_mo && $row = mysqli_fetch_assoc($q_mo)) ? (int)$row['total'] : 0;

$q_dt = mysqli_query($ket_noi, "SELECT SUM(value) as total FROM cohoi WHERE stage = 'Won' $filter_cohoi");
$doanh_thu = ($q_dt && $row = mysqli_fetch_assoc($q_dt)) ? (float)$row['total'] : 0;

$q_win = mysqli_query($ket_noi, "SELECT
    SUM(stage = 'Won') as won,
    SUM(stage = 'Lost') as lost
    FROM cohoi WHERE 1=1 $filter_cohoi");
$row_win = ($q_win) ? mysqli_fetch_assoc($q_win) : null;
$won = ($row_win && $row_win['won']) ? (int)$row_win['won'] : 0;
$lost = ($row_win && $row_win['lost']) ? (int)$row_win['lost'] : 0;
$tong_chot = $won + $lost;
$win_rate = $tong_chot > 0 ? round(($won / $tong_chot) * 100) : 0;

$q_tron = mysqli_query($ket_noi, "SELECT stage, COUNT(*) as sl FROM cohoi WHERE 1=1 $filter_cohoi GROUP BY stage");
$bieu_do_tron = ['New' => 0, 'Negotiating' => 0, 'Won' => 0, 'Lost' => 0];
if ($q_tron) {
    while($row = mysqli_fetch_assoc($q_tron)){
        $stg = $row['stage'];
        if ($stg === 'Proposal') $stg = 'New';
        if ($stg === 'Negotiation') $stg = 'Negotiating';
        if (isset($bieu_do_tron[$stg])) {
            $bieu_do_tron[$stg] += (int)$row['sl'];
        }
    }
}

$q_year = mysqli_query($ket_noi, "SELECT YEAR(MAX(created_at)) as nam FROM cohoi WHERE 1=1 $filter_cohoi");
$row_year = ($q_year) ? mysqli_fetch_assoc($q_year) : null;
$target_year = (!empty($row_year['nam'])) ? (int)$row_year['nam'] : (int)date('Y');

$thang_labels = [];
$thang_data = [];
for ($m = 1; $m <= 12; $m++) {
    $thang_labels[] = "Tháng " . $m;
    $thang_data[$m] = 0;
}

$q_cot = mysqli_query($ket_noi, "SELECT MONTH(created_at) as thang, SUM(value) as doanhthu
                                 FROM cohoi
                                 WHERE stage = 'Won' AND YEAR(created_at) = $target_year $filter_cohoi
                                 GROUP BY MONTH(created_at)");
if ($q_cot) {
    while($row = mysqli_fetch_assoc($q_cot)){
        $m = (int)$row['thang'];
        if ($m >= 1 && $m <= 12) {
            $thang_data[$m] = (float)$row['doanhthu'];
        }
    }
}

echo json_encode([
    'kpi' => [
        'total_kh' => $total_kh,
        'co_hoi_mo' => $co_hoi_mo,
        'doanh_thu' => $doanh_thu,
        'win_rate' => $win_rate
    ],
    'year' => $target_year,
    'chart_pie' => $bieu_do_tron,
    'chart_bar' => [
        'labels' => $thang_labels,
        'data' => array_values($thang_data)
    ]
]);
mysqli_close($ket_noi);
?>
