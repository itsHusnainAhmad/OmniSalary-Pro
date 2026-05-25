<?php
// db_connect.php
// Database connection for Standalone Salary Portal

$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password
$dbname = "salary_portal";

// Disable error reporting for mysqli to handle it gracefully
mysqli_report(MYSQLI_REPORT_OFF);

// Create connection
$conn = @new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If connection failed, let's try to connect to the server directly
    $test_conn = @new mysqli($servername, $username, $password);
    if (!$test_conn->connect_error) {
        // Server is running, but database might not exist yet. Redirect to setup.php.
        $test_conn->close();
        
        // Detect relative path to redirect properly
        $request_uri = $_SERVER['REQUEST_URI'];
        if (strpos($request_uri, '/employee/') !== false || strpos($request_uri, '/hr/') !== false) {
            header("Location: ../setup.php");
        } else {
            header("Location: setup.php");
        }
        exit;
    } else {
        // Database server is not running at all
        die("<div style='font-family:\"Segoe UI\",sans-serif; background:#0D0E12; color:#FFF; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:20px; text-align:center;'>
            <div style='background:#1A1C24; border:1px solid #FF6900; padding:40px; border-radius:20px; max-width:500px; box-shadow:0 10px 30px rgba(0,0,0,0.5);'>
                <span style='background:rgba(255,105,0,0.15); color:#FF6900; font-size:12px; font-weight:bold; padding:6px 14px; border-radius:30px; text-transform:uppercase;'>System Offline</span>
                <h2 style='margin:20px 0 10px 0; font-size:24px;'>MySQL Database Offline</h2>
                <p style='color:#A0A5B5; font-size:14px; line-height:1.6; margin-bottom:25px;'>OmniSalary Pro could not establish a connection to your local MySQL database. Please make sure that <strong>XAMPP</strong> (both Apache and MySQL services) is running on your system.</p>
                <button onclick='window.location.reload()' style='background:linear-gradient(135deg,#FF6900 0%,#E05300 100%); color:#FFF; border:none; padding:12px 28px; border-radius:10px; font-weight:600; cursor:pointer; box-shadow:0 4px 15px rgba(255,105,0,0.3); transition:0.3s;'>Retry Connection</button>
            </div>
        </div>");
    }
}

$conn->set_charset("utf8mb4");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
