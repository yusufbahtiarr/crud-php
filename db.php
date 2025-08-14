<?php
$dbHost = 'localhost';
$dbName = 'crud_php';
$dbUsername = 'postgres'; 
$dbPassword = '222'; 

$conn_string = "host=$dbHost dbname=$dbName user=$dbUsername password=$dbPassword";
$conn = pg_connect($conn_string);

if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}
?>