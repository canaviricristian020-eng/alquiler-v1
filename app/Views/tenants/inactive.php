
<?php
function inactive_tenant_escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquilinos desactivados</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
            color: #222;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        button {
            background: #16a34a;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 5px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Inquilinos desactivados</h2>

    <a class="back" href="index.php?route=tenants">
        ← Volver a inquilinos
    </a>

    <?php if (empty($tenants)): ?>

        <div class="empty">
            No hay inquilinos desactivados.
        </div>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Nombre completo</th>
                    <th>CI</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($tenants as $tenant): ?>
                    <tr>
                        <td><?= inactive_tenant_escape($tenant['full_name']) ?></td>
                        <td><?= inactive_tenant_escape($tenant['identity_number']) ?></td>
                        <td><?= inactive_tenant_escape($tenant['phone']) ?></td>
                        <td><?= inactive_tenant_escape($tenant['email']) ?></td>

                        <td>
                            <form method="POST" action="index.php?route=tenants-activate"
                                  onsubmit="return confirm('¿Deseas recuperar este inquilino?');">

                                <input type="hidden" name="csrf_token"
                                    value="<?= inactive_tenant_escape($_SESSION['csrf_token'] ?? '') ?>">

                                <input type="hidden" name="id"
                                    value="<?= (int)$tenant['id'] ?>">

                                <button type="submit">Recuperar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</div>

</body>
</html>
