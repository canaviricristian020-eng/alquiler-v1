
<?php

require_once __DIR__ . '/../Core/Auth.php';

class TenantController
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    private function protect(): void
    {
        Auth::start();

        if (!Auth::check()) {
            header('Location: index.php?route=login');
            exit;
        }
    }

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

    public function index(): void
    {
        $this->protect();

        $stmt = $this->pdo->query("
            SELECT *
            FROM tenants
            WHERE active = 1
            ORDER BY id DESC
        ");

        $tenants = $stmt->fetchAll();

        $success = $_SESSION['tenant_success'] ?? null;
        $error = $_SESSION['tenant_error'] ?? null;

        unset(
            $_SESSION['tenant_success'],
            $_SESSION['tenant_error']
        );

        require __DIR__ . '/../Views/tenants/index.php';
    }

    public function store(): void
    {
        $this->protect();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=tenants');
            exit;
        }

        $this->validateCsrf();

        $fullName = trim($_POST['full_name'] ?? '');
        $identityNumber = trim($_POST['identity_number'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $notes = trim($_POST['notes'] ?? '');

        if ($fullName === '' || $identityNumber === '') {
            $_SESSION['tenant_error'] =
                'El nombre completo y el CI son obligatorios.';

            header('Location: index.php?route=tenants');
            exit;
        }

        if (strlen($fullName) > 150 || strlen($identityNumber) > 30) {
            $_SESSION['tenant_error'] =
                'El nombre o CI supera la longitud permitida.';

            header('Location: index.php?route=tenants');
            exit;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['tenant_error'] = 'El correo electrónico no es válido.';
            header('Location: index.php?route=tenants');
            exit;
        }

        $check = $this->pdo->prepare("
            SELECT id
            FROM tenants
            WHERE identity_number = ?
            LIMIT 1
        ");

        $check->execute([$identityNumber]);

        if ($check->fetch()) {
            $_SESSION['tenant_error'] =
                'Ya existe un inquilino registrado con ese CI.';

            header('Location: index.php?route=tenants');
            exit;
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO tenants (
                full_name,
                identity_number,
                phone,
                email,
                address,
                notes,
                active
            )
            VALUES (?, ?, ?, ?, ?, ?, 1)
        ");

        $stmt->execute([
            $fullName,
            $identityNumber,
            $phone,
            $email,
            $address,
            $notes
        ]);

        $_SESSION['tenant_success'] =
            'Inquilino registrado correctamente.';

        header('Location: index.php?route=tenants');
        exit;
    }

public function edit(): void
{
    $this->protect();

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        header('Location: index.php?route=tenants');
        exit;
    }

    $stmt = $this->pdo->prepare("
        SELECT *
        FROM tenants
        WHERE id = ? AND active = 1
        LIMIT 1
    ");

    $stmt->execute([$id]);
    $tenant = $stmt->fetch();

    if (!$tenant) {
        $_SESSION['tenant_error'] = 'El inquilino no existe o está inactivo.';
        header('Location: index.php?route=tenants');
        exit;
    }

    require __DIR__ . '/../Views/tenants/edit.php';
}


public function update(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=tenants');
        exit;
    }

    $this->validateCsrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    $fullName = trim($_POST['full_name'] ?? '');
    $identityNumber = trim($_POST['identity_number'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (!$id || $id < 1) {
        $_SESSION['tenant_error'] = 'ID de inquilino inválido.';
        header('Location: index.php?route=tenants');
        exit;
    }

    if ($fullName === '' || $identityNumber === '') {
        $_SESSION['tenant_error'] = 'El nombre y el CI son obligatorios.';
        header('Location: index.php?route=tenants-edit&id=' . $id);
        exit;
    }

    if (strlen($fullName) > 150 || strlen($identityNumber) > 30) {
        $_SESSION['tenant_error'] = 'El nombre o CI supera la longitud permitida.';
        header('Location: index.php?route=tenants-edit&id=' . $id);
        exit;
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['tenant_error'] = 'El correo electrónico no es válido.';
        header('Location: index.php?route=tenants-edit&id=' . $id);
        exit;
    }

    $check = $this->pdo->prepare("
        SELECT id
        FROM tenants
        WHERE identity_number = ? AND id <> ?
        LIMIT 1
    ");

    $check->execute([$identityNumber, $id]);

    if ($check->fetch()) {
        $_SESSION['tenant_error'] = 'Ese CI ya pertenece a otro inquilino.';
        header('Location: index.php?route=tenants-edit&id=' . $id);
        exit;
    }

    $stmt = $this->pdo->prepare("
        UPDATE tenants
        SET full_name = ?,
            identity_number = ?,
            phone = ?,
            email = ?,
            address = ?,
            notes = ?,
            updated_at = NOW()
        WHERE id = ? AND active = 1
    ");

    $stmt->execute([
        $fullName,
        $identityNumber,
        $phone,
        $email,
        $address,
        $notes,
        $id
    ]);

    $_SESSION['tenant_success'] = 'Inquilino actualizado correctamente.';

    header('Location: index.php?route=tenants');
    exit;
}

public function deactivate(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=tenants');
        exit;
    }

    $this->validateCsrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        $_SESSION['tenant_error'] = 'Inquilino inválido.';
        header('Location: index.php?route=tenants');
        exit;
    }

    // Verificar si tiene un contrato activo
    $check = $this->pdo->prepare("
        SELECT COUNT(*)
        FROM contracts
        WHERE tenant_id = ? AND status = 'active'
    ");

    $check->execute([$id]);

    if ((int)$check->fetchColumn() > 0) {
        $_SESSION['tenant_error'] =
            'No se puede desactivar: este inquilino tiene un contrato activo.';

        header('Location: index.php?route=tenants');
        exit;
    }

    // Desactivar sin borrar el registro
    $stmt = $this->pdo->prepare("
        UPDATE tenants
        SET active = 0, updated_at = NOW()
        WHERE id = ? AND active = 1
    ");

    $stmt->execute([$id]);

    $_SESSION['tenant_success'] =
        'Inquilino desactivado correctamente. Sus datos e historial se conservan.';

    header('Location: index.php?route=tenants');
    exit;
}

public function inactive(): void
{
    $this->protect();

    $stmt = $this->pdo->query("
        SELECT * FROM tenants
        WHERE active = 0
        ORDER BY id DESC
    ");

    $tenants = $stmt->fetchAll();

    require __DIR__ . '/../Views/tenants/inactive.php';
}

public function activate(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=tenants');
        exit;
    }

    $this->validateCsrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        $_SESSION['tenant_error'] = 'Inquilino inválido.';
        header('Location: index.php?route=tenants-inactive');
        exit;
    }

    $stmt = $this->pdo->prepare("
        UPDATE tenants
        SET active = 1, updated_at = NOW()
        WHERE id = ? AND active = 0
    ");

    $stmt->execute([$id]);

    $_SESSION['tenant_success'] = 'Inquilino recuperado correctamente.';
    header('Location: index.php?route=tenants-inactive');
    exit;
}

}
