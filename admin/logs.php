<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
requireAdmin();

$file = __DIR__ . "/../logs/visits.txt";
$content = file_exists($file) ? file_get_contents($file) : "Brak logów.";

$pageTitle = "Logi";
include __DIR__ . "/../includes/header.php";
?>
<div class="card p-4">
  <h1 class="h5 mb-3">Logi odwiedzin</h1>
  <pre style="background:#eee; padding:10px; border-radius:12px;"><?= htmlspecialchars($content) ?></pre>
  <a class="btn btn-outline-dark" href="dashboard.php">← Wróć</a>
</div>
<?php include __DIR__ . "/../includes/footer.php"; ?>
