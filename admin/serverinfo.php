<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
requireAdmin();

$pageTitle = "Server info";
include __DIR__ . "/../includes/header.php";
?>
<div class="card p-4">
  <h1 class="h5 mb-3">Informacje o serwerze</h1>

  <p><b>PHP:</b> <?= phpversion() ?></p>
  <p><b>SERVER_SOFTWARE:</b> <?= $_SERVER['SERVER_SOFTWARE'] ?? '' ?></p>
  <p><b>DOCUMENT_ROOT:</b> <?= $_SERVER['DOCUMENT_ROOT'] ?? '' ?></p>
  <p><b>upload_max_filesize:</b> <?= ini_get('upload_max_filesize') ?></p>
  <p><b>post_max_size:</b> <?= ini_get('post_max_size') ?></p>

  <a class="btn btn-outline-dark" href="dashboard.php">← Wróć</a>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
