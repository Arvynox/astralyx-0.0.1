<?php

session_start();

if (!isset($_SESSION["user_id"])) {

<<<<<<< HEAD
    header("Location: /astralyx/frontend/login.html");
    exit;
}

require "../backend/config/database.php";

$user = [
    "name" => "Usuario",
    "email" => ""
];

try {

    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("
        SELECT name, email
        FROM users
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ":id" => $_SESSION["user_id"]
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $user = $result;
    }

} catch(Exception $e) {
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Astralyx | Dashboard</title>
    <style>
        :root {
            --bg: #f6f7fb;
            --surface: #ffffff;
            --ink: #17202f;
            --muted: #637083;
            --line: #dfe5ee;
            --brand: #0f766e;
            --blue: #2563eb;
            --shadow: 0 16px 35px rgba(22, 32, 47, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .shell {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: #111827;
            color: #f8fafc;
            padding: 24px 18px;
        }

        .brand {
            align-items: center;
            display: flex;
            gap: 12px;
            margin-bottom: 28px;
        }

        .brand-mark {
            background: var(--brand);
            border-radius: 8px;
            display: grid;
            font-weight: 900;
            height: 38px;
            place-items: center;
            width: 38px;
        }

        .brand span,
        .user-card span {
            color: #aab4c2;
            font-size: 12px;
        }

        .brand strong,
        .user-card strong {
            display: block;
        }

        .nav {
            display: grid;
            gap: 6px;
        }

        .nav a {
            border-radius: 8px;
            color: #cbd5e1;
            font-size: 14px;
            padding: 10px 12px;
        }

        .nav a.active,
        .nav a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        .user-card {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 26px;
            padding-top: 18px;
        }

        .main {
            padding: 28px;
        }

        .topbar {
            align-items: center;
            display: flex;
            gap: 18px;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        h1 {
            font-size: 28px;
            margin: 0;
        }

        .subtle {
            color: var(--muted);
            margin: 6px 0 0;
        }

        .actions,
        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .button {
            align-items: center;
            border: 1px solid transparent;
            border-radius: 8px;
            display: inline-flex;
            font-weight: 900;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
        }

        .button.primary {
            background: var(--brand);
            color: white;
        }

        .button.secondary {
            background: white;
            border-color: var(--line);
            color: var(--ink);
        }

        .grid {
            display: grid;
            gap: 18px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--shadow);
            padding: 22px;
        }

        .panel h2 {
            font-size: 17px;
            margin: 0 0 8px;
        }

        .panel p {
            color: var(--muted);
            line-height: 1.55;
            margin: 0 0 18px;
        }

        .wide {
            grid-column: 1 / -1;
        }

        .status-strip {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .status-item {
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 14px;
        }

        .status-item span {
            color: var(--muted);
            display: block;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-item strong {
            display: block;
            font-size: 24px;
            margin-top: 6px;
        }

        @media (max-width: 980px) {
            .shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .grid,
            .status-strip {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 620px) {
            .main {
                padding: 20px;
            }

            .topbar {
                align-items: stretch;
                flex-direction: column;
            }

            .button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">A</div>
                <div>
                    <strong>Astralyx</strong>
                    <span>Automation Console</span>
                </div>
            </div>
            <nav class="nav">
                <a class="active" href="/astralyx/frontend/dashboard.php">Dashboard</a>
                <a href="/astralyx/frontend/leads.html">Leads & WhatsApp</a>
                <a href="http://localhost:8080/manager/" target="_blank">Evolution Manager</a>
                <a href="/astralyx/backend/logout.php">Cerrar sesion</a>
            </nav>
            <div class="user-card">
                <strong><?php echo htmlspecialchars($user["name"]); ?></strong>
                <span><?php echo htmlspecialchars($user["email"]); ?></span>
            </div>
        </aside>

        <main class="main">
            <section class="topbar">
                <div>
                    <h1>Hola, <?php echo htmlspecialchars($user["name"]); ?></h1>
                    <p class="subtle">Este es tu centro operativo para leads, WhatsApp y Evolution API.</p>
                </div>
                <div class="actions">
                    <a class="button secondary" href="/astralyx/backend/logout.php">Cerrar sesion</a>
                    <a class="button primary" href="/astralyx/frontend/leads.html">Abrir automatizacion</a>
                </div>
            </section>

            <section class="grid">
                <article class="panel">
                    <h2>Leads</h2>
                    <p>Alta, busqueda, filtro por estado, reintentos y exportacion desde una sola pantalla.</p>
                    <div class="card-actions">
                        <a class="button secondary" href="/astralyx/frontend/leads.html">Ver leads</a>
                    </div>
                </article>

                <article class="panel">
                    <h2>WhatsApp</h2>
                    <p>Conexion via Evolution API con acceso al manager local y QR cuando se necesite reconectar.</p>
                    <div class="card-actions">
                        <a class="button secondary" href="http://localhost:8080/manager/" target="_blank">Abrir manager</a>
                    </div>
                </article>

                <article class="panel">
                    <h2>Worker</h2>
                    <p>Ejecucion manual desde el panel para procesar la cola sin entrar a la terminal.</p>
                    <div class="card-actions">
                        <a class="button secondary" href="/astralyx/frontend/leads.html">Ejecutar</a>
                    </div>
                </article>

                <article class="panel wide">
                    <h2>Estado del MVP</h2>
                    <p>La base del producto ya tiene autenticacion, creacion de leads, monitoreo de Evolution API y salida visible del worker.</p>
                    <div class="status-strip">
                        <div class="status-item">
                            <span>Autenticacion</span>
                            <strong>Lista</strong>
                        </div>
                        <div class="status-item">
                            <span>Evolution API</span>
                            <strong>8080</strong>
                        </div>
                        <div class="status-item">
                            <span>WhatsApp</span>
                            <strong>astralyx</strong>
                        </div>
                    </div>
                </article>
            </section>
        </main>
    </div>
</body>
</html>
=======
    header(
        "Location: /astralyx/frontend/login.html"
    );

    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>
    Welcome to Astralyx Dashboard
</h1>

<p>
    Session working correctly.
</p>

<a href="/astralyx/frontend/leads.html">
    Go to Leads
</a>

</body>
</html>
>>>>>>> 4700651a57685574aaae467e49d1485da9863917
