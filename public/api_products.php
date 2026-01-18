<?php
require_once __DIR__ . "/../includes/db.php";

header("Content-Type: application/json; charset=utf-8");

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = trim($_GET['sort'] ?? '');

$data = Product::search($q ?: null, $category ?: null, $sort ?: null);

echo json_encode([
    "status" => "ok",
    "count" => count($data),
    "products" => $data
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;
