
<?php

require_once __DIR__ . '/../Core/Auth.php';

class PropertyController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Comprobar acceso al módulo
    private function protect(): void
    {
        Auth::start();

        if (!Auth::check()) {
            header('Location: index.php?route=login');
            exit;
        }
    }

    // Validar token CSRF
    private function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Solicitud de seguridad inválida.');
        }
    }

    // Listar locales
    public function index(): void
    {
        $this->protect();

        $stmt = $this->pdo->query("
            SELECT *
            FROM properties
            WHERE active = 1
            ORDER BY id DESC
        ");

        $properties = $stmt->fetchAll();

        $success = $_SESSION['property_success'] ?? null;
        $error = $_SESSION['property_error'] ?? null;

        unset($_SESSION['property_success'], $_SESSION['property_error']);

        require __DIR__ . '/../Views/properties/index.php';
    }

    // Registrar nuevo local
    public function store(): void
    {
        $this->protect();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=properties');
            exit;
        }

        $this->validateCsrf();

        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $type = trim($_POST['property_type'] ?? 'Local');
        $address = trim($_POST['address'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['monthly_price'] ?? '';

        // Validaciones
        if ($code === '' || $name === '') {
            $_SESSION['property_error'] = 'El código y el nombre son obligatorios.';
            header('Location: index.php?route=properties');
            exit;
        }

        if (!is_numeric($price) || (float)$price < 0) {
            $_SESSION['property_error'] = 'El precio mensual no es válido.';
            header('Location: index.php?route=properties');
            exit;
        }

        if (strlen($code) > 30 || strlen($name) > 120) {
            $_SESSION['property_error'] = 'El código o nombre supera la longitud permitida.';
            header('Location: index.php?route=properties');
            exit;
        }

        if (strlen($type) > 50) {
            $_SESSION['property_error'] = 'El tipo de inmueble es demasiado largo.';
            header('Location: index.php?route=properties');
            exit;
        }

        // Verificar código duplicado
        $check = $this->pdo->prepare("
            SELECT id FROM properties
            WHERE code = ?
            LIMIT 1
        ");
        $check->execute([$code]);

        if ($check->fetch()) {
            $_SESSION['property_error'] = 'Ya existe un inmueble con ese código.';
            header('Location: index.php?route=properties');
            exit;
        }

        // Insertar local
        $stmt = $this->pdo->prepare("
            INSERT INTO properties
                (code, name, property_type, address, description, monthly_price, status, active)
            VALUES
                (?, ?, ?, ?, ?, ?, 'available', 1)
        ");

        $stmt->execute([
            $code,
            $name,
            $type,
            $address,
            $description,
            $price
        ]);

        $_SESSION['property_success'] = 'Local registrado correctamente.';
        header('Location: index.php?route=properties');
        exit;
    }

    // Desactivar local sin borrar historial
    public function deactivate(): void
    {
        $this->protect();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=properties');
            exit;
        }

        $this->validateCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $_SESSION['property_error'] = 'Local inválido.';
            header('Location: index.php?route=properties');
            exit;
        }

        // No permitir desactivar locales con contratos activos
        $check = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM contracts
            WHERE property_id = ?
              AND status = 'active'
        ");
        $check->execute([$id]);

        if ((int)$check->fetchColumn() > 0) {
            $_SESSION['property_error'] = 'No se puede desactivar: este local tiene un contrato activo.';
            header('Location: index.php?route=properties');
            exit;
        }

        $stmt = $this->pdo->prepare("
            UPDATE properties
            SET active = 0, status = 'inactive'
            WHERE id = ? AND active = 1
        ");
        $stmt->execute([$id]);

        $_SESSION['property_success'] = 'Local desactivado correctamente.';
        header('Location: index.php?route=properties');
        exit;
    }

public function edit(): void
{
    $this->protect();

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        header('Location: index.php?route=properties');
        exit;
    }

    $stmt = $this->pdo->prepare(
        "SELECT * FROM properties WHERE id = ? AND active = 1 LIMIT 1"
    );

    $stmt->execute([$id]);
    $property = $stmt->fetch();

    if (!$property) {
        $_SESSION['property_error'] = 'El local no existe o está desactivado.';
        header('Location: index.php?route=properties');
        exit;
    }

    require __DIR__ . '/../Views/properties/edit.php';
}


public function update(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=properties');
        exit;
    }

    $this->validateCsrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['property_type'] ?? 'Local');
    $address = trim($_POST['address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['monthly_price'] ?? '';

    if (!$id || $id < 1) {
        $_SESSION['property_error'] = 'ID de local inválido.';
        header('Location: index.php?route=properties');
        exit;
    }

    if ($code === '' || $name === '') {
        $_SESSION['property_error'] = 'El código y el nombre son obligatorios.';
        header('Location: index.php?route=properties-edit&id=' . $id);
        exit;
    }

    if (!is_numeric($price) || (float)$price < 0) {
        $_SESSION['property_error'] = 'El precio mensual no es válido.';
        header('Location: index.php?route=properties-edit&id=' . $id);
        exit;
    }

    if (strlen($code) > 30 || strlen($name) > 120 || strlen($type) > 50) {
        $_SESSION['property_error'] = 'Uno de los campos supera la longitud permitida.';
        header('Location: index.php?route=properties-edit&id=' . $id);
        exit;
    }

    $exists = $this->pdo->prepare(
        "SELECT id FROM properties WHERE code = ? AND id <> ? LIMIT 1"
    );

    $exists->execute([$code, $id]);

    if ($exists->fetch()) {
        $_SESSION['property_error'] = 'Ese código ya pertenece a otro local.';
        header('Location: index.php?route=properties-edit&id=' . $id);
        exit;
    }

    $stmt = $this->pdo->prepare("
        UPDATE properties
        SET code = ?,
            name = ?,
            property_type = ?,
            address = ?,
            description = ?,
            monthly_price = ?,
            updated_at = NOW()
        WHERE id = ? AND active = 1
    ");

    $stmt->execute([
        $code,
        $name,
        $type,
        $address,
        $description,
        $price,
        $id
    ]);

    $_SESSION['property_success'] = 'Local actualizado correctamente.';

    header('Location: index.php?route=properties');
    exit;
}

public function inactive(): void
{
    $this->protect();

    $stmt = $this->pdo->query("
        SELECT * FROM properties
        WHERE active = 0
        ORDER BY id DESC
    ");

    $properties = $stmt->fetchAll();

    require __DIR__ . '/../Views/properties/inactive.php';
}

public function activate(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=properties');
        exit;
    }

    $this->validateCsrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        $_SESSION['property_error'] = 'Local inválido.';
        header('Location: index.php?route=properties-inactive');
        exit;
    }

    $stmt = $this->pdo->prepare("
        UPDATE properties
        SET active = 1,
            status = 'available',
            updated_at = NOW()
        WHERE id = ? AND active = 0
    ");

    $stmt->execute([$id]);

    $_SESSION['property_success'] = 'Local recuperado correctamente.';
    header('Location: index.php?route=properties-inactive');
    exit;
}

}
