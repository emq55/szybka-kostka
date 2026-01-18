<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

setcookie("remember_me", "", time()-3600, "/");
User::logout();

setFlash("success", "Wylogowano ✅");
header("Location: login.php", true, 302);
exit;
