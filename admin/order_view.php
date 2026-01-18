<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$orderId = (int)($_GET['id'] ?? 0);
$order = Order::getById($orderId);
if(!$order) die("Brak zamówienia.");

$items = Order::getItems($orderId);

$pageTitle = "Admin - Zamówienie #".$orderId;
include __DIR__ . "/../includes/header.php";
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Panel admina</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="orders_manage.php">Zamówienia</a>
      <a class="btn btn-outline-dark" href="dashboard.php">Panel</a>
    </div>
  </div>
</nav>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1 class="h5 mb-1">Zamówienie #<?= (int)$order['id'] ?></h1>
      <div class="text-muted small"><?= e($order['created_at']) ?> | <?= e($order['email']) ?></div>
    </div>
    <span class="badge text-bg-dark fs-6"><?= e($order['status']) ?></span>
  </div>

  <hr>

  <h2 class="h6 mb-2">Dane klienta</h2>
  <ul class="mb-3">
    <li><b>Imię:</b> <?= e($order['name']) ?></li>
    <li><b>Email:</b> <?= e($order['email']) ?></li>
    <li><b>Telefon:</b> <?= e($order['phone'] ?? '-') ?></li>
    <li><b>Adres:</b> <?= e($order['address'] ?? '-') ?></li>
  </ul>

  <h2 class="h6 mb-2">Pozycje zamówienia</h2>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Produkt</th>
          <th>Cena</th>
          <th>Ilość</th>
          <th>Wartość</th>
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

  <div class="d-flex justify-content-end">
    <div class="h5 mb-0">
      Suma: <span class="fw-bold"><?= number_format((float)$order['total_price'], 2) ?> zł</span>
    </div>
  </div>

  <hr>

  <div class="d-flex gap-2">
    <a class="btn btn-primary" href="invoice.php?id=<?= (int)$orderId ?>">📄 Faktura</a>
    <a class="btn btn-outline-dark" href="invoice_download.php?id=<?= (int)$orderId ?>">⬇ Pobierz fakturę HTML</a>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
