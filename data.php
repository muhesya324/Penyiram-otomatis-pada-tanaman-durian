<?php
$conn = mysqli_connect("localhost", "root", "", "db_tanaman");

$data = mysqli_query($conn, "SELECT * FROM data ORDER BY id DESC LIMIT 20");

$soil=[]; $suhu=[]; $hum=[]; $ldr=[]; $waktu=[];

while($row = mysqli_fetch_assoc($data)){
  $soil[] = $row['soil'];
  $suhu[] = $row['suhu'];
  $hum[]  = $row['hum'];
  $ldr[]  = $row['ldr'];
  $waktu[]= $row['waktu'];
}

echo json_encode([
  "soil"=>array_reverse($soil),
  "suhu"=>array_reverse($suhu),
  "hum"=>array_reverse($hum),
  "ldr"=>array_reverse($ldr),
  "waktu"=>array_reverse($waktu)
]);
?>