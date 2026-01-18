<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$pageTitle = "Koszyk";
include __DIR__ . "/../includes/header.php";

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $rid = (int)$_POST['remove_id'];
        unset($_SESSION['cart'][$rid]);
        setFlash("success", "Usunięto produkt z koszyka.");
        header("Location: cart.php", true, 302);
        exit;
    }

    if (isset($_POST['update_id'], $_POST['qty'])) {
        $uid = (int)$_POST['update_id'];
        $qty = max(1, (int)$_POST['qty']);
        if (isset($_SESSION['cart'][$uid])) {
            $_SESSION['cart'][$uid]['qty'] = $qty;
        }
        setFlash("success", "Zaktualizowano ilość.");
        header("Location: cart.php", true, 302);
        exit;
    }
}

$flash = getFlash();

$total = 0;
foreach($cart as $c) $total += $c['price'] * $c['qty'];
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🎲 Szybka Kostka</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="products.php">Produkty</a>
      <a class="btn btn-outline-dark" href="index.php">Strona główna</a>
    </div>
  </div>
</nav>

<?php if($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<div class="card p-4">
  <h1 class="h4 mb-3">🛒 Koszyk</h1>

  <?php if(empty($cart)): ?>
    <p class="text-muted mb-0">Koszyk jest pusty.</p>
  <?php else: ?>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Produkt</th>
            <th style="width:140px;">Cena</th>
            <th style="width:160px;">Ilość</th>
            <th style="width:140px;">Wartość</th>
            <th style="width:120px;">Akcja</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($cart as $item): ?>
            <tr>
              <td><?= e($item['name']) ?></td>
              <td><?= number_format((float)$item['price'], 2) ?> zł</td>
              <td>
                <form method="POST" class="d-flex gap-2">
                  <input type="hidden" name="update_id" value="<?= (int)$item['id'] ?>">
                  <input type="number" class="form-control" name="qty" min="1" value="<?= (int)$item['qty'] ?>">
                  <button class="btn btn-outline-primary">OK</button>
                </form>
              </td>
              <td class="fw-bold">
                <?= number_format((float)$item['price'] * (int)$item['qty'], 2) ?> zł
              </td>
              <td>
                <form method="POST">
                  <input type="hidden" name="remove_id" value="<?= (int)$item['id'] ?>">
                  <button class="btn btn-outline-danger btn-sm">Usuń</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center">
      <div class="h5 mb-0">Suma: <span class="fw-bold"><?= number_format($total, 2) ?> zł</span></div>

      <?php if(isset($_SESSION['user_id'])): ?>
        <form method="POST" action="order_create.php">
          <button class="btn btn-primary btn-lg">Złóż zamówienie</button>
        </form>
      <?php else: ?>
        <a href="login.php" class="btn btn-primary btn-lg">Zaloguj się aby zamówić</a>
      <?php endif; ?>
    </div>

  <?php endif; ?>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
