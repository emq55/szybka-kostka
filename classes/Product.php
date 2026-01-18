<?php
class Product {
    public static function getAllActive(?string $category = null): array {
        $pdo = Database::connect();

        if ($category) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE is_active=1 AND category=? ORDER BY id DESC");
            $stmt->execute([$category]);
        } else {
            $stmt = $pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY id DESC");
        }
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        $p = $stmt->fetch();
        return $p ?: null;
    }

    public static function create(array $data): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
          INSERT INTO products(name,description,price,stock,category,image_path,is_active)
          VALUES(?,?,?,?,?,?,1)
        ");
        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['category'],
            $data['image_path']
        ]);
    }

    public static function update(int $id, array $data): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("
          UPDATE products SET name=?, description=?, price=?, stock=?, category=?, image_path=? WHERE id=?
        ");
        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['category'],
            $data['image_path'],
            $id
        ]);
    }

    public static function delete(int $id): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        return $stmt->execute([$id]);
    }

    public static function search(?string $q, ?string $category, ?string $sort): array {
        $pdo = Database::connect();

        $sql = "SELECT * FROM products WHERE is_active=1";
        $params = [];

        if ($q) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%" . $q . "%";
            $params[] = "%" . $q . "%";
        }

        if ($category) {
            $sql .= " AND category=?";
            $params[] = $category;
        }

        if ($sort === "price_asc") {
            $sql .= " ORDER BY price ASC";
        } elseif ($sort === "price_desc") {
            $sql .= " ORDER BY price DESC";
        } else {
            $sql .= " ORDER BY id DESC";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getCategories(): array {
        $pdo = Database::connect();
        $stmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
        return array_map(fn($r) => $r['category'], $stmt->fetchAll());
    }
}
