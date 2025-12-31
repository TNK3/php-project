<?php
session_start();
include "db.php";

// Only logged-in users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    echo json_encode(["status"=>"error"]);
    exit;
}

$user_id = $_SESSION['user_id'];

$id            = $_POST['id'];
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

$stmt = mysqli_prepare($conn, "
    UPDATE daily_work SET
        work_date=?,
        network_ring=?,
        tsd=?,
        tar=?,
        cc=?,
        chambers=?,
        overlap=?,
        non_overlap=?,
        hdd=?,
        ot=?
    WHERE id=? AND user_id=?
");

mysqli_stmt_bind_param(
    $stmt,
    "ssiiiiiiiiii",
    $work_date, $network_ring,
    $tsd, $tar, $cc, $chambers,
    $overlap, $non_overlap, $hdd, $ot,
    $id, $user_id
);

mysqli_stmt_execute($stmt);

echo json_encode(["status"=>"success"]);
exit;
?>
