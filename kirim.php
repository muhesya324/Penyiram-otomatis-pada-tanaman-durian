<?php
$conn = mysqli_connect("localhost", "root", "", "db_tanaman");

$soil = $_GET['soil'];
$suhu = $_GET['suhu'];
$hum  = $_GET['hum'];
$ldr  = $_GET['ldr'];

mysqli_query($conn, "INSERT INTO data (soil, suhu, hum, ldr) 
VALUES ('$soil','$suhu','$hum','$ldr')");

echo "OK";
?>