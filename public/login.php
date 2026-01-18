<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$msg = "";
$flash = getFlash();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if(User::login($email, $pass)) {
        if($remember) {
            setcookie("remember_me", "1", time()+7*24*3600, "/");
        }
        setFlash("success", "Zalogowano pomyślnie ✅");
        header("Location: index.php", true, 302);
        exit;
    } else {
        $msg = "Błędny email lub hasło.";
    }
}

$pageTitle = "Logowanie";
include __DIR__ . "/../includes/header.php";
?>

<div class="card p-4" style="max-width:520px; margin:0 auto;">
  <h1 class="h4 mb-3">Logowanie</h1>

  <?php if($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <?php if($msg): ?>
    <div class="alert alert-danger"><?= e($msg) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" name="email">
    </div>

    <div class="mb-3">
      <label class="form-label">Hasło</label>
      <input class="form-control" type="password" name="password">
    </div>

    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" name="remember" id="remember">
      <label class="form-check-label" for="remember">Zapamiętaj mnie (cookie)</label>
    </div>

    <button class="btn btn-primary w-100">Zaloguj</button>
  </form>

  <div class="text-center mt-3">
    <a href="register.php">Nie masz konta? Zarejestruj się</a>
  </div>

  <div class="text-center mt-2 text-muted small">
    Admin: admin@szybkakostka.pl / admin123
  </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
