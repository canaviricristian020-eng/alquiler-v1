
<?php

function charge_escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cobros mensuales</title>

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
            max-width: 1200px;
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
            margin-bottom: 10px;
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
            min-width: 900px;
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

        <h1>Cobros mensuales</h1>

<form method="POST" action="index.php?route=charges-generate"
      onsubmit="return confirm('¿Deseas generar los cobros mensuales de todos los contratos activos?');"
      style="margin-bottom: 20px;">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit"
            style="background:#2563eb;color:white;border:none;padding:12px 18px;border-radius:6px;cursor:pointer;font-weight:bold;">
        Generar cobros mensuales

    </button>

<?php if (!empty($success)): ?>
    <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:6px;margin-bottom:15px;">
        <?= charge_escape($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:6px;margin-bottom:15px;">
        <?= charge_escape($error) ?>
    </div>
<?php endif; ?>


</form>

        <p class="subtitle">
            Registro de cuotas de alquiler generadas.
        </p>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Contrato</th>
                        <th>Inquilino</th>
                        <th>C.I.</th>
                        <th>Local</th>
                        <th>Periodo</th>
                        <th>Monto</th>
                        <th>Vencimiento</th>
                        <th>Descripción</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($charges)): ?>

                        <tr>
                            <td colspan="8" class="empty">
                                Todavía no existen cobros registrados.
                            </td>
                            
                        </tr>

                    <?php else: ?>

                        <?php foreach ($charges as $charge): ?>

                            <tr>
                                <td>
                                    <?= charge_escape($charge['contract_number']) ?>
                                </td>

                                <td>
                                    <?= charge_escape($charge['tenant_name']) ?>
                                </td>

                                <td>
                                    <?= charge_escape($charge['identity_number']) ?>
                                </td>

                                <td>
                                    <?= charge_escape($charge['property_code']) ?>
                                    -
                                    <?= charge_escape($charge['property_name']) ?>
                                </td>

                                <td>
                                    <?= sprintf(
                                        '%02d/%04d',
                                        (int)$charge['period_month'],
                                        (int)$charge['period_year']
                                    ) ?>
                                </td>

                                <td class="amount">
                                    Bs <?= number_format((float)$charge['amount'], 2) ?>
                                </td>

                                <td>
                                    <?= charge_escape($charge['due_date']) ?>
                                </td>

                                <td>
                                    <?= charge_escape($charge['description'] ?? '') ?>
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
