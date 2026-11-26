
<?php
function tenant_escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inquilinos - AlquilerApp</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f1f5f9;
    font-family: Arial, sans-serif;
    color: #1e293b;
}

.container {
    max-width: 1250px;
    margin: 30px auto;
    padding: 20px;
}

.header {
    margin-bottom: 25px;
}

.header h1 {
    margin: 0 0 8px;
    font-size: 28px;
}

.header p {
    color: #64748b;
    margin: 0;
}

.card {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.04);
    margin-bottom: 25px;
}

.card h2 {
    margin-top: 0;
    margin-bottom: 20px;
    font-size: 19px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    font-weight: bold;
    font-size: 14px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
}

input:focus, textarea:focus {
    border-color: #2563eb;
}

textarea {
    resize: vertical;
    min-height: 85px;
}

.btn {
    padding: 12px 18px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background: #2563eb;
    color: white;
    margin-top: 20px;
}

.btn-back {
    background: #e2e8f0;
    color: #334155;
}

.alert {
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.search {
    width: 100%;
    max-width: 420px;
    margin-bottom: 18px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    text-align: left;
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
}

th {
    background: #f8fafc;
    color: #475569;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #64748b;
}

.badge {
    display: inline-block;
    background: #dcfce7;
    color: #166534;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

@media(max-width:700px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }

    .container {
        padding: 12px;
        margin: 10px auto;
    }

    .card {
        padding: 18px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Inquilinos</h1>
        <p>Registro y administración de inquilinos</p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert success">
            <?= tenant_escape($success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert error">
            <?= tenant_escape($error) ?>
        </div>
    <?php endif; ?>

    <!-- REGISTRO -->
    <div class="card">

        <h2>Registrar nuevo inquilino</h2>

        <form action="index.php?route=tenants-store" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= tenant_escape($_SESSION['csrf_token'] ?? '') ?>">

            <div class="form-grid">

                <div class="field">
                    <label>Nombre completo *</label>
                    <input type="text" name="full_name"
                           maxlength="150" required
                           placeholder="Nombre y apellidos">
                </div>

                <div class="field">
                    <label>Cédula de identidad (CI) *</label>
                    <input type="text" name="identity_number"
                           maxlength="30" required
                           placeholder="Número de CI">
                </div>

                <div class="field">
                    <label>Celular</label>
                    <input type="text" name="phone"
                           placeholder="Número de contacto">
                </div>

                <div class="field">
                    <label>Correo electrónico</label>
                    <input type="email" name="email"
                           placeholder="correo@ejemplo.com">
                </div>

                <div class="field full">
                    <label>Dirección</label>
                    <input type="text" name="address"
                           placeholder="Dirección del inquilino">
                </div>

                <div class="field full">
                    <label>Observaciones</label>
                    <textarea name="notes"
                      placeholder="Información adicional del inquilino..."></textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Registrar inquilino
            </button>

        </form>
    </div>

    <!-- LISTADO -->
    <div class="card">

        <h2>Inquilinos registrados</h2>

        <input type="text" id="searchTenant"
               class="search"
               placeholder="Buscar por nombre, CI o celular...">

        <div class="table-wrapper">
            <table id="tenantTable">

                <thead>
                    <tr>
                        <th>Nombre completo</th>
                        <th>CI</th>
                        <th>Celular</th>
                        <th>Correo</th>
                        <th>Dirección</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                        <th>
<a href="index.php?route=tenants-inactive"
   style="display:inline-block; padding:10px 15px; background:#64748b; color:white; text-decoration:none; border-radius:6px; margin-bottom:15px;">
    Ver inquilinos desactivados
</a>

</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($tenants)): ?>

                    <tr>
                        <td colspan="7" class="empty">
                            Aún no hay inquilinos registrados.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($tenants as $tenant): ?>

                        <tr>
                            <td><?= tenant_escape($tenant['full_name']) ?></td>
                            <td><?= tenant_escape($tenant['identity_number']) ?></td>
                            <td><?= tenant_escape($tenant['phone']) ?></td>
                            <td><?= tenant_escape($tenant['email']) ?></td>
                            <td><?= tenant_escape($tenant['address']) ?></td>
                            <td>
                                <span class="badge">Activo</span>
                            </td>
                            <td>
    <a href="index.php?route=tenants-edit&id=<?= (int)$tenant['id'] ?>"
       style="display:inline-block;padding:8px 12px;background:#2563eb;color:white;text-decoration:none;border-radius:6px;font-size:13px;">
        Editar     
    </a>
</td>
<td><form method="POST" action="index.php?route=tenants-deactivate"
      onsubmit="return confirm('¿Seguro que deseas desactivar este inquilino?');">

    <input type="hidden" name="csrf_token"
        value="<?= tenant_escape($_SESSION['csrf_token'] ?? '') ?>">

    <input type="hidden" name="id"
        value="<?= (int)$tenant['id'] ?>">

    <button type="submit"
        style="background:#dc2626;color:white;border:none;padding:8px 12px;border-radius:5px;cursor:pointer;">
        Desactivar
    </button>
</form></td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>

    <a href="index.php?route=dashboard" class="btn btn-back">
        Volver al panel
    </a>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('searchTenant');
    const table = document.getElementById('tenantTable');

    search.addEventListener('input', function () {

        const value = search.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(function (row) {

            const text = row.innerText.toLowerCase();

            row.style.display = text.includes(value) ? '' : 'none';

        });

    });

});
</script>

</body>
</html>
