<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\User;

/**
 * Controlador de autenticación y registro de usuarios.
 */
final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Security::isAuthenticated()) {
            $this->redirect('/');
        }
        $this->view('auth/login', ['title' => 'Iniciar Sesión']);
    }

    public function login(): void
    {
        $this->requireCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Security::setFlash('error', 'Correo o contraseña incorrectos.');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        Security::setFlash('success', 'Bienvenido, ' . $user['name'] . '.');
        $this->redirect($user['role'] === 'admin' ? '/admin' : '/');
    }

    public function showRegister(): void
    {
        if (Security::isAuthenticated()) {
            $this->redirect('/');
        }
        $this->view('auth/register', ['title' => 'Crear Cuenta']);
    }

    public function register(): void
    {
        $this->requireCsrf();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            Security::setFlash('error', 'Completa los datos correctamente (contraseña mínimo 6 caracteres).');
            $this->redirect('/registro');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            Security::setFlash('error', 'Este correo ya está registrado.');
            $this->redirect('/registro');
        }

        $userId = $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'customer',
            'phone' => $phone !== '' ? $phone : null,
            'address' => $address !== '' ? $address : null,
        ]);

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => 'customer',
        ];

        Security::setFlash('success', 'Cuenta creada correctamente.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        $this->requireCsrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
        $this->redirect('/');
    }
}
