<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireLogin();

$orderId = (int)($_GET['id'] ?? 0);
$order = Order::getById($orderId);
if(!$order) die("Brak zamówienia.");

if ((int)$order['user_id'] !== (int)$_SESSION['user_id'] && ($_SESSION['role'] ?? '') !== 'admin') {
    die("Brak dostępu.");
}

$items = Order::getItems($orderId);

$pageTitle = "Faktura #".$orderId;
include __DIR__ . "/../includes/header.php";
?>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1 class="h4 mb-1">Faktura / paragon</h1>
      <div class="text-muted small">Nr: <?= (int)$orderId ?> | Data: <?= e($order['created_at']) ?></div>
    </div>
    <button class="btn btn-dark" onclick="window.print()">🖨 Drukuj</button>
  </div>

  <hr>

  <h2 class="h6">Klient</h2>
  <p class="mb-3">
    <b><?= e($order['name']) ?></b><br>
    <?= e($order['email']) ?>
  </p>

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
      Razem: <span class="fw-bold"><?= number_format((float)$order['total_price'], 2) ?> zł</span>
    </div>
  </div>
</div>

<div class="mt-3">
  <a href="order_view.php?id=<?= (int)$orderId ?>" class="btn btn-outline-dark">← Wróć</a>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
