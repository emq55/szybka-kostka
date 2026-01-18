<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$id = (int)($_GET['id'] ?? 0);
$product = Product::getById($id);
if(!$product) {
    die("Brak produktu.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, (int)($_POST['qty'] ?? 1));

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    $_SESSION['cart'][$id] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => (float)$product['price'],
        'qty' => $qty
    ];

    setFlash("success", "Dodano do koszyka ✅");
    header("Location: cart.php", true, 302);
    exit;
}

$pageTitle = $product['name'];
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

<div class="row g-4">
  <div class="col-md-6">
    <div class="card p-3">
      <?php if(!empty($product['image_path'])): ?>
        <img src="<?= e($product['image_path']) ?>" class="img-fluid rounded-3" style="height:320px; width:100%; object-fit:cover;">
      <?php else: ?>
        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height:320px;">
          <span class="text-muted">Brak zdjęcia</span>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-4 h-100">
      <span class="badge text-bg-dark mb-2"><?= e($product['category']) ?></span>
      <h1 class="h4"><?= e($product['name']) ?></h1>
      <p class="text-muted"><?= e($product['description']) ?></p>
      <div class="h5 mb-3"><?= number_format((float)$product['price'], 2) ?> zł</div>

      <form method="POST" class="d-flex gap-2 align-items-center">
        <input class="form-control" style="max-width: 120px;" type="number" name="qty" value="1" min="1">
        <button class="btn btn-primary btn-lg">Dodaj do koszyka</button>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
