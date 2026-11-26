<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

/**
 * Controlador principal del catálogo de la tienda.
 */
final class HomeController extends Controller
{
    public function index(): void
    {
        $categorySlug = isset($_GET['categoria']) ? trim((string) $_GET['categoria']) : null;
        $search = isset($_GET['q']) ? trim((string) $_GET['q']) : null;

        $categoryModel = new Category();
        $productModel = new Product();

        $categories = $categoryModel->all();
        $products = $productModel->catalog($categorySlug, $search);

        $this->view('home/index', [
            'title' => 'Catálogo',
            'categories' => $categories,
            'products' => $products,
            'activeCategory' => $categorySlug,
            'search' => $search,
        ]);
    }
}
