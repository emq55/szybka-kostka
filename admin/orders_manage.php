<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? 'Nowe';
    Order::updateStatus($orderId, $status);
    setFlash("success", "Zmieniono status ✅");
    header("Location: orders_manage.php", true, 302);
    exit;
}

$orders = Order::getAll();

$pageTitle = "Zamówienia - admin";
include __DIR__ . "/../includes/header.php";
$flash = getFlash();
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Panel admina</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="dashboard.php">Panel</a>
      <a class="btn btn-outline-dark" href="products_manage.php">Produkty</a>
    </div>
  </div>
</nav>

<?php if($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<div class="card p-4">
  <h1 class="h5 mb-3">Zamówienia</h1>

  <?php foreach($orders as $o): ?>
    <div class="border rounded-3 p-3 mb-3 bg-white">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <b>#<?= (int)$o['id'] ?></b> | <?= e($o['name']) ?> (<?= e($o['email']) ?>)
          <div class="text-muted small">Suma: <?= e($o['total_price']) ?> zł | <?= e($o['created_at']) ?></div>
        </div>
        <span class="badge text-bg-dark"><?= e($o['status']) ?></span>
      </div>

      <div class="d-flex gap-2 mt-3">
        <form method="POST" class="d-flex gap-2">
          <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
          <select class="form-select" name="status" style="max-width:220px;">
            <option>Nowe</option>
            <option>W realizacji</option>
            <option>Wysłane</option>
            <option>Zakończone</option>
            <option>Anulowane</option>
          </select>
          <button class="btn btn-outline-primary">Zmień status</button>
        </form>

        <a class="btn btn-primary" href="order_view.php?id=<?= (int)$o['id'] ?>">Szczegóły</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
