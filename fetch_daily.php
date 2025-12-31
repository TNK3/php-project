<?php
include "db.php";

$from    = $_GET['from'] ?? '';
$to      = $_GET['to'] ?? '';
$ring    = $_GET['ring'] ?? 'all';
$user_id = $_GET['user_id'] ?? 'all';

$where = "WHERE work_date BETWEEN ? AND ?";
$params = [$from, $to];
$types  = "ss";

if ($ring !== 'all') {
    $where .= " AND network_ring = ?";
    $params[] = $ring;
    $types .= "s";
}

if ($user_id !== 'all') {
    $where .= " AND user_id = ?";
    $params[] = $user_id;
    $types .= "i";
}

$sql = "
SELECT
    SUM(tsd) tsd,
    SUM(tar) tar,
    SUM(cc) cc,
    SUM(chambers) chambers,
    SUM(overlap) overlap,
    SUM(non_overlap) non_overlap,
    SUM(hdd) hdd,
    SUM(ot) ot
FROM daily_work
$where
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

echo json_encode($data ?: []);
?>
