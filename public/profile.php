<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireLogin();

$user = User::getById((int)$_SESSION['user_id']);
$msg = "";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if($name) {
        User::updateProfile((int)$_SESSION['user_id'], $name, $phone ?: null, $address ?: null);
        setFlash("success", "Zapisano zmiany ✅");
        header("Location: profile.php", true, 302);
        exit;
    } else {
        $msg = "Imię jest wymagane.";
    }
}

$pageTitle = "Profil";
include __DIR__ . "/../includes/header.php";
$flash = getFlash();
$user = User::getById((int)$_SESSION['user_id']);
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">🎲 Szybka Kostka</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="index.php">Strona główna</a>
      <a class="btn btn-outline-dark" href="orders.php">Zamówienia</a>
    </div>
  </div>
</nav>

<?php if($flash): ?>
  <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>

<?php if($msg): ?>
  <div class="alert alert-danger"><?= e($msg) ?></div>
<?php endif; ?>

<div class="card p-4" style="max-width:760px; margin:0 auto;">
  <h1 class="h4 mb-3">Profil</h1>

  <form method="POST" class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Imię</label>
      <input class="form-control" name="name" value="<?= e($user['name']) ?>">
    </div>

    <div class="col-md-6">
      <label class="form-label">Telefon</label>
      <input class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>">
    </div>

    <div class="col-12">
      <label class="form-label">Adres</label>
      <input class="form-control" name="address" value="<?= e($user['address'] ?? '') ?>">
    </div>

    <div class="col-12">
      <button class="btn btn-primary">Zapisz</button>
    </div>
  </form>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
