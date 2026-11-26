<?php

require_once __DIR__ . '/../Core/Auth.php';

class AuthController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Mostrar formulario e iniciar sesión
    public function login(): void
    {
        Auth::start();

        // Si ya inició sesión, enviarlo al sistema
        if (Auth::check()) {
            header('Location: index.php?route=dashboard');
            exit;
        }

        // Procesar formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Verificar token de seguridad CSRF
            $token = $_POST['csrf_token'] ?? '';

            if (
                empty($_SESSION['csrf_token']) ||
                !hash_equals($_SESSION['csrf_token'], $token)
            ) {
                $_SESSION['login_error'] = 'Solicitud inválida. Intenta nuevamente.';
                header('Location: index.php?route=login');
                exit;
            }

            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (Auth::attempt($this->pdo, $username, $password)) {
                header('Location: index.php?route=dashboard');
                exit;
            }

            $_SESSION['login_error'] = 'Usuario o contraseña incorrectos.';
            header('Location: index.php?route=login');
            exit;
        }

        // Crear token de seguridad
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        // Mensaje de error si el login falla
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        // Mostrar formulario
        require __DIR__ . '/../Views/auth/login.php';
    }

    // Cerrar sesión
    public function logout(): void
    {
        Auth::start();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            die('Solicitud inválida.');
        }

        Auth::logout();

        header('Location: index.php?route=login');
        exit;
    }
}