<?php
session_start();
include "db.php";

// Only admin allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$result = mysqli_query(
    $conn,
    "SELECT id, username FROM users WHERE role = 'user' ORDER BY username"
);

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode($users);
?>
