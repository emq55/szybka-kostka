<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireLogin();

$orderId = (int)($_GET['id'] ?? 0);
$order = Order::getById($orderId);

if(!$order) die("Nie znaleziono zamówienia.");

if ((int)$order['user_id'] !== (int)$_SESSION['user_id'] && ($_SESSION['role'] ?? '') !== 'admin') {
    die("Brak dostępu.");
}

$items = Order::getItems($orderId);

$pageTitle = "Zamówienie #".$orderId;
include __DIR__ . "/../includes/header.php";
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🎲 Szybka Kostka</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="orders.php">Moje zamówienia</a>
      <a class="btn btn-outline-dark" href="products.php">Produkty</a>
    </div>
  </div>
</nav>

<div class="card p-4 mb-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1 class="h4 mb-1">Zamówienie #<?= (int)$order['id'] ?></h1>
      <div class="text-muted small">Data: <?= e($order['created_at']) ?></div>
    </div>
    <span class="badge text-bg-dark fs-6"><?= e($order['status']) ?></span>
  </div>

  <hr>

  <h2 class="h6 mb-2">Produkty</h2>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Nazwa</th>
          <th style="width:120px;">Cena</th>
          <th style="width:120px;">Ilość</th>
          <th style="width:140px;">Wartość</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($items as $it): ?>
          <tr>
            <td><?= e($it['product_name']) ?></td>
            <td><?= number_format((float)$it['unit_price'], 2) ?> zł</td>
            <td><?= (int)$it['quantity'] ?></td>
            <td class="fw-bold"><?= number_format((float)$it['unit_price'] * (int)$it['quantity'], 2) ?> zł</td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center">
    <div class="text-muted">Dane klienta: <b><?= e($order['name']) ?></b> (<?= e($order['email']) ?>)</div>
    <div class="h5 mb-0">Suma: <span class="fw-bold"><?= number_format((float)$order['total_price'], 2) ?> zł</span></div>
  </div>
</div>

<div class="d-flex gap-2">
  <a class="btn btn-primary" href="invoice.php?id=<?= (int)$order['id'] ?>">📄 Podgląd faktury</a>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
