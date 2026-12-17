<?php
require "koneksi.php";
header("Content-Type: application/json");
header("Cache-Control: no-store");
// [rentang detik, ukuran kelompok detik]
$cfg = ["jam" => [3600, 60], "hari" => [86400, 600], "minggu" => [604800, 3600]];
[$rentang, $bucket] = $cfg[$_GET["r"] ?? "hari"] ?? $cfg["hari"];
$q = $db->prepare("SELECT UNIX_TIMESTAMP(MIN(waktu)) AS t, ROUND(AVG(suhu),1) AS suhu,
    ROUND(AVG(kelembapan)) AS tanah, MAX(pompa) AS pompa
    FROM data_sensor WHERE waktu >= NOW() - INTERVAL ? SECOND
    GROUP BY UNIX_TIMESTAMP(waktu) DIV ? ORDER BY t");
$q->bind_param("ii", $rentang, $bucket);
$q->execute();
echo json_encode([
  "sekarang" => time(), "rentang" => $rentang, "bucket" => $bucket,
  "data" => $q->get_result()->fetch_all(MYSQLI_ASSOC)
]);
