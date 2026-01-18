<?php
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php", true, 302);
        exit;
    }
}

function requireAdmin() {
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: " . BASE_URL . "/login.php", true, 302);
        exit;
    }
}
