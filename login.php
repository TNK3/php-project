<?php
// STEP 1: Start session
session_start();

// STEP 2: Show errors while testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

// STEP 3: Database connection
include "db.php";

// STEP 4: Check request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // STEP 5: Get login data
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        die("Username or Password missing");
    }

    // 🔴 CHANGE 1: Fetch id ALSO
    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, role FROM users WHERE username = ? AND password = ?"
    );
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // STEP 7: Redirect based on role
    if ($user) {

        // 🔴 CHANGE 2: Store user_id in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin_daily.html");
            exit;
        } else {
            header("Location: entry.html");
            exit;
        }
    } else {
        die("Invalid username or password");
    }
}
?>
