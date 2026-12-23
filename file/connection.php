<?php
$servername = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$dbname = getenv('DB_NAME') ?: "bloodbank";
$port = getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306;

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die('Could not Connect MySql: ' . $conn->connect_error);
}
?>