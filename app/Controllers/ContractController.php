
<?php

require_once __DIR__ . '/../Core/Auth.php';

class ContractController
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
            SELECT
                c.*,
                t.full_name AS tenant_name,
                t.identity_number,
                p.code AS property_code,
                p.name AS property_name
            FROM contracts c
            INNER JOIN tenants t ON c.tenant_id = t.id
            INNER JOIN properties p ON c.property_id = p.id
            ORDER BY c.id DESC
        ");

        $contracts = $stmt->fetchAll();

        $tenantsStmt = $this->pdo->query("
            SELECT id, full_name, identity_number
            FROM tenants
            WHERE active = 1
            ORDER BY full_name ASC
        ");

        $tenants = $tenantsStmt->fetchAll();

        $propertiesStmt = $this->pdo->query("
            SELECT id, code, name, monthly_price
            FROM properties
            WHERE active = 1
              AND status = 'available'
            ORDER BY code ASC
        ");

        $properties = $propertiesStmt->fetchAll();

        $success = $_SESSION['contract_success'] ?? null;
        $error = $_SESSION['contract_error'] ?? null;

        unset($_SESSION['contract_success'], $_SESSION['contract_error']);

        require __DIR__ . '/../Views/contracts/index.php';
    }

public function store(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=contracts');
        exit;
    }

    $this->validateCsrf();

    $contractNumber = trim($_POST['contract_number'] ?? '');
    $tenantId = filter_var($_POST['tenant_id'] ?? '', FILTER_VALIDATE_INT);
    $propertyId = filter_var($_POST['property_id'] ?? '', FILTER_VALIDATE_INT);
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $monthlyRent = filter_var($_POST['monthly_rent'] ?? '', FILTER_VALIDATE_FLOAT);
    $dueDay = filter_var($_POST['due_day'] ?? '', FILTER_VALIDATE_INT);
    $depositAmount = filter_var($_POST['deposit_amount'] ?? '', FILTER_VALIDATE_FLOAT);
    $notes = trim($_POST['notes'] ?? '');

    if (
        $contractNumber === '' ||
        strlen($contractNumber) > 40 ||
        !$tenantId || !$propertyId ||
        !$monthlyRent || $monthlyRent <= 0 ||
        $dueDay === false || $dueDay < 1 || $dueDay > 31 ||
        $depositAmount === false || $depositAmount < 0 ||
        $startDate === ''
    ) {
        $_SESSION['contract_error'] = 'Revisa los datos del contrato. Hay campos inválidos.';
        header('Location: index.php?route=contracts');
        exit;
    }

    $start = DateTime::createFromFormat('!Y-m-d', $startDate);
    $end = $endDate !== ''
        ? DateTime::createFromFormat('!Y-m-d', $endDate)
        : null;

    if (
        !$start || $start->format('Y-m-d') !== $startDate ||
        ($endDate !== '' && (!$end || $end->format('Y-m-d') !== $endDate)) ||
        ($end && $end < $start)
    ) {
        $_SESSION['contract_error'] = 'Las fechas del contrato no son válidas.';
        header('Location: index.php?route=contracts');
        exit;
    }

    try {
        $this->pdo->beginTransaction();

        $checkNumber = $this->pdo->prepare("
            SELECT id FROM contracts
            WHERE contract_number = ?
            LIMIT 1
        ");
        $checkNumber->execute([$contractNumber]);

        if ($checkNumber->fetch()) {
            throw new Exception('Ese número de contrato ya está registrado.');
        }

        $checkTenant = $this->pdo->prepare("
            SELECT id FROM tenants
            WHERE id = ? AND active = 1
            LIMIT 1
        ");
        $checkTenant->execute([$tenantId]);

        if (!$checkTenant->fetch()) {
            throw new Exception('El inquilino no existe o está desactivado.');
        }

        $checkProperty = $this->pdo->prepare("
            SELECT id FROM properties
            WHERE id = ? AND active = 1 AND status = 'available'
            LIMIT 1
            FOR UPDATE
        ");
        $checkProperty->execute([$propertyId]);

        if (!$checkProperty->fetch()) {
            throw new Exception('El local ya no está disponible.');
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO contracts (
                contract_number,
                tenant_id,
                property_id,
                start_date,
                end_date,
                monthly_rent,
                due_day,
                deposit_amount,
                status,
                notes
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)
        ");

        $stmt->execute([
            $contractNumber,
            $tenantId,
            $propertyId,
            $startDate,
            $endDate !== '' ? $endDate : null,
            $monthlyRent,
            $dueDay,
            $depositAmount,
            $notes !== '' ? $notes : null
        ]);

        $updateProperty = $this->pdo->prepare("
            UPDATE properties
            SET status = 'occupied', updated_at = NOW()
            WHERE id = ? AND active = 1
        ");
        $updateProperty->execute([$propertyId]);

        $this->pdo->commit();

        $_SESSION['contract_success'] = 'Contrato registrado correctamente.';

    } catch (Exception $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        $_SESSION['contract_error'] = $e->getMessage();
    }

    header('Location: index.php?route=contracts');
    exit;
}

private function closeContract(string $newStatus): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=contracts');
        exit;
    }

    $this->validateCsrf();

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1 || !in_array($newStatus, ['finished', 'cancelled'], true)) {
        $_SESSION['contract_error'] = 'Datos del contrato inválidos.';
        header('Location: index.php?route=contracts');
        exit;
    }

    try {
        $this->pdo->beginTransaction();

        $stmt = $this->pdo->prepare("
            SELECT id, property_id
            FROM contracts
            WHERE id = ? AND status = 'active'
            FOR UPDATE
        ");

        $stmt->execute([$id]);
        $contract = $stmt->fetch();

        if (!$contract) {
            throw new Exception('El contrato no existe o ya no está activo.');
        }

        $update = $this->pdo->prepare("
              UPDATE contracts
    SET status = ?
    WHERE id = ? AND status = 'active'
        ");

        $update->execute([$newStatus, $id]);

        $check = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM contracts
            WHERE property_id = ?
              AND status = 'active'
        ");

        $check->execute([$contract['property_id']]);

        if ((int)$check->fetchColumn() === 0) {
            $propertyUpdate = $this->pdo->prepare("
                UPDATE properties
    SET status = 'available', updated_at = NOW()
    WHERE id = ? AND active = 1 AND status = 'occupied'
            ");

            $propertyUpdate->execute([$contract['property_id']]);
        }

        $this->pdo->commit();

        $_SESSION['contract_success'] = $newStatus === 'finished'
            ? 'Contrato finalizado correctamente. El local está disponible.'
            : 'Contrato cancelado correctamente. El local está disponible.';

    } catch (Exception $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        $_SESSION['contract_error'] = $e->getMessage();
    }

    header('Location: index.php?route=contracts');
    exit;
}

public function finish(): void
{
    $this->closeContract('finished');
}

public function cancel(): void
{
    $this->closeContract('cancelled');
}

}
