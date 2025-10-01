<?php
// Сесія + підключення функцій
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

// Хелпер для підсвітки активної вкладки
function active($file){
    return basename($_SERVER['PHP_SELF']) === $file ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lillepood</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold text-dark" href="index.php">🌸 Lillepood</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="mainNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?php echo active('index.php'); ?>" href="index.php">Avaleht</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo active('products.php'); ?>" href="products.php">Tooted</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo active('cart.php'); ?>" href="cart.php">Ostukorv</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo active('contact.php'); ?>" href="contact.php">Kontakt</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
