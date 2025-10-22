<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'admin';
$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error) die('DB Connection error: '.$conn->connect_error);
