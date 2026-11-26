
<?php
function inactive_property_escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locales desactivados</title>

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

    <h2>Locales desactivados</h2>

    <a class="back" href="index.php?route=properties">
        ← Volver a locales
    </a>

    <?php if (empty($properties)): ?>

        <div class="empty">
            No hay locales desactivados.
        </div>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($properties as $property): ?>
                    <tr>
                        <td><?= inactive_property_escape($property['code']) ?></td>
                        <td><?= inactive_property_escape($property['name']) ?></td>
                        <td><?= inactive_property_escape($property['property_type']) ?></td>
                        <td><?= inactive_property_escape($property['address']) ?></td>

                        <td>
                            <form method="POST"
                                  action="index.php?route=properties-activate"
                                  onsubmit="return confirm('¿Deseas recuperar este local?');">

                                <input type="hidden" name="csrf_token"
                                    value="<?= inactive_property_escape($_SESSION['csrf_token'] ?? '') ?>">

                                <input type="hidden" name="id"
                                    value="<?= (int)$property['id'] ?>">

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
