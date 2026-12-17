<?php
require "koneksi.php";
header("Content-Type: application/json");
header("Cache-Control: no-store");
$r = $db->query("SELECT suhu, kelembapan, pompa, status, waktu,
    TIMESTAMPDIFF(SECOND, waktu, NOW()) AS umur
    FROM data_sensor ORDER BY id DESC LIMIT 30");
    
echo json_encode($r->fetch_all(MYSQLI_ASSOC));
