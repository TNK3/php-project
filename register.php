<?php
// STEP 1: Show errors (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// STEP 2: DB connection
include "db.php";

// STEP 3: Check request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $username === '' || $password === '') {
        die("All fields are required");
    }

    // STEP 4: Insert user
    $role = "user";

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (email, username, password, role) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssss", $email, $username, $password, $role);

    if (!mysqli_stmt_execute($stmt)) {
        die("Registration failed");
    }

    // STEP 5: SEND EMAIL
    $subject = "Registration Successful | Ground Tracker";

    $message = "
Hello $username,

🎉 You have successfully registered on Ground Team Work Tracker.

Here are your login details:

Username: $username
Password: $password

Login here:
http://yourdomain.com/login.html

⚠️ Please keep this information secure.

Regards,
Ground Tracker Team
";

    $headers  = "From: Ground Tracker <no-reply@yourdomain.com>\r\n";
    $headers .= "Reply-To: no-reply@yourdomain.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    mail($email, $subject, $message, $headers);

    // STEP 6: Redirect to login
    header("Location: login.html?registered=1");
    exit;
}
?>
