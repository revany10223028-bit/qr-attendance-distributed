<?php

$file = __DIR__ . "/qr-service/libraries/phpqrcode/qrlib.php";

echo $file;
echo "<br><br>";

var_dump(file_exists($file));