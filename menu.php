<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

require_once 'conexion.php';
if (!isset($pdo) && isset($conexion)) {
    $pdo = $conexion;
}

$logo_institucion = '';
try {
    if (isset($pdo)) {
        $stmt = $pdo->query("SELECT logo FROM institucion LIMIT 1");
        $inst = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($inst && !empty($inst['logo']) && file_exists('img/' . $inst['logo'])) {
            $logo_institucion = 'img/' . $inst['logo'];
        }
    }
} catch (PDOException $e) {
}

$nombre_usuario = $_SESSION['nombre'] ?? 'Administrador';
$rol_usuario    = $_SESSION['rol'] ?? 'Administrador';
$pagina_actual  = basename($_SERVER['PHP_SELF']);

$es_modulo_usuarios      = in_array($pagina_actual, ['crear_usuario.php', 'usuarios.php', 'editar_usuario.php', 'ver_usuario.php']);
$es_modulo_docentes    = in_array($pagina_actual, ['docentes.php']);
$es_modulo_estudiantes = in_array($pagina_actual, ['matriculas.php']);
$es_modulo_academico   = $es_modulo_docentes;
$es_modulo_geografico  = in_array($pagina_actual, ['provincias.php', 'cantones.php']);
$es_modulo_configuracion = in_array($pagina_actual, ['datos_institucion.php', 'periodos.php', 'niveles.php', 'provincias.php', 'cantones.php']);
?>

<style>
    .sidebar {
        width: 280px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #0f172a;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        padding: 30px 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        z-index: 1000;
        box-shadow: 10px 0 30px rgba(0, 0, 0, 0.4);
        overflow-y: auto;
        transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .sidebar-brand {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 8px;
        margin-bottom: 25px;
        width: 100%;
    }

    .brand-logo {
        max-width: 210px;
        max-height: 130px;
        width: 100%;
        object-fit: contain;
        background-color: #ffffff;
        padding: 6px 10px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        transition: all 0.3s ease;
    }

    .brand-icon-fallback {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #ffffff;
    }

    .sidebar-brand h2 {
        font-size: 22px;
        font-weight: 700;
        color: #ffffff;
        margin: 0;
        letter-spacing: 1px;
    }

    .brand-subtitle {
        font-size: 7.5px;
        font-weight: 600;
        color: #818cf8;
        text-transform: uppercase;
        display: block;
        width: 100%;
    }

    .user-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        padding: 12px 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.2);
        border: 1px solid rgba(99, 102, 241, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #818cf8;
        font-size: 16px;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-size: 14px;
        font-weight: 600;
        color: #f8fafc;
    }

    .user-role {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .nav-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
    }

    .nav-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        font-weight: 600;
        margin: 10px 0 5px 5px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        color: #94a3b8;
        text-decoration: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        border: 1px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .nav-link-content {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .nav-link i {
        font-size: 16px;
        width: 20px;
        text-align: center;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }

    .nav-link.active {
        background: #eef2ff !important;
        color: #4f46e5 !important;
        border: 1px solid #c7d2fe !important;
        box-shadow: none !important;
        font-weight: 600 !important;
    }

    .nav-link.active i,
    .nav-link.active span,
    .nav-link.active .arrow-icon {
        color: #4f46e5 !important;
    }

    .submenu {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding-left: 36px;
        margin-top: 0;
        margin-bottom: 0;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease, margin 0.3s ease;
    }

    .submenu-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 14px;
        color: #94a3b8;
        text-decoration: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        border: 1px solid transparent;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .submenu-link:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
    }

    .submenu-link.active {
        background: #eef2ff !important;
        color: #4f46e5 !important;
        border: 1px solid #c7d2fe !important;
        font-weight: 600 !important;
    }

    .submenu-link.active i,
    .submenu-link.active span {
        color: #4f46e5 !important;
    }

    /* Submenú anidado */
    .nested-dropdown {
        display: flex;
        flex-direction: column;
    }

    .nested-link {
        justify-content: space-between;
    }

    .nested-submenu {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding-left: 15px;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
    }

    .nested-dropdown:hover .nested-submenu,
    .nested-dropdown.is-active .nested-submenu {
        max-height: 200px;
        opacity: 1;
        margin-top: 4px;
        margin-bottom: 4px;
    }

    .nested-dropdown:hover .nested-link .arrow-icon,
    .nested-dropdown.is-active .nested-link .arrow-icon {
        transform: rotate(180deg);
    }

    .arrow-icon {
        font-size: 11px;
        transition: transform 0.3s ease;
    }

    .nav-item-dropdown:hover .submenu,
    .nav-item-dropdown.is-active .submenu {
        max-height: 500px;
        opacity: 1;
        margin-top: 4px;
        margin-bottom: 6px;
    }

    .nav-item-dropdown:hover > .nav-link .arrow-icon,
    .nav-item-dropdown.is-active > .nav-link .arrow-icon {
        transform: rotate(180deg);
    }

    .sidebar-footer {
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-logout {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #f87171;
        text-decoration: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.2);
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    body.light-mode .sidebar {
        background: #ffffff !important;
        border-right: 1px solid #e2e8f0 !important;
        box-shadow: 10px 0 30px rgba(0, 0, 0, 0.05) !important;
    }

    body.light-mode .brand-logo {
        background-color: transparent !important;
        box-shadow: none !important;
    }

    body.light-mode .sidebar-brand h2,
    body.light-mode .user-name {
        color: #0f172a !important;
    }

    body.light-mode .brand-subtitle {
        color: #4f46e5 !important;
    }

    body.light-mode .user-card {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }

    body.light-mode .user-role {
        color: #64748b !important;
    }

    body.light-mode .nav-label {
        color: #94a3b8 !important;
    }

    body.light-mode .nav-link {
        color: #475569 !important;
    }

    body.light-mode .nav-link:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    body.light-mode .nav-link.active {
        background: #eef2ff !important;
        color: #4f46e5 !important;
        border: 1px solid #c7d2fe !important;
    }

    body.light-mode .submenu-link {
        color: #64748b !important;
    }

    body.light-mode .submenu-link:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    body.light-mode .submenu-link.active {
        background: #eef2ff !important;
        color: #4f46e5 !important;
        border: 1px solid #c7d2fe !important;
    }

    body.light-mode .sidebar-footer {
        border-top-color: #e2e8f0 !important;
    }

    body.light-mode .btn-logout {
        background: rgba(239, 68, 68, 0.08) !important;
        border-color: rgba(239, 68, 68, 0.2) !important;
        color: #dc2626 !important;
    }

    body.light-mode .btn-logout:hover {
        background: rgba(239, 68, 68, 0.15) !important;
    }

    @media (max-width: 900px) {
        .sidebar {
            width: 80px;
            padding: 20px 10px;
        }
        .sidebar-brand h2, .brand-subtitle, .user-details, .nav-label, .nav-link span, .btn-logout span, .submenu, .arrow-icon {
            display: none !important;
        }
        .brand-logo {
            max-width: 55px;
            max-height: 55px;
            padding: 2px;
        }
        .user-card {
            justify-content: center;
            padding: 10px 0;
        }
        .nav-link, .btn-logout {
            justify-content: center;
            padding: 12px;
        }
    }
</style>

<aside class="sidebar">
    <div class="sidebar-brand">
        <?php if (!empty($logo_institucion)): ?>
            <img src="<?= htmlspecialchars($logo_institucion) ?>" alt="Logo Institución" class="brand-logo">
        <?php else: ?>
            <div class="brand-icon-fallback">
                <i class="fa-solid fa-school"></i>
            </div>
        <?php endif; ?>
        <h2>SAGA</h2>
        <span class="brand-subtitle">SISTEMA ADMINISTRATIVO & GESTIÓN ACADEMICA</span>
    </div>

    <div class="user-card">
        <div class="user-avatar">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <div class="user-details">
            <span class="user-name"><?= htmlspecialchars($nombre_usuario) ?></span>
            <span class="user-role">
                <i class="fa-solid fa-circle" style="font-size: 7px; color: #34d399;"></i> <?= ucfirst(htmlspecialchars($rol_usuario)) ?>
            </span>
        </div>
    </div>

    <nav class="nav-menu">
        <p class="nav-label">Navegación Principal</p>
        
        <a href="dashboard.php" class="nav-link <?= ($pagina_actual == 'dashboard.php') ? 'active' : '' ?>">
            <div class="nav-link-content">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </div>
        </a>
        
        <a href="#accesos" class="nav-link">
            <div class="nav-link-content">
                <i class="fa-solid fa-bolt"></i>
                <span>Accesos Directos</span>
            </div>
        </a>

        <!-- MENÚ MATRÍCULAS -->
        <a href="matriculas.php" class="nav-link <?= ($pagina_actual == 'matriculas.php') ? 'active' : '' ?>">
            <div class="nav-link-content">
                <i class="fa-solid fa-clipboard-user"></i>
                <span>Matrículas</span>
            </div>
        </a>

        <div class="nav-item-dropdown <?= $es_modulo_usuarios ? 'is-active' : '' ?>">
            <div class="nav-link <?= $es_modulo_usuarios ? 'active' : '' ?>">
                <div class="nav-link-content">
                    <i class="fa-solid fa-users"></i>
                    <span>Usuarios</span>
                </div>
                <i class="fa-solid fa-chevron-down arrow-icon"></i>
            </div>

            <div class="submenu">
                <a href="crear_usuario.php" class="submenu-link <?= ($pagina_actual == 'crear_usuario.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Crear Usuario</span>
                </a>
                <a href="usuarios.php" class="submenu-link <?= ($pagina_actual == 'usuarios.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-list-ul"></i>
                    <span>Lista de Usuarios</span>
                </a>
            </div>
        </div>

        <!-- MÓDULO ACADÉMICO -->
        <div class="nav-item-dropdown <?= $es_modulo_academico ? 'is-active' : '' ?>">
            <div class="nav-link <?= $es_modulo_academico ? 'active' : '' ?>">
                <div class="nav-link-content">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Académico</span>
                </div>
                <i class="fa-solid fa-chevron-down arrow-icon"></i>
            </div>

            <div class="submenu">
                <!-- Opción Docentes -->
                <a href="docentes.php" class="submenu-link <?= ($pagina_actual == 'docentes.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-chalkboard-user"></i>
                    <span>Docentes</span>
                </a>
            </div>
        </div>

        <a href="#" class="nav-link">
            <div class="nav-link-content">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Reportes</span>
            </div>
        </a>

        <div class="nav-item-dropdown <?= $es_modulo_configuracion ? 'is-active' : '' ?>">
            <div class="nav-link <?= $es_modulo_configuracion ? 'active' : '' ?>">
                <div class="nav-link-content">
                    <i class="fa-solid fa-gear"></i>
                    <span>Configuración</span>
                </div>
                <i class="fa-solid fa-chevron-down arrow-icon"></i>
            </div>

            <div class="submenu">
                <a href="datos_institucion.php" class="submenu-link <?= ($pagina_actual == 'datos_institucion.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-building"></i>
                    <span>Datos Institución</span>
                </a>
                <a href="periodos.php" class="submenu-link <?= ($pagina_actual == 'periodos.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Períodos</span>
                </a>
                <a href="niveles.php" class="submenu-link <?= ($pagina_actual == 'niveles.php') ? 'active' : '' ?>">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Niveles</span>
                </a>

                <!-- Submenú Geográfico -->
                <div class="nested-dropdown <?= $es_modulo_geografico ? 'is-active' : '' ?>">
                    <div class="submenu-link nested-link <?= $es_modulo_geografico ? 'active' : '' ?>">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-earth-americas"></i>
                            <span>Geográfico</span>
                        </div>
                        <i class="fa-solid fa-chevron-down arrow-icon"></i>
                    </div>
                    
                    <div class="nested-submenu">
                        <a href="provincias.php" class="submenu-link <?= ($pagina_actual == 'provincias.php') ? 'active' : '' ?>">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <span>Provincias</span>
                        </a>
                        <a href="cantones.php" class="submenu-link <?= ($pagina_actual == 'cantones.php') ? 'active' : '' ?>">
                            <i class="fa-solid fa-city"></i>
                            <span>Cantones</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>