<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
requireAdmin();

$pageTitle = "Panel admina";
include __DIR__ . "/../includes/header.php";
?>
<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Panel admina</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="../public/index.php">Sklep</a>
      <a class="btn btn-outline-dark" href="orders_manage.php">Zamówienia</a>
      <a class="btn btn-outline-dark" href="products_manage.php">Produkty</a>
    </div>
  </div>
</nav>

<div class="card p-4">
  <h1 class="h4 mb-3">Admin – Szybka Kostka</h1>

  <div class="list-group">
    <a class="list-group-item list-group-item-action" href="products_manage.php">📦 Zarządzanie produktami</a>
    <a class="list-group-item list-group-item-action" href="orders_manage.php">🧾 Zamówienia klientów</a>
    <a class="list-group-item list-group-item-action" href="serverinfo.php">🖥 Informacje o serwerze</a>
    <a class="list-group-item list-group-item-action" href="logs.php">📝 Logi odwiedzin</a>
    <a class="list-group-item list-group-item-action" href="export_orders.php">⬇ Eksport zamówień CSV</a>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
