<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

/**
 * Controlador de detalle de producto.
 */
final class ProductController extends Controller
{
    public function show(string $slug): void
    {
        $productModel = new Product();
        $product = $productModel->findBySlug($slug);

        if (!$product) {
            http_response_code(404);
            require BASE_PATH . '/app/Views/errors/404.php';
            return;
        }

        $this->view('products/show', [
            'title' => $product['name'],
            'product' => $product,
        ]);
    }
}
