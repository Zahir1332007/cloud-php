<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

use App\Config\Config;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\HomeController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;
use App\Core\Router;
use App\Core\Security;

Config::load(BASE_PATH . '/.env');
Security::startSession();

$router = new Router();

// Catálogo y productos
$router->get('/', [HomeController::class, 'index']);
$router->get('/producto/{slug}', [ProductController::class, 'show']);

// Carrito
$router->get('/carrito', [CartController::class, 'index']);
$router->post('/carrito/agregar', [CartController::class, 'add']);
$router->post('/carrito/actualizar', [CartController::class, 'update']);
$router->post('/carrito/eliminar', [CartController::class, 'remove']);

// Autenticación
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/registro', [AuthController::class, 'showRegister']);
$router->post('/registro', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

// Checkout y pedidos
$router->get('/checkout', [OrderController::class, 'checkout']);
$router->post('/checkout', [OrderController::class, 'store']);
$router->get('/mis-pedidos', [OrderController::class, 'myOrders']);
$router->get('/mis-pedidos/{id}', [OrderController::class, 'show']);

// Administración
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/productos/nuevo', [AdminController::class, 'createProductForm']);
$router->post('/admin/productos', [AdminController::class, 'storeProduct']);
$router->get('/admin/productos/{id}/editar', [AdminController::class, 'editProductForm']);
$router->post('/admin/productos/{id}/actualizar', [AdminController::class, 'updateProduct']);
$router->post('/admin/productos/{id}/eliminar', [AdminController::class, 'deleteProduct']);
$router->post('/admin/pedidos/{id}/estado', [AdminController::class, 'updateOrderStatus']);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router->dispatch($method, $uriPath);
