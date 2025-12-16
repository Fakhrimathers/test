<?php
$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$time = date("Y-m-d H:i:s");

// GeoIP (pakai ipapi.co — no key)
$geo = json_decode(file_get_contents("https://ipapi.co/$ip/json/"), true);

$log = [
  "time" => $time,
  "ip" => $ip,
  "city" => $geo['city'] ?? 'unknown',
  "region" => $geo['region'] ?? 'unknown',
  "country" => $geo['country_name'] ?? 'unknown',
  "isp" => $geo['org'] ?? 'unknown',
  "ua" => $userAgent
];

// Simpan ke file
file_put_contents("log.txt", json_encode($log, JSON_PRETTY_PRINT) . PHP_EOL, FILE_APPEND);

// TAMPILAN NETRAL
?>
<!DOCTYPE html>
<html>

<head>
  <title>Informasi</title>
</head>

<body>
  <h3>Data sedang diproses</h3>
  <p>Mohon tunggu sebentar...</p>
</body>

</html>