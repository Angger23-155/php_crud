<?php
$host = 'localhost';
$user = 'root';
$pass = 'passwordbaru';
$dbname = 'db_crud_example';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
?>
