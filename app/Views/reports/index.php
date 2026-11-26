
<?php
function formatBs($amount): string
{
    return 'Bs ' . number_format((float)$amount, 2, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - AlquilerApp</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
            margin: 0;
        }

        h1, h2 {
            color: #263238;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            min-width: 180px;
            flex: 1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .amount {
            font-size: 25px;
            font-weight: bold;
            color: #2563eb;
        }

        .debt {
            color: #dc2626;
        }

        .occupied {
            color: #16a34a;
        }

        .available {
            color: #2563eb;
        }

        .maintenance {
            color: #d97706;
        }

        .inactive {
            color: #64748b;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        .section-description {
            color: #64748b;
        }
    </style>
</head>

<body>

    <h1>Reportes del sistema</h1>
    <p class="section-description">
        Resumen general de ingresos, deudas y ocupación de locales.
    </p>

    <h2>Resumen financiero</h2>

    <div class="cards">

        <div class="card">
            <h3>Recaudación total</h3>
            <div class="amount">
                <?= formatBs($totalCollected) ?>
            </div>
        </div>

        <div class="card">
            <h3>Recaudación del mes</h3>
            <div class="amount">
                <?= formatBs($monthlyCollected) ?>
            </div>
        </div>

        <div class="card">
            <h3>Recaudación de hoy</h3>
            <div class="amount">
                <?= formatBs($todayCollected) ?>
            </div>
        </div>

        <div class="card">
            <h3>Deuda total pendiente</h3>
            <div class="amount debt">
                <?= formatBs($totalDebt) ?>
            </div>
        </div>

    </div>

    <h2 style="margin-top: 35px;">Ocupación de locales</h2>

    <p class="section-description">
        Estado actual de los locales registrados en el sistema.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total de locales</h3>
            <div class="amount">
                <?= (int)$occupancy['total'] ?>
            </div>
        </div>

        <div class="card">
            <h3>Locales ocupados</h3>
            <div class="amount occupied">
                <?= (int)$occupancy['occupied'] ?>
            </div>
        </div>

        <div class="card">
            <h3>Locales disponibles</h3>
            <div class="amount available">
                <?= (int)$occupancy['available'] ?>
            </div>
        </div>

        <div class="card">
            <h3>En mantenimiento</h3>
            <div class="amount maintenance">
                <?= (int)$occupancy['maintenance'] ?>
            </div>
        </div>

        <div class="card">
            <h3>Locales inactivos</h3>
            <div class="amount inactive">
                <?= (int)$occupancy['inactive'] ?>
            </div>
        </div>

    </div>

    <div class="table-container">

        <h2>Listado de deudores</h2>

        <p class="section-description">
            Contratos que tienen mensualidades pendientes de pago.
        </p>

        <table>
            <thead>
                <tr>
                    <th>Inquilino</th>
                    <th>CI</th>
                    <th>Contrato</th>
                    <th>Habitación / Local</th>
                    <th>Deuda pendiente</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($debtors) > 0): ?>

                    <?php foreach ($debtors as $debtor): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($debtor['tenant_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($debtor['identity_number']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($debtor['contract_number']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($debtor['property_code'] . ' - ' . $debtor['property_name']) ?>
                            </td>

                            <td class="debt">
                                <strong>
                                    <?= formatBs($debtor['total_debt']) ?>
                                </strong>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty">
                            No hay deudas pendientes.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</body>
</html>
