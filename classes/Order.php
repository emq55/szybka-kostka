<?php
class Order {
    public static function create(int $userId, array $cart): int {
        $pdo = Database::connect();
        $pdo->beginTransaction();

        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['price'] * $item['qty']);
        }

        $stmt = $pdo->prepare("INSERT INTO orders(user_id,total_price,status) VALUES(?,?,'Nowe')");
        $stmt->execute([$userId, $total]);
        $orderId = (int)$pdo->lastInsertId();

        $stmtItem = $pdo->prepare("
          INSERT INTO order_items(order_id, product_id, product_name, unit_price, quantity)
          VALUES(?,?,?,?,?)
        ");

        foreach ($cart as $item) {
            $stmtItem->execute([
                $orderId,
                $item['id'],
                $item['name'],
                $item['price'],
                $item['qty']
            ]);
        }

        $pdo->commit();
        return $orderId;
    }

    public static function getUserOrders(int $userId): array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getAll(): array {
        $pdo = Database::connect();
        $stmt = $pdo->query("
          SELECT o.*, u.email, u.name
          FROM orders o
          JOIN users u ON o.user_id=u.id
          ORDER BY o.id DESC
        ");
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $orderId, string $status): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
        return $stmt->execute([$status, $orderId]);
    }

    public static function getById(int $orderId): ?array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
          SELECT o.*, u.name, u.email, u.phone, u.address
          FROM orders o
          JOIN users u ON o.user_id = u.id
          WHERE o.id = ?
          LIMIT 1
        ");
        $stmt->execute([$orderId]);
        $o = $stmt->fetch();
        return $o ?: null;
    }

    public static function getItems(int $orderId): array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
          SELECT * FROM order_items
          WHERE order_id=?
          ORDER BY id ASC
        ");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}
