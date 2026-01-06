<?php
require "../config/database.php";

$code = $_GET['c'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM short_urls WHERE code=?");
$stmt->execute([$code]);
$url = $stmt->fetch();

if (!$url) die("404");

$pdo->prepare("UPDATE short_urls SET clicks = clicks+1 WHERE id=?")
    ->execute([$url['id']]);

$pdo->prepare("INSERT INTO clicks(url_id,ip,user_agent) VALUES(?,?,?)")
    ->execute([$url['id'], $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']]);

header("Location: ".$url['original_url']);
exit;
