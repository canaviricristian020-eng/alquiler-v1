
<?php

function payment_escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de pagos</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
        }

        .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .confirmed {
            color: #15803d;
            font-weight: bold;
        }

        .voided {
            color: #b91c1c;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="container">

    <a class="back" href="index.php?route=dashboard">← Volver al panel</a>

    <div class="card">

        <h1>Historial de pagos</h1>
<a href="index.php?route=payments-create"
   style="display:inline-block;background:#2563eb;color:white;padding:12px 18px;text-decoration:none;border-radius:7px;margin-bottom:20px;">
    + Registrar nuevo pago
</a>        
        <p class="subtitle">
            Consulta de pagos registrados en el sistema.
        </p>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Recibo</th>
                        <th>Inquilino</th>
                        <th>C.I.</th>
                        <th>Contrato</th>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($payments)): ?>

                        <tr>
                            <td colspan="8" class="empty">
                                Todavía no existen pagos registrados.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($payments as $payment): ?>

                            <tr>
                                <td><?= payment_escape($payment['receipt_number']) ?></td>

                                <td><?= payment_escape($payment['tenant_name']) ?></td>

                                <td><?= payment_escape($payment['identity_number']) ?></td>

                                <td><?= payment_escape($payment['contract_number']) ?></td>

                                <td><?= payment_escape($payment['payment_date']) ?></td>

                                <td class="amount">
                                    Bs <?= number_format((float)$payment['amount'], 2) ?>
                                </td>

                                <td><?= payment_escape($payment['payment_method']) ?></td>

                                <td>
                                    <?php if ($payment['status'] === 'confirmed'): ?>
                                        <span class="confirmed">Confirmado</span>
                                    <?php else: ?>
                                        <span class="voided">Anulado</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
