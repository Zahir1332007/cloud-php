<?php
use App\Core\Security;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title ?? 'Tienda') ?> | <?= Security::e($appName) ?></title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
<header class="navbar">
    <div class="container navbar-inner">
        <a href="/" class="brand">
            <span class="brand-badge">N</span>
            <span><?= Security::e($appName) ?></span>
        </a>

        <form action="/" method="GET" class="search-form">
            <input type="search" name="q" placeholder="Buscar productos..." value="<?= Security::e($_GET['q'] ?? '') ?>">
            <button type="submit">Buscar</button>
        </form>

        <nav class="nav-links">
            <a href="/">Catálogo</a>
            <a href="/carrito" class="cart-link">
                Carrito <span class="badge"><?= (int) $cartCount ?></span>
            </a>
            <?php if ($currentUser): ?>
                <a href="/mis-pedidos">Mis Pedidos</a>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <a href="/admin" class="nav-admin">Admin</a>
                <?php endif; ?>
                <form action="/logout" method="POST" class="inline-form">
                    <?= Security::csrfField() ?>
                    <button type="submit" class="btn-link">Salir (<?= Security::e($currentUser['name']) ?>)</button>
                </form>
            <?php else: ?>
                <a href="/login">Ingresar</a>
                <a href="/registro" class="btn btn-primary btn-sm">Registrarse</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">
    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= Security::e($flash['type']) ?>">
            <?= Security::e($flash['message']) ?>
        </div>
    <?php endif; ?>
