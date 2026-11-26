<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Order;
use App\Models\User;
use Throwable;

/**
 * Controlador de checkout y pedidos del cliente.
 */
final class OrderController extends Controller
{
    public function checkout(): void
    {
        $this->requireAuth();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            Security::setFlash('error', 'Tu carrito está vacío.');
            $this->redirect('/carrito');
        }

        $userModel = new User();
        $user = $userModel->findById((int) Security::user()['id']);

        $total = 0.0;
        foreach ($cart as $item) {
            $total += (float) $item['price'] * (int) $item['quantity'];
        }

        $this->view('orders/checkout', [
            'title' => 'Finalizar Compra',
            'cart' => $cart,
            'total' => $total,
            'user' => $user,
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->requireCsrf();

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            Security::setFlash('error', 'Tu carrito está vacío.');
            $this->redirect('/carrito');
        }

        $shippingName = trim((string) ($_POST['shipping_name'] ?? ''));
        $shippingAddress = trim((string) ($_POST['shipping_address'] ?? ''));
        $shippingPhone = trim((string) ($_POST['shipping_phone'] ?? ''));
        $notes = trim((string) ($_POST['notes'] ?? ''));

        if ($shippingName === '' || $shippingAddress === '' || $shippingPhone === '') {
            Security::setFlash('error', 'Completa todos los datos de envío.');
            $this->redirect('/checkout');
        }

        $orderModel = new Order();

        try {
            $orderId = $orderModel->createWithItems(
                (int) Security::user()['id'],
                [
                    'name' => $shippingName,
                    'address' => $shippingAddress,
                    'phone' => $shippingPhone,
                    'notes' => $notes !== '' ? $notes : null,
                ],
                array_values($cart)
            );

            unset($_SESSION['cart']);
            Security::setFlash('success', '¡Pedido #' . $orderId . ' registrado con éxito!');
            $this->redirect('/mis-pedidos/' . $orderId);
        } catch (Throwable $e) {
            Security::setFlash('error', $e->getMessage());
            $this->redirect('/checkout');
        }
    }

    public function myOrders(): void
    {
        $this->requireAuth();

        $orderModel = new Order();
        $orders = $orderModel->findByUser((int) Security::user()['id']);

        $this->view('orders/index', [
            'title' => 'Mis Pedidos',
            'orders' => $orders,
        ]);
    }

    public function show(string $id): void
    {
        $this->requireAuth();

        $orderModel = new Order();
        $order = $orderModel->findWithItems((int) $id);

        if (!$order || ((int) $order['user_id'] !== (int) Security::user()['id'] && !Security::isAdmin())) {
            http_response_code(404);
            require BASE_PATH . '/app/Views/errors/404.php';
            return;
        }

        $this->view('orders/show', [
            'title' => 'Pedido #' . $order['id'],
            'order' => $order,
        ]);
    }
}
