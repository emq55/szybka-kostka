<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/functions.php";

requireLogin();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    die("Koszyk pusty.");
}

$orderId = Order::create((int)$_SESSION['user_id'], $cart);
unset($_SESSION['cart']);

setFlash("success", "Zamówienie złożone ✅ (ID: #$orderId)");
header("Location: orders.php", true, 302);
exit;
