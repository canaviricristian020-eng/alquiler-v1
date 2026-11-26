
<?php
function edit_escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar local - AlquilerApp</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,.05);
        }

        h1 {
            margin-top: 0;
            font-size: 25px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: bold;
        }

        input, select, textarea {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            width: 100%;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 18px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .save {
            background: #2563eb;
            color: white;
        }

        .back {
            background: #e2e8f0;
            color: #334155;
        }

        @media(max-width:600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .container {
                margin: 10px auto;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <h1>Editar local</h1>
        <p class="subtitle">Modifica los datos del inmueble registrado.</p>

        <form action="index.php?route=properties-update" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= edit_escape($_SESSION['csrf_token'] ?? '') ?>">

            <input type="hidden" name="id"
                   value="<?= edit_escape($property['id']) ?>">

            <div class="form-grid">

                <div class="field">
                    <label>Código del local *</label>
                    <input type="text" name="code" required maxlength="30"
                           value="<?= edit_escape($property['code']) ?>">
                </div>

                <div class="field">
                    <label>Nombre del local *</label>
                    <input type="text" name="name" required maxlength="120"
                           value="<?= edit_escape($property['name']) ?>">
                </div>

                <div class="field">
                    <label>Tipo de inmueble</label>
                    <input type="text" name="property_type" maxlength="50"
                           value="<?= edit_escape($property['property_type']) ?>">
                </div>

                <div class="field">
                    <label>Precio mensual (Bs)</label>
                    <input type="number" name="monthly_price" required
                           min="0" step="0.01"
                           value="<?= edit_escape($property['monthly_price']) ?>">
                </div>

                <div class="field full">
                    <label>Dirección</label>
                    <input type="text" name="address"
                   value="<?= edit_escape($property['address'] ?? '') ?>">
                </div>

                <div class="field full">
                    <label>Descripción</label>
                    <textarea name="description"><?= edit_escape($property['description'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn save">Guardar cambios</button>

                <a href="index.php?route=properties" class="btn back">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
