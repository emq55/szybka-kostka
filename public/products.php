<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = trim($_GET['sort'] ?? '');

$products = Product::search($q ?: null, $category ?: null, $sort ?: null);
$categories = Product::getCategories();

$pageTitle = "Produkty - Szybka Kostka";
include __DIR__ . "/../includes/header.php";
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🎲 Szybka Kostka</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="cart.php">Koszyk</a>

      <?php if(isset($_SESSION['user_id'])): ?>
        <a class="btn btn-outline-primary" href="profile.php">Profil</a>
        <a class="btn btn-outline-secondary" href="logout.php">Wyloguj</a>
        <?php if(($_SESSION['role'] ?? '') === 'admin'): ?>
          <a class="btn btn-dark" href="../admin/dashboard.php">Admin</a>
        <?php endif; ?>
      <?php else: ?>
        <a class="btn btn-primary" href="login.php">Zaloguj</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="hero mb-4">
  <h1 class="h3 mb-1">Produkty</h1>
  <p class="mb-0 opacity-75">Wyszukuj, filtruj i sortuj ofertę sklepu „Szybka Kostka”.</p>
</div>

<form class="row g-3 mb-4" method="GET">
  <div class="col-md-5">
    <input class="form-control" name="q" placeholder="Szukaj np. kości, mata..." value="<?= e($q) ?>">
  </div>

  <div class="col-md-3">
    <select class="form-select" name="category">
      <option value="">Wszystkie kategorie</option>
      <?php foreach($categories as $cat): ?>
        <option value="<?= e($cat) ?>" <?= $cat === $category ? 'selected' : '' ?>>
          <?= e($cat) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-3">
    <select class="form-select" name="sort">
      <option value="">Sortowanie domyślne</option>
      <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Cena rosnąco</option>
      <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Cena malejąco</option>
    </select>
  </div>

  <div class="col-md-1 d-grid">
    <button class="btn btn-dark">OK</button>
  </div>
</form>

<div class="row g-4">
  <?php foreach($products as $p): ?>
    <div class="col-md-4">
      <div class="card p-3 h-100">
        <div class="mb-2">
          <?php if(!empty($p['image_path'])): ?>
            <img src="<?= e($p['image_path']) ?>" class="img-fluid rounded-3" style="height:180px; width:100%; object-fit:cover;">
          <?php else: ?>
            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="height:180px;">
              <span class="text-muted">Brak zdjęcia</span>
            </div>
          <?php endif; ?>
        </div>

        <div class="d-flex justify-content-between align-items-start">
          <h2 class="h5 mb-1"><?= e($p['name']) ?></h2>
          <span class="badge text-bg-dark"><?= e($p['category']) ?></span>
        </div>

        <p class="text-muted small mb-3"><?= e(mb_strimwidth($p['description'], 0, 90, "...")) ?></p>

        <div class="d-flex justify-content-between align-items-center mt-auto">
          <div class="fw-bold"><?= number_format((float)$p['price'], 2) ?> zł</div>
          <a class="btn btn-primary" href="product.php?id=<?= (int)$p['id'] ?>">Zobacz</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
