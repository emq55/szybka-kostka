<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$products = Product::getAllActive();

$pageTitle = "Produkty - admin";
include __DIR__ . "/../includes/header.php";
$flash = getFlash();
?>
<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Panel admina</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="dashboard.php">Panel</a>
      <a class="btn btn-primary" href="product_add.php">➕ Dodaj produkt</a>
    </div>
  </div>
</nav>

<?php if($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<div class="card p-4">
  <h1 class="h5 mb-3">Produkty</h1>

  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nazwa</th>
          <th>Kategoria</th>
          <th>Cena</th>
          <th>Stan</th>
          <th>Akcja</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($products as $p): ?>
        <tr>
          <td>#<?= (int)$p['id'] ?></td>
          <td><?= e($p['name']) ?></td>
          <td><span class="badge text-bg-dark"><?= e($p['category']) ?></span></td>
          <td><?= number_format((float)$p['price'], 2) ?> zł</td>
          <td><?= (int)$p['stock'] ?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="product_edit.php?id=<?= (int)$p['id'] ?>">Edytuj</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
