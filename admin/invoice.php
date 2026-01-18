<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$orderId = (int)($_GET['id'] ?? 0);
$order = Order::getById($orderId);
if(!$order) die("Brak zamówienia.");

$items = Order::getItems($orderId);

$pageTitle = "Faktura #".$orderId;
include __DIR__ . "/../includes/header.php";
?>

<div class="card p-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h1 class="h4 mb-1">Faktura / paragon</h1>
      <div class="text-muted small">Sklep: <b>Szybka Kostka</b></div>
      <div class="text-muted small">Nr: <?= (int)$order['id'] ?></div>
      <div class="text-muted small">Data: <?= e($order['created_at']) ?></div>
    </div>

    <div class="text-end">
      <button class="btn btn-dark" onclick="window.print()">🖨 Drukuj</button>
    </div>
  </div>

  <hr>

  <h2 class="h6">Dane klienta</h2>
  <p class="mb-2">
    <b><?= e($order['name']) ?></b><br>
    Email: <?= e($order['email']) ?><br>
    Telefon: <?= e($order['phone'] ?? '-') ?><br>
    Adres: <?= e($order['address'] ?? '-') ?>
  </p>

  <hr>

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
    <div class="h5">
      Razem do zapłaty: <span class="fw-bold"><?= number_format((float)$order['total_price'], 2) ?> zł</span>
    </div>
  </div>

  <div class="text-muted small mt-3">
    Dziękujemy za zakupy w sklepie „Szybka Kostka”! 🎲
  </div>
</div>

<div class="mt-3">
  <a href="order_view.php?id=<?= (int)$orderId ?>" class="btn btn-outline-dark">← Wróć</a>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
