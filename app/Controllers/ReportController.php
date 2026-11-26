
<?php

require_once __DIR__ . '/../Core/Auth.php';

class ReportController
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

    public function index(): void
    {
        $this->protect();

        // Total recaudado
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(amount), 0)
            FROM payments
            WHERE status = 'confirmed'
        ");

        $totalCollected = $stmt->fetchColumn();

        // Recaudación del mes actual
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(amount), 0)
            FROM payments
            WHERE status = 'confirmed'
              AND YEAR(payment_date) = YEAR(CURDATE())
              AND MONTH(payment_date) = MONTH(CURDATE())
        ");

        $monthlyCollected = $stmt->fetchColumn();

        // Recaudación de hoy
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(amount), 0)
            FROM payments
            WHERE status = 'confirmed'
              AND DATE(payment_date) = CURDATE()
        ");

        $todayCollected = $stmt->fetchColumn();

        // Deuda total pendiente
        $stmt = $this->pdo->query("
            SELECT COALESCE(SUM(
                GREATEST(
                    mc.amount - COALESCE(paid.total_paid, 0),
                    0
                )
            ), 0)
            FROM monthly_charges mc
            LEFT JOIN (
                SELECT
                    pa.charge_id,
                    SUM(pa.amount) AS total_paid
                FROM payment_allocations pa
                INNER JOIN payments p ON p.id = pa.payment_id
                WHERE p.status = 'confirmed'
                GROUP BY pa.charge_id
            ) paid ON paid.charge_id = mc.id
        ");

        $totalDebt = $stmt->fetchColumn();

        // Lista de deudores
        $stmt = $this->pdo->query("
            SELECT
                t.full_name AS tenant_name,
                t.identity_number,
                c.contract_number,
                p.code AS property_code,
                p.name AS property_name,
                SUM(
                    GREATEST(
                        mc.amount - COALESCE(paid.total_paid, 0),
                        0
                    )
                ) AS total_debt

            FROM monthly_charges mc

            INNER JOIN contracts c ON c.id = mc.contract_id
            INNER JOIN tenants t ON t.id = c.tenant_id
            INNER JOIN properties p ON p.id = c.property_id

            LEFT JOIN (
                SELECT
                    pa.charge_id,
                    SUM(pa.amount) AS total_paid
                FROM payment_allocations pa
                INNER JOIN payments pay ON pay.id = pa.payment_id
                WHERE pay.status = 'confirmed'
                GROUP BY pa.charge_id
            ) paid ON paid.charge_id = mc.id

            GROUP BY
                t.id,
                t.full_name,
                t.identity_number,
                c.id,
                c.contract_number,
                p.code,
                p.name

            HAVING total_debt > 0
            ORDER BY total_debt DESC
        ");

        $debtors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Reporte de ocupación de locales
        $stmt = $this->pdo->query("
            SELECT
                COUNT(*) AS total,
                COALESCE(SUM(status = 'occupied'), 0) AS occupied,
                COALESCE(SUM(status = 'available'), 0) AS available,
                COALESCE(SUM(status = 'maintenance'), 0) AS maintenance,
                COALESCE(SUM(status = 'inactive'), 0) AS inactive
            FROM properties
        ");

        $occupancy = $stmt->fetch(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/reports/index.php';
    }
}
    