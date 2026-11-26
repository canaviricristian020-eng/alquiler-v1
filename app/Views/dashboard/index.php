
<?php
$user = $user ?? [];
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
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #0f172a;
            color: #fff;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            padding: 5px 10px 30px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 10px;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #1e293b;
            color: #fff;
        }

        .menu a.active {
            border-left: 3px solid #3b82f6;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid #334155;
        }

        .user-info {
            padding: 10px;
            font-size: 13px;
            color: #cbd5e1;
            margin-bottom: 10px;
        }

        .logout button {
            width: 100%;
            padding: 11px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: transparent;
            color: #fff;
            cursor: pointer;
        }

        .logout button:hover {
            background: #334155;
        }

        .main {
            flex: 1;
            min-width: 0;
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

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 15px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .menu-title {
                padding-left: 5px;
            }

            .sidebar-bottom {
                margin-top: 15px;
                padding-top: 15px;
            }

            .main {
                padding: 20px 15px;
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

<div class="layout">

    <!-- MENÚ LATERAL -->
    <aside class="sidebar">

        <div class="brand">Alquiler<span>App</span></div>

        <div class="menu-title">MENÚ PRINCIPAL</div>

        <nav class="menu">
            <a href="index.php?route=dashboard" class="active">▦ &nbsp; Panel principal</a>
            <a href="index.php?route=tenants">♙ &nbsp; Inquilinos</a>
            <a href="index.php?route=properties">▣ &nbsp; Locales</a>
            <a href="index.php?route=contracts">Contratos</a>
            <a href="index.php?route=charges">Cobros mensuales</a>
            <a href="index.php?route=payments">Historial de pagos</a>
            <a href="index.php?route=debts">Deudas</a>
            <a href="#">▥ &nbsp; Reportes</a>
        </nav>  

        <div class="sidebar-bottom">

            <div class="user-info">
                Sesión iniciada<br>
                <strong><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></strong>
            </div>

            <form class="logout" action="index.php?route=logout" method="POST">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">↪ Cerrar sesión</button>
            </form>

        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main">

        <header class="topbar">
            <div>
                <h1>Panel principal</h1>
                <p>Resumen general de la administración de alquileres</p>
            </div>

            <div class="admin-badge">ADMINISTRADOR</div>
        </header>

        <h2 class="section-title">Resumen general</h2>

        <!-- TARJETAS -->
        <section class="cards">

            <div class="card">
                <div class="card-label">Total de locales</div>
                <div class="card-value">—</div>
                <div class="card-note">Se conectará a la base de datos</div>
            </div>

            <div class="card">
                <div class="card-label">Locales ocupados</div>
                <div class="card-value">—</div>
                <div class="card-note">Contratos activos</div>
            </div>

            <div class="card">
                <div class="card-label">Locales disponibles</div>
                <div class="card-value">—</div>
                <div class="card-note">Disponibles para alquilar</div>
            </div>

            <div class="card">
                <div class="card-label">Cobros del mes</div>
                <div class="card-value">Bs —</div>
                <div class="card-note">Se calculará automáticamente</div>
            </div>

        </section>

        <!-- BIENVENIDA -->
        <section class="welcome-box">
            <h2>Bienvenido, <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?> 👋</h2>
            <p>
                Desde este panel podrás controlar tus locales, inquilinos,
                contratos, pagos, deudas y reportes desde un solo lugar.
                Estamos preparando cada módulo para que los datos sean reales
                y se actualicen automáticamente.
            </p>
        </section>

        <!-- MÓDULOS -->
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

    </main>

</div>

</body>
</html>
