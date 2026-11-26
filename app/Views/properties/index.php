
<?php
$properties = $properties ?? [];
$success = $success ?? null;
$error = $error ?? null;

function property_escape($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Locales | AlquilerApp</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.container {
    max-width: 1250px;
    margin: auto;
    padding: 30px;
}

.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.top h1 {
    font-size: 27px;
}

.top p {
    color: #64748b;
    margin-top: 7px;
    font-size: 14px;
}

.btn {
    display: inline-block;
    border: none;
    padding: 12px 17px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
}

.btn-blue {
    background: #2563eb;
    color: white;
}

.btn-blue:hover {
    background: #1d4ed8;
}

.btn-gray {
    background: #e2e8f0;
    color: #334155;
}

.panel {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 24px;
    margin-bottom: 22px;
}

.panel h2 {
    font-size: 18px;
    margin-bottom: 20px;
}

.alert {
    padding: 13px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.form-group {
    margin-bottom: 5px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    background: white;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2563eb;
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

.full {
    grid-column: 1 / -1;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 5px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

th {
    text-align: left;
    background: #f8fafc;
    color: #64748b;
    font-size: 12px;
    text-transform: uppercase;
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
}

td {
    padding: 14px 13px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
}

tbody tr:hover {
    background: #f8fafc;
}

.code {
    font-weight: bold;
    color: #2563eb;
}

.price {
    font-weight: bold;
    white-space: nowrap;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-available {
    background: #dcfce7;
    color: #166534;
}

.status-occupied {
    background: #dbeafe;
    color: #1d4ed8;
}

.status-maintenance {
    background: #fef3c7;
    color: #92400e;
}

.btn-danger {
    background: #fee2e2;
    color: #991b1b;
    padding: 8px 10px;
    font-size: 12px;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #64748b;
}

.back {
    margin-bottom: 20px;
}

@media(max-width: 800px) {
    .container {
        padding: 18px;
    }

    .form-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media(max-width: 550px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

    .panel {
        padding: 17px;
    }
}
</style>
</head>
<body>

<div class="container">

    <div class="back">
        <a href="index.php?route=dashboard" class="btn btn-gray">
            ← Volver al panel
        </a>
    </div>

    <header class="top">
        <div>
            <h1>Gestión de locales</h1>
          
<a href="index.php?route=properties-inactive"
   style="display:inline-block; padding:10px 15px; background:#64748b; color:white; text-decoration:none; border-radius:6px; margin-bottom:15px;">
    Ver locales desactivados
</a>

            <p>Registra, administra y controla tus inmuebles.</p>
        </div>

        <a href="#nuevo-local" class="btn btn-blue">+ Nuevo local</a>
    </header>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= property_escape($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= property_escape($error) ?>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO -->
    <section class="panel" id="nuevo-local">

        <h2>Registrar nuevo inmueble</h2>

        <form action="index.php?route=properties-store" method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= property_escape($_SESSION['csrf_token'] ?? '') ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label for="code">Código *</label>
                    <input type="text" id="code" name="code"
                        placeholder="Ej. L-001" maxlength="30" required>
                </div>

                <div class="form-group">
                    <label for="name">Nombre del inmueble *</label>
                    <input type="text" id="name" name="name"
                        placeholder="Ej. Local Central" maxlength="120" required>
                </div>

                <div class="form-group">
                    <label for="property_type">Tipo de inmueble</label>
                    <select id="property_type" name="property_type">
                        <option value="Local">Local comercial</option>
                        <option value="Departamento">Departamento</option>
                        <option value="Habitacion">Habitación</option>
                        <option value="Casa">Casa</option>
                        <option value="Oficina">Oficina</option>
                        <option value="Deposito">Depósito</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label for="address">Dirección</label>
                    <input type="text" id="address" name="address"
                        placeholder="Zona, calle o referencia" maxlength="255">
                </div>

                <div class="form-group">
                    <label for="monthly_price">Precio mensual (Bs.) *</label>
                    <input type="number" id="monthly_price" name="monthly_price"
                        min="0" step="0.01" placeholder="0.00" required>
                </div>

                <div class="form-group full">
                    <label for="description">Descripción</label>
                    <textarea id="description" name="description"
                        placeholder="Detalles del inmueble..."></textarea>
                </div>

                <div class="form-actions full">
                    <button type="submit" class="btn btn-blue">
                        Guardar inmueble
                    </button>

                    <button type="reset" class="btn btn-gray">
                        Limpiar
                    </button>
                </div>

            </div>
        </form>
    </section>

    <!-- TABLA DE LOCALES -->
    <section class="panel">

        <h2>Locales registrados (<?= count($properties) ?>)</h2>

<!-- BUSCADOR Y FILTROS -->
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;">

    <input type="text"
           id="searchProperty"
           placeholder="Buscar por código, nombre, dirección..."
           style="flex:1;min-width:220px;padding:12px;border:1px solid #cbd5e1;border-radius:8px;">

    <select id="filterPropertyStatus"
            style="padding:12px;border:1px solid #cbd5e1;border-radius:8px;">
        <option value="">Todos los estados</option>
        <option value="disponible">Disponible</option>
        <option value="ocupado">Ocupado</option>
        <option value="mantenimiento">Mantenimiento</option>
    </select>

</div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Dirección</th>
                        <th>Precio mensual</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($properties)): ?>

                    <tr>
                        <td colspan="7" class="empty">
                            Todavía no hay inmuebles registrados.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($properties as $property): ?>

                        <tr>
                            <td class="code">
                                <?= property_escape($property['code']) ?>
                            </td>

                            <td>
                                <?= property_escape($property['name']) ?>
                            </td>

                            <td>
                                <?= property_escape($property['property_type']) ?>
                            </td>

                            <td>
                                <?= property_escape($property['address'] ?: '—') ?>
                            </td>

                            <td class="price">
                                Bs. <?= number_format((float)$property['monthly_price'], 2) ?>
                            </td>

                            <td>
                                <?php
                                $status = $property['status'];
                                $statusLabels = [
                                    'available' => 'Disponible',
                                    'occupied' => 'Ocupado',
                                    'maintenance' => 'Mantenimiento',
                                    'inactive' => 'Inactivo'
                                ];
                                ?>
                                <span class="status status-<?= property_escape($status) ?>">
                                    <?= property_escape($statusLabels[$status] ?? $status) ?>
                                </span>
                            </td>

                            <td>
                                <form action="index.php?route=properties-deactivate"
                                    method="POST"
                                    onsubmit="return confirm('¿Seguro que deseas desactivar este inmueble?');">

                                    <input type="hidden" name="csrf_token"
                                        value="<?= property_escape($_SESSION['csrf_token'] ?? '') ?>">

                                    <input type="hidden" name="id"
                                        value="<?= (int)$property['id'] ?>">

                                    <button type="submit" class="btn btn-danger">
                                        Desactivar
                                    </button>
                                    <a href="index.php?route=properties-edit&id=<?= (int)$property['id'] ?>"
   style="display:inline-block;padding:8px 12px;background:#2563eb;color:white;text-decoration:none;border-radius:6px;font-size:13px;margin-right:5px;">
    Editar
</a>
                        
                                </form>



                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('searchProperty');
    const statusFilter = document.getElementById('filterPropertyStatus');

    const table = document.querySelector('table');

    if (!table || !searchInput || !statusFilter) return;

    const rows = table.querySelectorAll('tbody tr');

    function filterProperties() {

        const search = searchInput.value.toLowerCase().trim();
        const status = statusFilter.value.toLowerCase();

        rows.forEach(row => {

            const text = row.innerText.toLowerCase();

            const matchesSearch = text.includes(search);
            const matchesStatus = !status || text.includes(status);

            row.style.display =
                matchesSearch && matchesStatus ? '' : 'none';

        });
    }

    searchInput.addEventListener('input', filterProperties);
    statusFilter.addEventListener('change', filterProperties);

});
</script>

</body>
</html>
