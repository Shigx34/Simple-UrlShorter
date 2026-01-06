<?php
require "../config/database.php";

$key = $_GET['key'] ?? '';
$check = $pdo->prepare("SELECT * FROM api_keys WHERE api_key=? AND active=1");
$check->execute([$key]);
if (!$check->fetch()) { http_response_code(401); exit; }

if (isset($_GET['shorten'])) {
 $code = substr(bin2hex(random_bytes(4)),0,6);
 $pdo->prepare("INSERT INTO short_urls(code,original_url) VALUES(?,?)")
     ->execute([$code,$_GET['shorten']]);
 echo json_encode(["short"=>"https://".$_SERVER['HTTP_HOST']."/$code"]);
}

if (isset($_GET['stats'])) {
 $rows = $pdo->query("SELECT DATE(created_at) d, COUNT(*) c FROM clicks GROUP BY d")->fetchAll();
 echo json_encode([
  "labels"=>array_column($rows,'d'),
  "data"=>array_column($rows,'c')
 ]);
}
