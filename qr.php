<?php
$code = $_GET['c'];
$url = "https://".$_SERVER['HTTP_HOST']."/".$code;
header("Content-Type: image/png");
echo file_get_contents(
 "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=".urlencode($url)
);