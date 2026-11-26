
<?php
function contract_escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Contratos</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
            color: #222;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        h2 {
            margin-top: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        @media(max-width: 650px) {
            body {
                padding: 12px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">
        <h2>Registrar nuevo contrato</h2>

        <?php if (!empty($success)): ?>
            <div class="success">
                <?= contract_escape($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= contract_escape($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=contracts-store">

            <input type="hidden" name="csrf_token"
                value="<?= contract_escape($_SESSION['csrf_token'] ?? '') ?>">

            <div class="form-grid">

                <div class="field">
                    <label>Número de contrato</label>
                    <input type="text" name="contract_number"
                        placeholder="Ej. CONT-001" required maxlength="40">
                </div>

                <div class="field">
                    <label>Inquilino</label>
                    <select name="tenant_id" required>
                        <option value="">Seleccionar inquilino</option>

                        <?php foreach ($tenants as $tenant): ?>
                            <option value="<?= (int)$tenant['id'] ?>">
                                <?= contract_escape($tenant['full_name']) ?>
                                - CI: <?= contract_escape($tenant['identity_number']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field full">
                    <label>Local disponible</label>
                    <select name="property_id" id="propertySelect" required>
                        <option value="">Seleccionar local</option>

                        <?php foreach ($properties as $property): ?>
                            <option
                                value="<?= (int)$property['id'] ?>"
                                data-price="<?= contract_escape($property['monthly_price']) ?>">
                                <?= contract_escape($property['code']) ?>
                                - <?= contract_escape($property['name']) ?>
                                (Bs <?= number_format((float)$property['monthly_price'], 2) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Fecha de inicio</label>
                    <input type="date" name="start_date" required>
                </div>

                <div class="field">
                    <label>Fecha de finalización (opcional)</label>
                    <input type="date" name="end_date">
                </div>

                <div class="field">
                    <label>Alquiler mensual (Bs)</label>
                    <input type="number" name="monthly_rent" id="monthlyRent"
                        min="0.01" step="0.01" required>
                </div>

                <div class="field">
                    <label>Día de vencimiento</label>
                    <input type="number" name="due_day"
                        min="1" max="31" value="1" required>
                </div>

                <div class="field">
                    <label>Depósito o garantía (Bs)</label>
                    <input type="number" name="deposit_amount"
                        min="0" step="0.01" value="0" required>
                </div>

                <div class="field full">
                    <label>Observaciones</label>
                    <textarea name="notes"
                        placeholder="Detalles adicionales del contrato..."></textarea>
                </div>

                <div class="field full">
                    <button type="submit">Registrar contrato</button>
                </div>

            </div>
        </form>
    </div>

    <div class="card">
        <h2>Contratos registrados</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Inquilino</th>
                        <th>Local</th>
                        <th>Inicio</th>
                        <th>Finalización</th>
                        <th>Alquiler</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($contracts)): ?>

                        <tr>
                            <td colspan="7" class="empty">
                                Todavía no hay contratos registrados.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($contracts as $contract): ?>
                            <tr>
                                <td><?= contract_escape($contract['contract_number']) ?></td>
                                <td><?= contract_escape($contract['tenant_name']) ?></td>
                                <td>
                                    <?= contract_escape($contract['property_code']) ?>
                                    - <?= contract_escape($contract['property_name']) ?>
                                </td>
                                <td><?= contract_escape($contract['start_date']) ?></td>
                                <td><?= contract_escape($contract['end_date'] ?? 'Sin fecha') ?></td>
                                <td>Bs <?= number_format((float)$contract['monthly_rent'], 2) ?></td>
                                <td><?= contract_escape($contract['status']) ?></td>

<td>
    <?php if ($contract['status'] === 'active'): ?>

        <form method="POST" action="index.php?route=contracts-finish" onsubmit="return confirm('¿Seguro que deseas finalizar este contrato?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= (int)$contract['id'] ?>">
            <button type="submit">Finalizar</button>
        </form>

        <form method="POST" action="index.php?route=contracts-cancel" onsubmit="return confirm('¿Seguro que deseas cancelar este contrato?');">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= (int)$contract['id'] ?>">
            <button type="submit">Cancelar</button>
        </form>

    <?php else: ?>

        <span>Sin acciones</span>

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

<script>
const propertySelect = document.getElementById('propertySelect');
const monthlyRent = document.getElementById('monthlyRent');

propertySelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const price = selected.dataset.price;

    if (price) {
        monthlyRent.value = price;
    }
});
</script>

</body>
</html>
