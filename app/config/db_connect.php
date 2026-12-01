<?php

// Server name
$serverName = "localhost\\SQLEXPRESS";

// Connection options
$connectionOptions = [
    "Database" => "FreelixDB",
    "TrustServerCertificate" => true,
    "Encrypt" => false
];

// Connect to SQL Server
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo "<h2>Database Connection Failed!</h2>";
    die(print_r(sqlsrv_errors(), true));
}

?>