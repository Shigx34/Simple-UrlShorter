<?php
require "../config/auth.php";
auth();
require "../config/database.php";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM clicks WHERE url_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM short_urls WHERE id=?")->execute([$id]);
    header("Location: links.php");
    exit;
}

$links = $pdo->query("SELECT * FROM short_urls ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
<title>Manage Links</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3 class="mb-3">Manage Links</h3>

<div class="card shadow-sm">
<div class="table-responsive">
<table class="table table-striped mb-0">
<thead class="table-dark">
<tr>
<th>Short</th>
<th>Original URL</th>
<th>Clicks</th>
<th>Created</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php foreach ($links as $l): ?>
<tr>
<td>
<a href="/<?= htmlspecialchars($l['code']) ?>" target="_blank">
<?= htmlspecialchars($l['code']) ?>
</a>
</td>

<td style="max-width:300px; word-break:break-all;">
<?= htmlspecialchars($l['original_url']) ?>
</td>

<td><?= (int)$l['clicks'] ?></td>

<td><?= $l['created_at'] ?></td>

<td>
<a class="btn btn-sm btn-outline-secondary"
   href="/qr.php?c=<?= $l['code'] ?>" target="_blank">
QR
</a>

<a class="btn btn-sm btn-outline-danger"
   href="?delete=<?= $l['id'] ?>"
   onclick="return confirm('Delete this link?')">
Delete
</a>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

<div class="mt-4 p-3 bg-white rounded shadow-sm text-muted text-center">
Reserved space (analytics / ads)
</div>

</div>
</body>
</html>
