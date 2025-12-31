<?php
session_start();
include "db.php";

// Admin only
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$from    = $_GET['from'] ?? '';
$to      = $_GET['to'] ?? '';
$ring    = $_GET['ring'] ?? 'all';
$user_id = $_GET['user_id'] ?? 'all';

$where = "WHERE d.work_date BETWEEN ? AND ?";
$params = [$from, $to];
$types  = "ss";

if ($ring !== 'all') {
    $where .= " AND d.network_ring = ?";
    $params[] = $ring;
    $types .= "s";
}

if ($user_id !== 'all') {
    $where .= " AND d.user_id = ?";
    $params[] = $user_id;
    $types .= "i";
}

$sql = "
SELECT
    d.work_date,
    u.username,
    d.network_ring,
    d.tsd, d.tar, d.cc, d.chambers,
    d.overlap, d.non_overlap, d.hdd, d.ot
FROM daily_work d
JOIN users u ON d.user_id = u.id
$where
ORDER BY d.work_date DESC, u.username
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
