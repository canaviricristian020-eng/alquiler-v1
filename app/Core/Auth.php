
<?php

class Auth
{
    // Iniciar sesión de forma segura
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
            ]);

            session_start();
        }
    }

    // Comprobar si hay un usuario autenticado
    public static function check(): bool
    {
        self::start();
        return isset($_SESSION['user']);
    }

    // Obtener datos del usuario conectado
    public static function user(): ?array
    {
        self::start();
        return $_SESSION['user'] ?? null;
    }

    // Validar usuario y contraseña
    public static function attempt(PDO $pdo, string $username, string $password): bool
    {
        self::start();

        $stmt = $pdo->prepare("
            SELECT id, username, password_hash, full_name, role, active
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verificar que exista, esté activo y la contraseña sea correcta
        if (!$user || !$user['active'] || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Regenerar ID de sesión para mayor seguridad
        session_regenerate_id(true);

        // Guardar solo datos necesarios
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
            'role' => $user['role']
        ];

        return true;
    }

    // Cerrar sesión
    public static function logout(): void
    {
        self::start();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
            $params['httponly']
            );
        }

        session_destroy();
    }
}
