
<?php
$user = Auth::user();
$nombre = $user['full_name'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal | AlquilerApp</title>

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
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 6px;
            font-size: 14px;
        }

        .admin-badge {
            background: #dbeafe;
            color: #1d4ed8;
            padding: 9px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-title {
            margin: 25px 0 15px;
            font-size: 17px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            background: #fff;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
        }

        .card-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .card-value {
            font-size: 28px;
            font-weight: bold;
        }

        .card-note {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 10px;
        }

        .welcome-box {
            margin-top: 25px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 25px;
        }

        .welcome-box p {
            color: #64748b;
            line-height: 1.7;
            margin-top: 10px;
            font-size: 14px;
        }

        .module-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .module {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
        }

        .module h3 {
            font-size: 15px;
            margin-bottom: 8px;
        }

        .module p {
            font-size: 13px;
            color: #64748b;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .module-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .cards,
            .module-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header class="topbar">
        <div>
            <h1>Panel principal</h1>
            <p>Resumen general de la administración de alquileres</p>
        </div>

        <div class="admin-badge">ADMINISTRADOR</div>
    </header>

    <h2 class="section-title">Resumen general</h2>

    
<section class="cards">

    <div class="card">
        <div class="card-label">Total de locales</div>
        <div class="card-value">
            <?= (int)$totalProperties ?>
        </div>
        <div class="card-note">Locales registrados en el sistema</div>
    </div>

    <div class="card">
        <div class="card-label">Locales ocupados</div>
        <div class="card-value">
            <?= (int)$occupiedProperties ?>
        </div>
        <div class="card-note">Locales actualmente alquilados</div>
    </div>

    <div class="card">
        <div class="card-label">Locales disponibles</div>
        <div class="card-value">
            <?= (int)$availableProperties ?>
        </div>
        <div class="card-note">Disponibles para alquilar</div>
    </div>

    <div class="card">
        <div class="card-label">Cobros del mes</div>
        <div class="card-value">
            Bs <?= number_format((float)$monthlyCollected, 2, ',', '.') ?>
        </div>
        <div class="card-note">Pagos confirmados este mes</div>
    </div>

</section>


    <section class="welcome-box">
        <h2>Bienvenido, <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?> 👋</h2>

        <p>
            Desde este panel podrás controlar tus locales, inquilinos,
            contratos, pagos, deudas y reportes desde un solo lugar.
            Estamos preparando cada módulo para que los datos sean reales
            y se actualicen automáticamente.
        </p>
    </section>

    <h2 class="section-title">Módulos del sistema</h2>

    <section class="module-grid">

        <div class="module">
            <h3>♙ Inquilinos</h3>
            <p>Registro, información de contacto y búsqueda de inquilinos.</p>
        </div>

        <div class="module">
            <h3>▣ Locales</h3>
            <p>Control de inmuebles, precios y disponibilidad.</p>
        </div>

        <div class="module">
            <h3>▤ Contratos</h3>
            <p>Contratos activos, vencimientos e historial.</p>
        </div>

        <div class="module">
            <h3>＄ Cobros y pagos</h3>
            <p>Registro de pagos, abonos y comprobantes.</p>
        </div>

        <div class="module">
            <h3>⚠ Deudas</h3>
            <p>Mensualidades pendientes, atrasos y saldos.</p>
        </div>

        <div class="module">
            <h3>▥ Reportes</h3>
            <p>Ingresos, movimientos y reportes administrativos.</p>
        </div>

    </section>

</body>
</html>
