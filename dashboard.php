<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'conexion.php';

if (!isset($pdo) && isset($conexion)) {
    $pdo = $conexion;
}

try {
    $stmtUsers = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
    $totalUsuarios = $stmtUsers->fetch()['total'] ?? 0;

    $stmtLideres = $pdo->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'lider'");
    $totalLideres  = $stmtLideres->fetch()['total'] ?? 0;

    $stmtLogo = $pdo->query("SELECT logo FROM institucion LIMIT 1");
    $instData = $stmtLogo->fetch(PDO::FETCH_ASSOC);
    $logoInstitucion = $instData['logo'] ?? null;
} catch (Exception $e) {
    $totalUsuarios   = 0;
    $totalLideres    = 0;
    $logoInstitucion = null;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SAGA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.92), rgba(15, 23, 42, 0.88)), 
                        url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
            display: flex;
            flex-direction: column;
        }

        .sidebar {
            width: 280px;
            min-height: 100vh;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            padding: 24px 20px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            padding: 0 8px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .sidebar-brand h2 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-brand h2 span {
            color: #6366f1;
            font-weight: 400;
        }

        .user-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #f1f5f9;
        }

        .user-role {
            font-size: 11px;
            font-weight: 500;
            margin-top: 2px;
        }

        .badge-lider { color: #34d399; }
        .badge-consulta { color: #38bdf8; }

        .nav-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 12px;
            padding: 0 8px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 12px;
        }

        .nav-link:hover, .nav-link.active {
            color: #ffffff;
            background: rgba(99, 102, 241, 0.18);
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .nav-link i {
            font-size: 16px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #f87171;
            text-decoration: none;
            font-size: 14px;
            border-radius: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 35px 40px;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 20px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .theme-toggle-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #f1f5f9;
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            backdrop-filter: blur(10px);
        }

        .theme-toggle-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: scale(1.05);
        }

        .institution-logo-container {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 10px 20px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .top-header-logo {
            max-height: 85px;
            max-width: 280px;
            object-fit: contain;
        }

        .welcome-text h1 {
            font-size: 26px;
            font-weight: 600;
        }

        .welcome-text p {
            font-size: 14px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .metric-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .metric-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            border: 1px solid rgba(99, 102, 241, 0.25);
        }

        .metric-info h3 {
            font-size: 24px;
            font-weight: 700;
        }

        .metric-info p {
            font-size: 13px;
            color: #94a3b8;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #6366f1;
        }

        .shortcuts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        .shortcut-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 24px;
            text-decoration: none;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            gap: 14px;
            position: relative;
            overflow: hidden;
        }

        .shortcut-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.15);
        }

        .shortcut-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(79, 70, 229, 0.2));
            color: #a5b4fc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .shortcut-card h4 {
            font-size: 16px;
            font-weight: 600;
        }

        .shortcut-card p {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.5;
        }

        .shortcut-arrow {
            align-self: flex-end;
            font-size: 12px;
            color: #6366f1;
        }

        .shortcut-card:hover .shortcut-arrow {
            transform: translateX(4px);
        }

        body.light-mode {
            background: #f1f5f9;
            color: #0f172a;
        }

        body.light-mode .sidebar {
            background: rgba(255, 255, 255, 0.85);
            border-right: 1px solid #cbd5e1;
        }

        body.light-mode .sidebar-brand h2 {
            color: #0f172a;
        }

        body.light-mode .user-card,
        body.light-mode .metric-card,
        body.light-mode .shortcut-card,
        body.light-mode .institution-logo-container {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        body.light-mode .user-name,
        body.light-mode .welcome-text h1,
        body.light-mode .metric-info h3,
        body.light-mode .shortcut-card h4,
        body.light-mode .section-title {
            color: #0f172a;
        }

        body.light-mode .welcome-text p,
        body.light-mode .metric-info p,
        body.light-mode .shortcut-card p,
        body.light-mode .nav-link {
            color: #64748b;
        }

        body.light-mode .nav-link:hover, 
        body.light-mode .nav-link.active {
            color: #4f46e5;
            background: rgba(99, 102, 241, 0.1);
        }

        body.light-mode .theme-toggle-btn {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }
            .sidebar-brand h2, .user-details, .nav-link span, .nav-label, .btn-logout span {
                display: none;
            }
            .main-content {
                margin-left: 80px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <?php include_once 'menu.php'; ?>

    <main class="main-content">
        <div class="top-header">
            <div class="welcome-text">
                <h1>Hola, <?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?> 👋</h1>
                <p>Bienvenido al sistema de administración SAGA</p>
            </div>

            <div class="header-actions">
                <button id="theme-toggle" class="theme-toggle-btn" title="Cambiar tema">
                    <i class="fa-solid fa-sun" id="theme-icon"></i>
                </button>
            </div>
        </div>

        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="metric-info">
                    <h3><?= $totalUsuarios ?></h3>
                    <p>Usuarios Registrados</p>
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <div class="metric-info">
                    <h3><?= $totalLideres ?></h3>
                    <p>Líderes de Equipo</p>
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-icon">
                    <i class="fa-solid fa-database"></i>
                </div>
                <div class="metric-info">
                    <h3>Saga</h3>
                    <p>Base de Datos Activa</p>
                </div>
            </div>
        </div>

        <h3 class="section-title" id="accesos">
            <i class="fa-solid fa-bolt"></i> Accesos Directos
        </h3>

        <div class="shortcuts-grid">
            <a href="crear_usuario.php" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-users-gear"></i>
                </div>
                <div>
                    <h4>Gestión de Usuarios</h4>
                    <p>Administra registros, roles y accesos a la plataforma.</p>
                </div>
                <i class="fa-solid fa-chevron-right shortcut-arrow"></i>
            </a>

            <a href="reportes.php" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div>
                    <h4>Módulo de Reportes</h4>
                    <p>Consulta estadísticas y exporta datos del sistema.</p>
                </div>
                <i class="fa-solid fa-chevron-right shortcut-arrow"></i>
            </a>

            <a href="datos_institucion.php" class="shortcut-card">
                <div class="shortcut-icon">
                    <i class="fa-solid fa-sliders"></i>
                </div>
                <div>
                    <h4>Datos Institución</h4>
                    <p>Ajuste de datos generales y cambio de logotipo.</p>
                </div>
                <i class="fa-solid fa-chevron-right shortcut-arrow"></i>
            </a>

            <a href="#" class="shortcut-card" style="border-style: dashed; opacity: 0.6;">
                <div class="shortcut-icon" style="background: transparent; border-style: dashed;">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h4>Nuevo Acceso</h4>
                    <p>Espacio disponible para nuevos módulos.</p>
                </div>
            </a>
        </div>
    </main>

    <?php include_once 'footer.php'; ?>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        if (localStorage.getItem('saga_theme') === 'light') {
            document.body.classList.add('light-mode');
            themeIcon.classList.replace('fa-sun', 'fa-moon');
        }

        themeToggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            const isLight = document.body.classList.contains('light-mode');

            if (isLight) {
                themeIcon.classList.replace('fa-sun', 'fa-moon');
                localStorage.setItem('saga_theme', 'light');
            } else {
                themeIcon.classList.replace('fa-moon', 'fa-sun');
                localStorage.setItem('saga_theme', 'dark');
            }
        });
    </script>
</body>
</html>