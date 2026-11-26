<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;

/**
 * Controlador base con renderizado de vistas, redirecciones y validación CSRF.
 */
abstract class Controller
{
    protected function view(string $viewPath, array $data = []): void
    {
        $fullPath = BASE_PATH . '/app/Views/' . $viewPath . '.php';
        if (!is_file($fullPath)) {
            http_response_code(500);
            echo 'Vista no encontrada.';
            return;
        }

        $appName = Config::get('APP_NAME', 'NovaStore');
        $currentUser = Security::user();
        $flash = Security::getFlash();
        $cartCount = array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));

        extract($data, EXTR_SKIP);

        require BASE_PATH . '/app/Views/layouts/header.php';
        require $fullPath;
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    protected function requireCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? null;
        if (!Security::verifyCsrf($token)) {
            http_response_code(403);
            Security::setFlash('error', 'Token de seguridad inválido. Intenta nuevamente.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            $this->redirect($referer);
        }
    }

    protected function requireAuth(): void
    {
        if (!Security::isAuthenticated()) {
            Security::setFlash('error', 'Debes iniciar sesión para continuar.');
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        if (!Security::isAdmin()) {
            http_response_code(403);
            Security::setFlash('error', 'Acceso restringido a administradores.');
            $this->redirect('/');
        }
    }
}
