
<?php
function debt_escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$totalDebt = 0;
foreach ($debts as $debt) {
    $totalDebt += (float)$debt['balance'];
}

$months = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
    4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
    7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre',
    10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deudas - AlquilerApp</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 25px;
    color: #333;
}

.container {
    max-width: 1250px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.header h1 {
    margin: 0;
}

.btn {
    background: #2563eb;
    color: white;
    padding: 10px 16px;
    text-decoration: none;
    border-radius: 6px;
}

.summary {
    background: white;
    padding: 22px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.summary h3 {
    margin: 0 0 10px;
    color: #666;
}

.total {
    color: #dc2626;
    font-size: 30px;
    font-weight: bold;
}

.search {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

.table-container {
    overflow-x: auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: #f8fafc;
    font-size: 13px;
}

.balance {
    color: #dc2626;
    font-weight: bold;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #777;
}

</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Control de deudas</h1>
        <a class="btn" href="index.php?route=dashboard">Volver al inicio</a>
    </div>

    <div class="summary">
        <h3>Deuda total pendiente</h3>
        <div class="total">
            Bs <?= number_format($totalDebt, 2, ',', '.') ?>
        </div>
        <p>Este monto corresponde a los alquileres que aún no han sido pagados completamente.</p>
    </div>

    <input
        type="text"
        id="searchDebt"
        class="search"
        placeholder="Buscar por inquilino, CI, teléfono, contrato o inmueble..."
    >

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Inquilino</th>
                    <th>CI</th>
                    <th>Teléfono</th>
                    <th>Contrato</th>
                    <th>Inmueble</th>
                    <th>Periodo</th>
                    <th>Alquiler</th>
                    <th>Pagado</th>
                    <th>Saldo pendiente</th>
                    <th>Vencimiento</th>
                </tr>
            </thead>

            <tbody id="debtTable">

            <?php if (empty($debts)): ?>

                <tr>
                    <td colspan="10" class="empty">
                        ¡Excelente! No existen deudas pendientes.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($debts as $debt): ?>

                    <tr>
                        <td><?= debt_escape($debt['tenant_name']) ?></td>
                        <td><?= debt_escape($debt['identity_number']) ?></td>
                        <td><?= debt_escape($debt['phone']) ?></td>
                        <td><?= debt_escape($debt['contract_number']) ?></td>

                        <td>
                            <?= debt_escape($debt['property_code']) ?>
                            - <?= debt_escape($debt['property_name']) ?>
                        </td>

                        <td>
                            <?= $months[(int)$debt['period_month']] ?? '' ?>
                            <?= debt_escape($debt['period_year']) ?>
                        </td>

                        <td>
                            Bs <?= number_format((float)$debt['charge_amount'], 2, ',', '.') ?>
                        </td>

                        <td>
                            Bs <?= number_format((float)$debt['paid_amount'], 2, ',', '.') ?>
                        </td>

                        <td class="balance">
                            Bs <?= number_format((float)$debt['balance'], 2, ',', '.') ?>
                        </td>

                        <td><?= debt_escape($debt['due_date']) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<script>
document.getElementById('searchDebt').addEventListener('input', function() {
    const search = this.value.toLowerCase();
    const rows = document.querySelectorAll('#debtTable tr');

    rows.forEach(function(row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(search) ? '' : 'none';
    });
});
</script>

</body>
</html>
