<?php
require "../config/auth.php";
auth();
require "../config/database.php";

$msg = "";

/* CHANGE PASSWORD */
if (isset($_POST['new_pass'])) {
    $hash = password_hash($_POST['new_pass'], PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password=? WHERE id=1")->execute([$hash]);
    $msg = "Password updated successfully.";
}

/* CREATE API KEY */
if (isset($_POST['create_api'])) {
    $key = bin2hex(random_bytes(32));
    $pdo->prepare("INSERT INTO api_keys(api_key) VALUES(?)")->execute([$key]);
}

/* TOGGLE API KEY */
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->query("UPDATE api_keys SET active = NOT active WHERE id=$id");
    header("Location: settings.php");
    exit;
}

$keys = $pdo->query("SELECT * FROM api_keys ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
<title>Settings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3 class="mb-3">Settings</h3>

<?php if ($msg): ?>
<div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<div class="row">

<!-- PASSWORD -->
<div class="col-md-6">
<div class="card shadow-sm p-3 mb-4">
<h5>Change Admin Password</h5>
<form method="POST">
<input type="password" name="new_pass" class="form-control mb-2" required>
<button class="btn btn-primary">Update Password</button>
</form>
</div>
</div>

<!-- API KEYS -->
<div class="col-md-6">
<div class="card shadow-sm p-3 mb-4">
<h5>API Keys</h5>

<form method="POST" class="mb-3">
<button name="create_api" class="btn btn-success btn-sm">
Generate API Key
</button>
</form>

<table class="table table-sm">
<thead>
<tr>
<th>Key</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php foreach ($keys as $k): ?>
<tr>
<td style="max-width:220px; word-break:break-all;">
<?= htmlspecialchars($k['api_key']) ?>
</td>
<td>
<?= $k['active'] ? 'Active' : 'Disabled' ?>
</td>
<td>
<a class="btn btn-sm btn-outline-warning"
   href="?toggle=<?= $k['id'] ?>">
Toggle
</a>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

</div>

<div class="mt-4 p-3 bg-white rounded shadow-sm text-muted text-center">
Reserved for Google Analytics / admin notes
</div>

</div>
</body>
</html>
