
<?php

require_once __DIR__ . '/../Core/Auth.php';

class PaymentController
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
            p.*,
            t.full_name AS tenant_name,
            t.identity_number,
            c.contract_number
        FROM payments p
        INNER JOIN tenants t ON p.tenant_id = t.id
        INNER JOIN contracts c ON p.contract_id = c.id
        ORDER BY p.payment_date DESC, p.id DESC
    ");

    $payments = $stmt->fetchAll();

    $success = $_SESSION['payment_success'] ?? null;
    $error = $_SESSION['payment_error'] ?? null;

    unset($_SESSION['payment_success'], $_SESSION['payment_error']);

    require __DIR__ . '/../Views/payments/index.php';
}


public function create(): void
{
    $this->protect();

    $stmt = $this->pdo->query("
        SELECT
            c.id,
            c.contract_number,
            c.monthly_rent,
            t.full_name AS tenant_name,
            t.identity_number,
            p.code AS property_code,
            p.name AS property_name,
            COALESCE(debt.balance, 0) AS balance

        FROM contracts c

        INNER JOIN tenants t ON t.id = c.tenant_id
        INNER JOIN properties p ON p.id = c.property_id

        INNER JOIN (
            SELECT
                mc.contract_id,
                SUM(
                    GREATEST(
                        mc.amount - COALESCE(paid.total_paid, 0),
                        0
                    )
                ) AS balance

            FROM monthly_charges mc

            LEFT JOIN (
                SELECT
                    pa.charge_id,
                    SUM(pa.amount) AS total_paid
                FROM payment_allocations pa
                INNER JOIN payments pay ON pay.id = pa.payment_id
                WHERE pay.status = 'confirmed'
                GROUP BY pa.charge_id
            ) paid ON paid.charge_id = mc.id

            GROUP BY mc.contract_id
        ) debt ON debt.contract_id = c.id

        WHERE c.status = 'active'
          AND t.active = 1
          AND debt.balance > 0

        ORDER BY t.full_name ASC
    ");

    $contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $error = $_SESSION['payment_error'] ?? null;
    $old = $_SESSION['payment_old'] ?? [];

    unset(
        $_SESSION['payment_error'],
        $_SESSION['payment_old']
    );

    require __DIR__ . '/../Views/payments/create.php';
}
    

public function store(): void
{
    $this->protect();
    $this->validateCsrf();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?route=payments-create');
        exit;
    }

    $contractId = (int)($_POST['contract_id'] ?? 0);
    $amountInput = trim($_POST['amount'] ?? '');
    $amount = round((float)$amountInput, 2);
    $paymentDate = trim($_POST['payment_date'] ?? '');
    $paymentMethod = $_POST['payment_method'] ?? '';
    $reference = trim($_POST['reference'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // Conservar los datos por si ocurre algún error.
    $old = [
        'contract_id' => $contractId,
        'amount' => $amountInput,
        'payment_date' => $paymentDate,
        'payment_method' => $paymentMethod,
        'reference' => $reference,
        'notes' => $notes
    ];

    $allowedMethods = ['cash', 'transfer', 'other'];

    if (
        $contractId <= 0 ||
        $amount <= 0 ||
        !in_array($paymentMethod, $allowedMethods, true) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $paymentDate)
    ) {
        $_SESSION['payment_error'] = 'Verifica los datos del pago.';
        $_SESSION['payment_old'] = $old;

        header('Location: index.php?route=payments-create');
        exit;
    }

    try {
        $this->pdo->beginTransaction();

        // Verificar el contrato y obtener al inquilino.
        $stmt = $this->pdo->prepare("
            SELECT c.id, c.tenant_id, c.status, t.active
            FROM contracts c
            INNER JOIN tenants t ON t.id = c.tenant_id
            WHERE c.id = ?
            FOR UPDATE
        ");
        $stmt->execute([$contractId]);
        $contract = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$contract || $contract['status'] !== 'active' || (int)$contract['active'] !== 1) {
            throw new Exception('El contrato no está activo o el inquilino está desactivado.');
        }

        // Obtener las mensualidades pendientes.
        $stmt = $this->pdo->prepare("
            SELECT
                mc.id,
                mc.period_year,
                mc.period_month,
                mc.amount,
                COALESCE(SUM(
                    CASE
                        WHEN p.status = 'confirmed' THEN pa.amount
                        ELSE 0
                    END
                ), 0) AS paid
            FROM monthly_charges mc
            LEFT JOIN payment_allocations pa ON pa.charge_id = mc.id
            LEFT JOIN payments p ON p.id = pa.payment_id
            WHERE mc.contract_id = ?
            GROUP BY mc.id, mc.period_year, mc.period_month, mc.amount
            ORDER BY mc.period_year ASC, mc.period_month ASC, mc.id ASC
            FOR UPDATE
        ");

        $stmt->execute([$contractId]);
        $charges = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $remainingAmount = $amount;
        $allocations = [];
        $totalDebt = 0;

        foreach ($charges as $charge) {
            $balance = round((float)$charge['amount'] - (float)$charge['paid'], 2);

            if ($balance <= 0) {
                continue;
            }

            $totalDebt = round($totalDebt + $balance, 2);

            if ($remainingAmount <= 0) {
                continue;
            }

            $applied = min($remainingAmount, $balance);

            if ($applied > 0) {
                $allocations[] = [
                    'charge_id' => (int)$charge['id'],
                    'amount' => round($applied, 2)
                ];

                $remainingAmount = round($remainingAmount - $applied, 2);
            }
        }

        if ($totalDebt <= 0) {
            throw new Exception(
                'Este contrato no tiene mensualidades pendientes. Genera primero los cobros mensuales.'
            );
        }

        if ($amount > $totalDebt) {
            throw new Exception(
                'No puedes pagar Bs ' . number_format($amount, 2, '.', '') .
                '. La deuda pendiente es solamente Bs ' .
                number_format($totalDebt, 2, '.', '') . '.'
            );
        }

        // Generar número de recibo.
        $receiptNumber = 'REC-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(3)));

        // Registrar el pago.
        $stmt = $this->pdo->prepare("
            INSERT INTO payments (
                receipt_number,
                tenant_id,
                contract_id,
                payment_date,
                amount,
                payment_method,
                reference,
                notes,
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
        ");

        $stmt->execute([
            $receiptNumber,
            $contract['tenant_id'],
            $contractId,
            $paymentDate . ' 12:00:00',
            $amount,
            $paymentMethod,
            $reference !== '' ? $reference : null,
            $notes !== '' ? $notes : null
        ]);

        $paymentId = (int)$this->pdo->lastInsertId();

        // Distribuir el pago entre las mensualidades pendientes.
        $allocationStmt = $this->pdo->prepare("
            INSERT INTO payment_allocations (payment_id, charge_id, amount)
            VALUES (?, ?, ?)
        ");

        foreach ($allocations as $allocation) {
            $allocationStmt->execute([
                $paymentId,
                $allocation['charge_id'],
                $allocation['amount']
            ]);
        }

        $this->pdo->commit();

        unset($_SESSION['payment_old']);

        $_SESSION['payment_success'] =
            'Pago registrado correctamente. Recibo: ' . $receiptNumber;

        header('Location: index.php?route=payments');
        exit;

    } catch (Throwable $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        $_SESSION['payment_error'] = $e->getMessage();
        $_SESSION['payment_old'] = $old;

        header('Location: index.php?route=payments-create');
        exit;
    }
}


}
