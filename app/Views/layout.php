
<?php
$currentUser = Auth::user();
$nombre = $currentUser['full_name'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AlquilerApp</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #0f172a;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            padding: 5px 10px 30px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            padding: 10px;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #1e293b;
            color: white;
        }

        .menu a.active {
            border-left: 3px solid #3b82f6;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #334155;
        }

        .user-info {
            padding: 10px;
            color: #cbd5e1;
            font-size: 13px;
        }

        .logout button {
            width: 100%;
            padding: 11px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
        }

        .logout button:hover {
            background: #334155;
        }

        .main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 65px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            padding: 0 25px;
            font-weight: bold;
        }

        .workspace {
            flex: 1;
            min-height: 0;
        }

        iframe {
            width: 100%;
            height: calc(100vh - 65px);
            border: none;
            display: block;
            background: #f1f5f9;
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 4px;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            iframe {
                height: 75vh;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">Alquiler<span>App</span></div>

        <div class="menu-title">MENÚ PRINCIPAL</div>

        <nav class="menu">

           

           <a href="index.php?route=dashboard-content" target="contenido" class="active">Panel principal</a>
<a href="index.php?route=tenants" target="contenido">Inquilinos</a>
<a href="index.php?route=properties" target="contenido">Locales</a>
<a href="index.php?route=contracts" target="contenido">Contratos</a>
<a href="index.php?route=charges" target="contenido">Cobros mensuales</a>
<a href="index.php?route=payments" target="contenido">Historial de pagos</a>
<a href="index.php?route=debts" target="contenido">Deudas</a>
<a href="index.php?route=reports" target="contenido">Reportes</a>

        </nav>

        <div class="sidebar-bottom">

            <div class="user-info">
                Sesión iniciada<br>
                <strong>
                    <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>
                </strong>
            </div>

            <form class="logout"
                  action="index.php?route=logout"
                  method="POST"
                  target="_top">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit">↪ Cerrar sesión</button>

            </form>

        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <span id="pageTitle">Panel principal</span>
        </header>

        <section class="workspace">

            <iframe
                name="contenido"
                src="index.php?route=dashboard-content"
                title="Contenido de AlquilerApp">
            </iframe>

        </section>

    </main>

</div>

<script>
    const links = document.querySelectorAll('.menu a');
    const title = document.getElementById('pageTitle');

    links.forEach(link => {
        link.addEventListener('click', function () {
            links.forEach(item => item.classList.remove('active'));

            this.classList.add('active');

            title.textContent = this.textContent.trim();
        });
    });
</script>

</body>
</html>
