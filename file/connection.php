<?php
$servername = getenv('DB_HOST') ?: "localhost";
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$dbname = getenv('DB_NAME') ?: "bloodbank";
$port = getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306;
$useSsl = strtolower((string)getenv('DB_SSL')) === 'true';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_init();
$flags = 0;
if ($useSsl) {
    $caPath = file_exists('/etc/ssl/certs/ca-certificates.crt') ? '/etc/ssl/certs/ca-certificates.crt' : null;
    $conn->ssl_set(null, null, $caPath, null, null);
    $flags = MYSQLI_CLIENT_SSL;
}

if (!@$conn->real_connect($servername, $username, $password, $dbname, $port, null, $flags)) {
    die('Could not Connect MySql: ' . $conn->connect_error);
}
?>