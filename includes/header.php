<?php
// /includes/header.php
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? "Szybka Kostka") ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background: #f6f7fb; }
    .card { border: none; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
    .navbar { border-radius: 16px; }
    .btn { border-radius: 12px; }
    .badge { border-radius: 10px; }
    .hero {
      background: linear-gradient(135deg, #111827, #374151);
      color: #fff;
      border-radius: 18px;
      padding: 18px;
    }
  </style>
</head>
<body>
<div class="container py-4">
