<?php
$API_KEY = "kelompok3";   // samakan dengan di ESP32
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli("127.0.0.1", "root", "", "penyiraman");// default XAMPP
