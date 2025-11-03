<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "page-station-db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>