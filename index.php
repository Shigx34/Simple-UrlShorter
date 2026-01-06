<?php require_once "../config/database.php"; ?>
<!doctype html>
<html>
<head>
<title>Shorten URL</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-7">

<div class="card shadow p-4">
<h3 class="mb-3 text-center">URL Shortener</h3>

<form method="POST">
<input class="form-control mb-3" name="url" placeholder="https://example.com" required>
<button class="btn btn-primary w-100">Shorten</button>
</form>

<?php
if ($_POST) {
  $code = substr(bin2hex(random_bytes(4)),0,6);
  $stmt = $pdo->prepare("INSERT INTO short_urls(code,original_url) VALUES(?,?)");
  $stmt->execute([$code, $_POST['url']]);
  echo "<div class='alert alert-success mt-3'>Your link: <b>https://".$_SERVER['HTTP_HOST']."/$code</b></div>";
}
?>

</div>

<!-- Reserved space for ads / analytics -->
<div class="mt-4 p-3 bg-white rounded shadow-sm text-center text-muted">
Analytics / Ads Area
</div>

</div>
</div>
</div>

</body>
</html>
