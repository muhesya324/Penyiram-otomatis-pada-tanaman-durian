<?php
$soil = $_GET['soil'];
$temp = $_GET['temp'];
$hum  = $_GET['hum'];

$conn = mysqli_connect("localhost", "root", "", "db_tanaman");

mysqli_query($conn, "INSERT INTO data (soil, suhu, hum) 
VALUES ('$soil','$temp','$hum')");

echo "OK";
?>