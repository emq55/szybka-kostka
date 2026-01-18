<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$msg = "";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if($name && $email && $pass) {
        try {
            User::register($name, $email, $pass);
            setFlash("success", "Konto utworzone ✅ Teraz możesz się zalogować.");
            header("Location: login.php", true, 302);
            exit;
        } catch(Exception $e) {
            $msg = "Błąd rejestracji (email może być zajęty).";
        }
    } else {
        $msg = "Uzupełnij wszystkie pola.";
    }
}

$pageTitle = "Rejestracja";
include __DIR__ . "/../includes/header.php";
?>

<div class="card p-4" style="max-width:520px; margin:0 auto;">
  <h1 class="h4 mb-3">Rejestracja</h1>

  <?php if($msg): ?>
    <div class="alert alert-danger"><?= e($msg) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Imię</label>
      <input class="form-control" name="name">
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" name="email">
    </div>

    <div class="mb-3">
      <label class="form-label">Hasło</label>
      <input class="form-control" type="password" name="password">
    </div>

    <button class="btn btn-primary w-100">Załóż konto</button>
  </form>

  <div class="text-center mt-3">
    <a href="login.php">Masz konto? Zaloguj się</a>
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
