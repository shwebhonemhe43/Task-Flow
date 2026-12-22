<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'cp';
$port = '3307';

$con = mysqli_connect($host, $user, $pass, $dbname, $port);
if(!$con){
    die("Database connection failed: ". mysqli_connect_error());
}

mysqli_set_charset($con, 'utf8mb4');

?>