<?php
$conn = mysqli_connect("localhost", "root", "", "db_tanaman");
$data = mysqli_query($conn, "SELECT * FROM data ORDER BY id DESC LIMIT 20");

$soil = [];
$suhu = [];
$hum  = [];
$ldr  = [];
$waktu = [];

while($row = mysqli_fetch_assoc($data)){
  $soil[] = $row['soil'];
  $suhu[] = $row['suhu'];
  $hum[]  = $row['hum'];
  $ldr[]  = $row['ldr'];
  $waktu[] = $row['waktu'];
}

$soil = array_reverse($soil);
$suhu = array_reverse($suhu);
$hum  = array_reverse($hum);
$ldr  = array_reverse($ldr);
$waktu = array_reverse($waktu);

$lastSoil = end($soil);
$lastSuhu = end($suhu);
$lastHum  = end($hum);
$lastLdr  = end($ldr);

// LOGIKA RELAY
$relayOn = ($lastSoil < 50);
?>

<!DOCTYPE html>
<html>
<head>
  <title>🌱 Smart Farming Durian</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <meta http-equiv="refresh" content="1">

  <style>
    body {
      margin:0;
      background:#0f172a;
      color:white;
      font-family:Arial;
    }

    h1 {
      text-align:center;
      padding:15px;
      margin:0;
    }

    /* LAYOUT */
    .main {
      display:flex;
      height:calc(100vh - 60px);
    }

    /* SIDEBAR KIRI */
    .sidebar {
      width:300px;
      background:#020617;
      padding:20px;
      box-sizing:border-box;
      overflow-y:auto;
    }

    /* KONTEN KANAN */
    .content {
      flex:1;
      padding:20px;
    }

    /* CARD */
    .card {
      background:#1e293b;
      padding:15px;
      margin-bottom:15px;
      border-radius:15px;
      text-align:center;
    }

    .value {
      font-size:22px;
      font-weight:bold;
    }

    /* STATUS AIR */
    .status-air {
      margin-top:20px;
      padding:15px;
      border-radius:15px;
      font-size:18px;
      font-weight:bold;
      text-align:center;
    }

    .on {
      background:#16a34a;
    }

    .off {
      background:#dc2626;
    }

    @keyframes blink {
      0% { opacity:1; }
      50% { opacity:0.5; }
      100% { opacity:1; }
    }

    canvas {
      background:white;
      border-radius:10px;
    }

    /* RESPONSIVE HP */
    @media (max-width: 768px) {
      .main {
        flex-direction:column;
      }
      .sidebar {
        width:100%;
      }
    }
  </style>
</head>

<body>

<h1>🌱 Smart Farming Durian</h1>

<div class="main">

  <!-- KIRI -->
  <div class="sidebar">

    <div class="card">
      <h3>🌿 Tanah</h3>
      <div class="value"><?= $lastSoil ?>%</div>
    </div>

    <div class="card">
      <h3>🌡️ Suhu</h3>
      <div class="value"><?= $lastSuhu ?>°C</div>
    </div>

    <div class="card">
      <h3>💧 Udara</h3>
      <div class="value"><?= $lastHum ?>%</div>
    </div>

    <div class="card">
      <h3>🌞 Cahaya</h3>
      <div class="value"><?= $lastLdr ?>%</div>
      <div>
        <?= $lastLdr < 50 ? '☀️ Siang' : '🌙 Malam' ?>
      </div>
    </div>

    <!-- STATUS AIR -->
    <div class="status-air <?= $relayOn ? 'on' : 'off' ?>">
      <?= $relayOn ? '💧 AIR MENGALIR (RELAY ON)' : '🚫 AIR BERHENTI (RELAY OFF)' ?>
    </div>

  </div>

  <!-- KANAN -->
  <div class="content">

    <?php if($relayOn): ?>
      <div style="font-size:40px; margin-bottom:10px;">💧💧💧💧</div>
    <?php endif; ?>

    <canvas id="chart"></canvas>

  </div>

</div>

<script>
const data = {
  labels: <?= json_encode($waktu) ?>,
  datasets: [
    {
      label:'Soil',
      data: <?= json_encode($soil) ?>,
      borderColor:'green'
    },
    {
      label:'Suhu',
      data: <?= json_encode($suhu) ?>,
      borderColor:'red'
    },
    {
      label:'Humidity',
      data: <?= json_encode($hum) ?>,
      borderColor:'blue'
    },
    {
      label:'Cahaya',
      data: <?= json_encode($ldr) ?>,
      borderColor:'orange'
    }
  ]
};

new Chart(document.getElementById("chart"), {
  type:'line',
  data:data,
  options: {
    animation: false
  }
});
</script>

</body>
</html>