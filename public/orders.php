<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireLogin();

$orders = Order::getUserOrders((int)$_SESSION['user_id']);

$pageTitle = "Moje zamówienia";
include __DIR__ . "/../includes/header.php";
$flash = getFlash();
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🎲 Szybka Kostka</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="products.php">Produkty</a>
      <a class="btn btn-outline-dark" href="cart.php">Koszyk</a>
    </div>
  </div>
</nav>

<?php if($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<div class="card p-4">
  <h1 class="h4 mb-3">📦 Moje zamówienia</h1>

  <?php if(empty($orders)): ?>
    <p class="text-muted mb-0">Nie masz jeszcze żadnych zamówień.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Status</th>
            <th>Suma</th>
            <th>Data</th>
            <th>Akcja</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($orders as $o): ?>
            <tr>
              <td>#<?= (int)$o['id'] ?></td>
              <td><span class="badge text-bg-dark"><?= e($o['status']) ?></span></td>
              <td class="fw-bold"><?= number_format((float)$o['total_price'], 2) ?> zł</td>
              <td><?= e($o['created_at']) ?></td>
              <td>
                <a class="btn btn-sm btn-primary" href="order_view.php?id=<?= (int)$o['id'] ?>">Szczegóły</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
