<?php
include "db.php";

$from    = $_GET['from'] ?? '';
$to      = $_GET['to'] ?? '';
$user_id = $_GET['user_id'] ?? 'all';

$where = "WHERE work_date BETWEEN ? AND ?";
$params = [$from, $to];
$types  = "ss";

if ($user_id !== 'all') {
    $where .= " AND user_id = ?";
    $params[] = $user_id;
    $types .= "i";
}

$sql = "
SELECT
    network_ring,
    SUM(tsd) tsd
FROM daily_work
$where
GROUP BY network_ring
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
