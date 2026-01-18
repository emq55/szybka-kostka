<?php
class User {
    public static function register(string $name, string $email, string $password): bool {
        $pdo = Database::connect();
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users(role,name,email,password_hash) VALUES('client',?,?,?)");
        return $stmt->execute([$name, $email, $hash]);
    }

    public static function login(string $email, string $password): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) return false;
        if (!password_verify($password, $user['password_hash'])) return false;

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        return true;
    }

    public static function logout(): void {
        session_destroy();
    }

    public static function getById(int $id): ?array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT id, role, name, email, phone, address FROM users WHERE id=?");
        $stmt->execute([$id]);
        $u = $stmt->fetch();
        return $u ?: null;
    }

    public static function updateProfile(int $id, string $name, ?string $phone, ?string $address): bool {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
        return $stmt->execute([$name, $phone, $address, $id]);
    }
}
