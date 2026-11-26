
<?php
function tenant_edit_escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar inquilino - AlquilerApp</title>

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
    font-weight: bold;
    font-size: 14px;
}

input, textarea {
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    width: 100%;
    font-size: 14px;
    outline: none;
}

input:focus, textarea:focus {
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

    .full {
        grid-column: auto;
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

        <h1>Editar inquilino</h1>
        <p class="subtitle">Actualiza la información personal del inquilino.</p>

        <form action="index.php?route=tenants-update" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= tenant_edit_escape($_SESSION['csrf_token'] ?? '') ?>">

            <input type="hidden" name="id"
                   value="<?= tenant_edit_escape($tenant['id']) ?>">

            <div class="form-grid">

                <div class="field">
                    <label>Nombre completo *</label>
                    <input type="text" name="full_name"
                           maxlength="150" required
                           value="<?= tenant_edit_escape($tenant['full_name']) ?>">
                </div>

                <div class="field">
                    <label>CI *</label>
                    <input type="text" name="identity_number"
                           maxlength="30" required
                           value="<?= tenant_edit_escape($tenant['identity_number']) ?>">
                </div>

                <div class="field">
                    <label>Celular</label>
                    <input type="text" name="phone"
                           value="<?= tenant_edit_escape($tenant['phone'] ?? '') ?>">
                </div>

                <div class="field">
                    <label>Correo electrónico</label>
                    <input type="email" name="email"
                   value="<?= tenant_edit_escape($tenant['email'] ?? '') ?>">
                </div>

                <div class="field full">
                    <label>Dirección</label>
                    <input type="text" name="address"
                   value="<?= tenant_edit_escape($tenant['address'] ?? '') ?>">
                </div>

                <div class="field full">
                    <label>Observaciones</label>
                    <textarea name="notes"><?= tenant_edit_escape($tenant['notes'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn save">Guardar cambios</button>

                <a href="index.php?route=tenants" class="btn back">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
