<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/auth.php";
requireAdmin();

header("Content-Type: text/csv; charset=utf-8");
header("Content-Disposition: attachment; filename=zamowienia.csv");

$orders = Order::getAll();

echo "ID,Klient,Email,Status,Suma,Data\n";
foreach($orders as $o) {
    echo $o['id'] . ",";
    echo '"' . str_replace('"','""',$o['name']) . '",';
    echo '"' . str_replace('"','""',$o['email']) . '",';
    echo '"' . $o['status'] . '",';
    echo $o['total_price'] . ",";
    echo $o['created_at'] . "\n";
}
exit;
