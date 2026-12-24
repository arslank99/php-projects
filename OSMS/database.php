<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "osms";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    die('Database connection failed.');
}

mysqli_set_charset($conn, 'utf8mb4');