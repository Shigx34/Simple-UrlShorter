<?php require "../config/auth.php"; auth(); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<h3>Admin Dashboard</h3>

<div class="row">
<div class="col-md-4">
<div class="card p-3 shadow">
<h5>Total Links</h5>
<?php echo $pdo->query("SELECT COUNT(*) FROM short_urls")->fetchColumn(); ?>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 shadow">
<h5>Total Clicks</h5>
<?php echo $pdo->query("SELECT SUM(clicks) FROM short_urls")->fetchColumn(); ?>
</div>
</div>
</div>
</div>
