
<?php
function payment_create_escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$csrf = $_SESSION['csrf_token'] ?? '';
$old = $old ?? [];

$oldContract = (string)($old['contract_id'] ?? '');
$oldAmount = (string)($old['amount'] ?? '');
$oldDate = (string)($old['payment_date'] ?? date('Y-m-d'));
$oldMethod = (string)($old['payment_method'] ?? '');
$oldReference = (string)($old['reference'] ?? '');
$oldNotes = (string)($old['notes'] ?? '');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar pago</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 650px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }

        h1 {
            margin-top: 0;
            color: #222;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .balance {
            background: #eff6ff;
            color: #1e40af;
            padding: 13px;
            border-radius: 6px;
            margin-top: 15px;
            display: none;
        }

        .warning {
            background: #fff1f2;
            color: #be123c;
            padding: 13px;
            border-radius: 6px;
            margin-top: 12px;
            display: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Registrar pago</h1>

    <?php if (!empty($error)): ?>
        <div class="error">
            <?= payment_create_escape($error) ?>
        </div>
    <?php endif; ?>

    <form action="index.php?route=payments-store" method="POST" id="paymentForm">

        <input type="hidden" name="csrf_token"
               value="<?= payment_create_escape($csrf) ?>">

        <label>Contrato / Inquilino</label>

        <select name="contract_id" id="contract_id" required>
            <option value="">Seleccionar contrato</option>

            <?php foreach ($contracts as $contract): ?>
                <option
                    value="<?= (int)$contract['id'] ?>"
                    data-balance="<?= payment_create_escape($contract['balance']) ?>"
                    <?= $oldContract === (string)$contract['id'] ? 'selected' : '' ?>
                >
                    <?= payment_create_escape($contract['contract_number']) ?>
                    - <?= payment_create_escape($contract['tenant_name']) ?>
                    - <?= payment_create_escape($contract['property_code']) ?>
                    - Debe: Bs <?= number_format((float)$contract['balance'], 2) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="balance" id="balanceBox"></div>

        <label>Monto pagado (Bs)</label>

        <input
            type="number"
            name="amount"
            id="amount"
            min="0.01"
            step="0.01"
            required
            placeholder="Ej. 300"
            value="<?= payment_create_escape($oldAmount) ?>"
        >

        <div class="warning" id="warningBox"></div>

        <label>Fecha del pago</label>

        <input
            type="date"
            name="payment_date"
            value="<?= payment_create_escape($oldDate) ?>"
            required
        >

        <label>Método de pago</label>

        <select name="payment_method" required>
            <option value="">Seleccionar método</option>
            <option value="cash" <?= $oldMethod === 'cash' ? 'selected' : '' ?>>Efectivo</option>
            <option value="transfer" <?= $oldMethod === 'transfer' ? 'selected' : '' ?>>Transferencia</option>
            <option value="other" <?= $oldMethod === 'other' ? 'selected' : '' ?>>Otro</option>
        </select>

        <label>Número de referencia (opcional)</label>

        <input
            type="text"
            name="reference"
            value="<?= payment_create_escape($oldReference) ?>"
        >

        <label>Observaciones (opcional)</label>

        <textarea name="notes"><?= payment_create_escape($oldNotes) ?></textarea>

        <button type="submit" id="submitButton">Registrar pago</button>

    </form>

    <a class="back" href="index.php?route=payments">
        ← Volver al historial de pagos
    </a>

</div>

<script>
const contractSelect = document.getElementById('contract_id');
const amountInput = document.getElementById('amount');
const balanceBox = document.getElementById('balanceBox');
const warningBox = document.getElementById('warningBox');
const submitButton = document.getElementById('submitButton');

let currentBalance = 0;

function checkPayment() {
    const selected = contractSelect.options[contractSelect.selectedIndex];

    if (!selected || !selected.value) {
        currentBalance = 0;
        balanceBox.style.display = 'none';
        warningBox.style.display = 'none';
        submitButton.disabled = false;
        return;
    }

    currentBalance = parseFloat(selected.dataset.balance) || 0;

    balanceBox.style.display = 'block';
    balanceBox.textContent = 'Deuda pendiente: Bs ' + currentBalance.toFixed(2);

    const amount = parseFloat(amountInput.value) || 0;

    if (amount > currentBalance) {
        warningBox.style.display = 'block';
        warningBox.textContent =
            'La deuda pendiente es Bs ' + currentBalance.toFixed(2) +
            '. No puedes registrar un pago de Bs ' + amount.toFixed(2) + '.';

        submitButton.disabled = true;
    } else {
        warningBox.style.display = 'none';
        submitButton.disabled = false;
    }
}

contractSelect.addEventListener('change', checkPayment);
amountInput.addEventListener('input', checkPayment);

checkPayment();
</script>

</body>
</html>
