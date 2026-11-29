<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'uygulama', 'PAROLAYI_BURAYA_YAZ', 'notsistemi');
$conn->set_charset('utf8mb4');
