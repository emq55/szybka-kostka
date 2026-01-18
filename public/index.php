<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
logVisit();

$pageTitle = "Szybka Kostka - sklep internetowy";
include __DIR__ . "/../includes/header.php";

$flash = getFlash();
?>
<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🎲 Szybka Kostka</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="products.php">Produkty</a>
      <a class="btn btn-outline-dark" href="cart.php">Koszyk</a>

      <?php if(isset($_SESSION['user_id'])): ?>
        <a class="btn btn-outline-primary" href="orders.php">Zamówienia</a>
        <a class="btn btn-outline-primary" href="profile.php">Profil</a>
        <a class="btn btn-outline-secondary" href="logout.php">Wyloguj</a>
        <?php if(($_SESSION['role'] ?? '') === 'admin'): ?>
          <a class="btn btn-dark" href="../admin/dashboard.php">Admin</a>
        <?php endif; ?>
      <?php else: ?>
        <a class="btn btn-primary" href="login.php">Logowanie</a>
        <a class="btn btn-outline-primary" href="register.php">Rejestracja</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<?php if($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<div class="hero mb-4">
  <h1 class="h2 mb-1">Sklep internetowy „Szybka Kostka”</h1>
  <p class="mb-0 opacity-75">
    Kości RPG, gry planszowe, akcesoria i gadżety – szybko, prosto i wygodnie.
  </p>
</div>

<div class="row g-4">
  <div class="col-md-6">
    <div class="card p-4">
      <h2 class="h5">✅ Dla klientów</h2>
      <ul class="mb-0">
        <li>konto, logowanie, profil</li>
        <li>koszyk w sesji</li>
        <li>zamówienia i historia</li>
      </ul>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-4">
      <h2 class="h5">✅ Dla sprzedawcy</h2>
      <ul class="mb-0">
        <li>panel admina</li>
        <li>dodawanie produktów + upload zdjęć</li>
        <li>zmiana statusów zamówień</li>
      </ul>
    </div>
  </div>
</div>

<div class="text-center mt-4">
  <a class="btn btn-lg btn-primary" href="products.php">Przeglądaj produkty</a>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
