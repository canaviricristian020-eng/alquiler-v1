
<?php

require_once __DIR__ . '/../Core/Auth.php';

class ChargeController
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
            mc.*,
            c.contract_number,
            c.tenant_id,
            c.property_id,
            t.full_name AS tenant_name,
            t.identity_number,
            p.code AS property_code,
            p.name AS property_name
        FROM monthly_charges mc
        INNER JOIN contracts c ON mc.contract_id = c.id
        INNER JOIN tenants t ON c.tenant_id = t.id
        INNER JOIN properties p ON c.property_id = p.id
        ORDER BY mc.period_year DESC, mc.period_month DESC, mc.id DESC
    ");

    $charges = $stmt->fetchAll();
    $success = $_SESSION['charge_success'] ?? null;
$error = $_SESSION['charge_error'] ?? null;

unset($_SESSION['charge_success'], $_SESSION['charge_error']);

    require __DIR__ . '/../Views/charges/index.php';
}

public function generate(): void
{
    $this->protect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?route=charges');
    exit;
    }

    $this->validateCsrf();

    try {
        $this->pdo->beginTransaction();

        $stmt = $this->pdo->query("
            SELECT
                id,
                start_date,
                monthly_rent,
                due_day
            FROM contracts
            WHERE status = 'active'
              AND start_date <= CURDATE()
        ");

        $contracts = $stmt->fetchAll();

        $insert = $this->pdo->prepare("
            INSERT IGNORE INTO monthly_charges (
                contract_id,
                period_year,
                period_month,
                amount,
                due_date,
                description
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");

        $generated = 0;

        $currentDate = new DateTime();
        $currentYear = (int)$currentDate->format('Y');
        $currentMonth = (int)$currentDate->format('m');

        foreach ($contracts as $contract) {

            $startDate = new DateTime($contract['start_date']);

            $year = (int)$startDate->format('Y');
            $month = (int)$startDate->format('m');

            while (
                $year < $currentYear ||
                ($year === $currentYear && $month <= $currentMonth)
            ) {

                $periodDate = new DateTime(
                    sprintf('%04d-%02d-01', $year, $month)
                );

                $daysInMonth = (int)$periodDate->format('t');

                $dueDay = min(
                    (int)$contract['due_day'],
                    $daysInMonth
                );

                $dueDate = sprintf(
                    '%04d-%02d-%02d',
                    $year,
                    $month,
                    $dueDay
                );

                $description = sprintf(
                    'Alquiler correspondiente a %02d/%04d',
                    $month,
                    $year
                );

                $insert->execute([
                    $contract['id'],
                    $year,
                    $month,
                    $contract['monthly_rent'],
                    $dueDate,
                    $description
                ]);

                $generated += $insert->rowCount();

                $month++;

                if ($month > 12) {
                    $month = 1;
                    $year++;
                }
            }
        }

        $this->pdo->commit();

        $_SESSION['charge_success'] =
            "Generación completada. Se crearon {$generated} cobros nuevos.";

    } catch (Exception $e) {

        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        $_SESSION['charge_error'] = $e->getMessage();
    }

    header('Location: index.php?route=charges');
    exit;
}

}
