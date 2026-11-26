<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

/**
 * Controlador del panel administrativo (productos y pedidos).
 */
final class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireAdmin();

        $productModel = new Product();
        $orderModel = new Order();

        $stats = $orderModel->stats();
        $stats['total_products'] = $productModel->countAll();

        $products = $productModel->allForAdmin();
        $orders = $orderModel->allForAdmin();

        $this->view('admin/dashboard', [
            'title' => 'Panel Administrativo',
            'stats' => $stats,
            'products' => $products,
            'orders' => $orders,
        ]);
    }

    public function createProductForm(): void
    {
        $this->requireAdmin();
        $categories = (new Category())->all();

        $this->view('admin/product_form', [
            'title' => 'Nuevo Producto',
            'categories' => $categories,
            'product' => null,
        ]);
    }

    public function storeProduct(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $data = $this->extractProductInput();
        if ($data === null) {
            Security::setFlash('error', 'Verifica los campos del producto (nombre, precio y stock válidos).');
            $this->redirect('/admin/productos/nuevo');
        }

        $productModel = new Product();
        $productModel->create($data);

        Security::setFlash('success', 'Producto creado correctamente.');
        $this->redirect('/admin');
    }

    public function editProductForm(string $id): void
    {
        $this->requireAdmin();
        $product = (new Product())->findById((int) $id);

        if (!$product) {
            Security::setFlash('error', 'Producto no encontrado.');
            $this->redirect('/admin');
        }

        $categories = (new Category())->all();
        $this->view('admin/product_form', [
            'title' => 'Editar Producto',
            'categories' => $categories,
            'product' => $product,
        ]);
    }

    public function updateProduct(string $id): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $data = $this->extractProductInput();
        if ($data === null) {
            Security::setFlash('error', 'Datos inválidos al actualizar el producto.');
            $this->redirect('/admin/productos/' . (int) $id . '/editar');
        }

        $productModel = new Product();
        $productModel->update((int) $id, $data);

        Security::setFlash('success', 'Producto actualizado.');
        $this->redirect('/admin');
    }

    public function deleteProduct(string $id): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        (new Product())->delete((int) $id);
        Security::setFlash('success', 'Producto desactivado del catálogo.');
        $this->redirect('/admin');
    }

    public function updateOrderStatus(string $id): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $status = (string) ($_POST['status'] ?? '');
        if ((new Order())->updateStatus((int) $id, $status)) {
            Security::setFlash('success', 'Estado del pedido #' . (int) $id . ' actualizado.');
        } else {
            Security::setFlash('error', 'Estado inválido.');
        }

        $this->redirect('/admin');
    }

    private function extractProductInput(): ?array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $description = trim((string) ($_POST['description'] ?? ''));
        $price = (float) ($_POST['price'] ?? -1);
        $stock = (int) ($_POST['stock'] ?? -1);
        $imageUrl = trim((string) ($_POST['image_url'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if ($name === '' || $categoryId <= 0 || $price < 0 || $stock < 0) {
            return null;
        }

        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        $slug .= '-' . substr(bin2hex(random_bytes(2)), 0, 4);

        return [
            'category_id' => $categoryId,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'price' => round($price, 2),
            'stock' => $stock,
            'image_url' => $imageUrl !== '' ? $imageUrl : null,
            'is_active' => $isActive,
        ];
    }
}
