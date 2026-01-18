<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
requireAdmin();

$orderId = (int)($_GET['id'] ?? 0);
$order = Order::getById($orderId);
if(!$order) die("Brak zamówienia.");
$items = Order::getItems($orderId);

header("Content-Type: text/html; charset=utf-8");
header("Content-Disposition: attachment; filename=faktura_" . $orderId . ".html");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Faktura <?= (int)$orderId ?></title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f2f2f2; }
    .right { text-align:right; }
  </style>
</head>
<body>
  <h2>Faktura / paragon - Szybka Kostka</h2>
  <p><b>Nr:</b> <?= (int)$order['id'] ?> | <b>Data:</b> <?= htmlspecialchars($order['created_at']) ?></p>

  <h3>Dane klienta</h3>
  <p>
    <b><?= htmlspecialchars($order['name']) ?></b><br>
    Email: <?= htmlspecialchars($order['email']) ?><br>
    Telefon: <?= htmlspecialchars($order['phone'] ?? '-') ?><br>
    Adres: <?= htmlspecialchars($order['address'] ?? '-') ?>
  </p>

  <h3>Pozycje</h3>
  <table>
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
          <td><?= htmlspecialchars($it['product_name']) ?></td>
          <td class="right"><?= number_format((float)$it['unit_price'], 2) ?> zł</td>
          <td class="right"><?= (int)$it['quantity'] ?></td>
          <td class="right"><?= number_format((float)$it['unit_price'] * (int)$it['quantity'], 2) ?> zł</td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p class="right"><b>Razem:</b> <?= number_format((float)$order['total_price'], 2) ?> zł</p>
</body>
</html>
