<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Default WAMP username
define('DB_PASS', '');           // Default WAMP password (empty)
define('DB_NAME', 'leave_management');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("
    <div style='font-family:sans-serif;background:#fee;border:1px solid #f00;padding:20px;margin:20px;border-radius:8px;'>
        <h3>❌ Database Connection Failed</h3>
        <p>" . $conn->connect_error . "</p>
        <p>Please check your WAMP server is running and database credentials in <code>config/db.php</code>.</p>
    </div>");
}

// Set charset
$conn->set_charset("utf8mb4");
?>
