    <?php

require_once __DIR__ . '/../Core/Auth.php';

class DebtController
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

        $stmt = $this->pdo->query("
            SELECT
                mc.id AS charge_id,
                mc.contract_id,
                mc.period_year,
                mc.period_month,
                mc.amount AS charge_amount,
                mc.due_date,
                mc.description,

                c.contract_number,
                t.id AS tenant_id,
                t.full_name AS tenant_name,
                t.identity_number,
                t.phone,

                p.code AS property_code,
                p.name AS property_name,

                COALESCE(SUM(
                    CASE
                        WHEN pay.status = 'confirmed'
                        THEN pa.amount
                        ELSE 0
                    END
                ), 0) AS paid_amount,

                mc.amount - COALESCE(SUM(
                    CASE
                        WHEN pay.status = 'confirmed'
                        THEN pa.amount
                        ELSE 0
                    END
                ), 0) AS balance

            FROM monthly_charges mc

            INNER JOIN contracts c
                ON c.id = mc.contract_id

            INNER JOIN tenants t
                ON t.id = c.tenant_id

            INNER JOIN properties p
                ON p.id = c.property_id

            LEFT JOIN payment_allocations pa
                ON pa.charge_id = mc.id

            LEFT JOIN payments pay
                ON pay.id = pa.payment_id

            GROUP BY
                mc.id,
                mc.contract_id,
                mc.period_year,
                mc.period_month,
                mc.amount,
                mc.due_date,
                mc.description,
                c.contract_number,
                t.id,
                t.full_name,
                t.identity_number,
                t.phone,
                p.code,
                p.name

            HAVING balance > 0

            ORDER BY
                t.full_name ASC,
                mc.period_year ASC,
                mc.period_month ASC
        ");

        $debts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/debts/index.php';
    }
}