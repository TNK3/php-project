<?php
session_start();
include "db.php";

// Only logged-in users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.html");
    exit;
}

// Get logged-in user id
$user_id = $_SESSION['user_id'];

// Get form data
$work_date     = $_POST['work_date'];
$network_ring  = $_POST['network_ring'];
$tsd           = $_POST['tsd'];
$tar           = $_POST['tar'];
$cc            = $_POST['cc'];
$chambers      = $_POST['chambers'];
$overlap       = $_POST['overlap'];
$non_overlap   = $_POST['non_overlap'];
$hdd           = $_POST['hdd'];
$ot            = $_POST['ot'];

// Insert entry with user_id
$stmt = mysqli_prepare($conn, "
    INSERT INTO daily_work 
    (user_id, work_date, network_ring, tsd, tar, cc, chambers, overlap, non_overlap, hdd, ot)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "issiiiiiiii",
    $user_id, $work_date, $network_ring,
    $tsd, $tar, $cc, $chambers,
    $overlap, $non_overlap, $hdd, $ot
);

mysqli_stmt_execute($stmt);

// Redirect back to entry page
echo json_encode([
    "status" => "success"
]);
exit;

?>
