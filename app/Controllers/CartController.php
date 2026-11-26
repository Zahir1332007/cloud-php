<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Product;

/**
 * Controlador del carrito de compras en sesión.
 */
final class CartController extends Controller
{
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $total = 0.0;

        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        $this->view('cart/index', [
            'title' => 'Carrito de Compras',
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    public function add(): void
    {
        $this->requireCsrf();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

        $productModel = new Product();
        $product = $productModel->findById($productId);

        if (!$product || (int) $product['is_active'] !== 1) {
            Security::setFlash('error', 'El producto no está disponible.');
            $this->redirect('/');
        }

        if ((int) $product['stock'] <= 0) {
            Security::setFlash('error', 'Producto sin stock disponible.');
            $this->redirect('/producto/' . $product['slug']);
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $currentQty = $_SESSION['cart'][$productId]['quantity'] ?? 0;
        $newQty = min((int) $product['stock'], $currentQty + $quantity);

        $_SESSION['cart'][$productId] = [
            'product_id' => (int) $product['id'],
            'name' => $product['name'],
            'slug' => $product['slug'],
            'price' => (float) $product['price'],
            'image_url' => $product['image_url'],
            'stock' => (int) $product['stock'],
            'quantity' => $newQty,
        ];

        Security::setFlash('success', 'Producto agregado al carrito.');
        $this->redirect('/carrito');
    }

    public function update(): void
    {
        $this->requireCsrf();

        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);

        if (isset($_SESSION['cart'][$productId])) {
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$productId]);
            } else {
                $maxStock = (int) ($_SESSION['cart'][$productId]['stock'] ?? $quantity);
                $_SESSION['cart'][$productId]['quantity'] = min($quantity, $maxStock);
            }
            Security::setFlash('success', 'Carrito actualizado.');
        }

        $this->redirect('/carrito');
    }

    public function remove(): void
    {
        $this->requireCsrf();

        $productId = (int) ($_POST['product_id'] ?? 0);
        unset($_SESSION['cart'][$productId]);

        Security::setFlash('success', 'Producto eliminado del carrito.');
        $this->redirect('/carrito');
    }
}
