<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";
requireAdmin();

$msg = "";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $category = trim($_POST['category'] ?? 'Akcesoria');

    $imagePath = null;

    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['image']['tmp_name'];
        $orig = $_FILES['image']['name'];

        $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($ext, $allowed)) {
            $newName = uniqid("prod_", true) . "." . $ext;
            $dest = __DIR__ . "/../uploads/products/" . $newName;
            move_uploaded_file($tmp, $dest);

            $imagePath = "/szybka_kostka/uploads/products/" . $newName;
        } else {
            $msg = "Nieprawidłowy format pliku!";
        }
    }

    if($name && $desc && $price > 0 && $msg === "") {
        Product::create([
            'name' => $name,
            'description' => $desc,
            'price' => $price,
            'stock' => $stock,
            'category' => $category,
            'image_path' => $imagePath
        ]);

        setFlash("success", "Dodano produkt ✅");
        header("Location: products_manage.php", true, 302);
        exit;
    } else {
        if(!$msg) $msg = "Uzupełnij poprawnie dane produktu.";
    }
}

$pageTitle = "Dodaj produkt";
include __DIR__ . "/../includes/header.php";
?>

<nav class="navbar navbar-expand-lg bg-white p-3 mb-4 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">Panel admina</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="products_manage.php">Produkty</a>
    </div>
  </div>
</nav>

<?php if($msg): ?>
  <div class="alert alert-danger"><?= e($msg) ?></div>
<?php endif; ?>

<div class="card p-4">
  <h1 class="h5 mb-3">Dodaj produkt</h1>

  <form method="POST" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nazwa</label>
      <input class="form-control" name="name">
    </div>

    <div class="col-md-6">
      <label class="form-label">Kategoria</label>
      <input class="form-control" name="category" value="Kości">
    </div>

    <div class="col-12">
      <label class="form-label">Opis</label>
      <textarea class="form-control" name="description" rows="4"></textarea>
    </div>

    <div class="col-md-4">
      <label class="form-label">Cena</label>
      <input class="form-control" name="price" type="number" step="0.01">
    </div>

    <div class="col-md-4">
      <label class="form-label">Stan</label>
      <input class="form-control" name="stock" type="number">
    </div>

    <div class="col-md-4">
      <label class="form-label">Zdjęcie</label>
      <input class="form-control" type="file" name="image">
    </div>

    <div class="col-12">
      <button class="btn btn-primary">Zapisz</button>
    </div>
  </form>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
