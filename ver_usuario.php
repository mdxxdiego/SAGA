<?php
// ver_usuario.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Conexión centralizada a la base de datos
require_once 'conexion.php';

// Obtener ID del usuario desde la URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$usuario_datos = null;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $usuario_datos = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $usuario_datos = null;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Usuario - SAGA Panel</title>
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Evita destellos de color al cargar la página -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('saga_theme') || 'dark';
            if (savedTheme === 'light') {
                document.body.classList.add('light-mode');
            }
        })();
    </script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        /* --- MODO OSCURO (PREDETERMINADO) --- */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.92), rgba(15, 23, 42, 0.88)), 
                        url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
            display: flex;
        }

        .dashboard-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
        }

        /* SOBREESCRITURA DEL MENU LATERAL INCLUIDO */
        .sidebar, 
        aside, 
        .dashboard-container > div:first-child, 
        .dashboard-container > nav:first-child {
            width: 280px !important;
            min-width: 280px !important;
            max-width: 280px !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            height: 100vh !important;
            z-index: 100 !important;
        }

        /* CONTENIDO PRINCIPAL: Desplazado al lado del sidebar */
        .main-content {
            flex: 1;
            padding: 35px 40px 35px 320px !important; /* 320px = 280px del menú + 40px espacio */
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
            flex-wrap: wrap;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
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

        /* BOTÓN INTERRUPTOR MODO CLARO/OSCURO */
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

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(-3px);
        }

        /* TARJETA DE DETALLES */
        .card-detail {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 2rem 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 850px;
            margin: 0 auto;
        }

        .card-title {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 12px;
            color: #ffffff;
        }

        .card-title i {
            color: #6366f1;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 24px;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 1.8rem;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #ffffff;
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
            flex-shrink: 0;
        }

        .profile-info h2 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 4px;
            color: #ffffff;
        }

        .profile-info p {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.8rem;
        }

        .detail-item {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            padding: 1rem 1.25rem;
        }

        .detail-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            font-weight: 600;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-label i {
            color: #6366f1;
        }

        .detail-value {
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
        }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .badge-administrador { 
            background: rgba(99, 102, 241, 0.18); 
            color: #818cf8; 
            border: 1px solid rgba(99, 102, 241, 0.3); 
        }
        .badge-administrativo { 
            background: rgba(14, 165, 233, 0.18); 
            color: #38bdf8; 
            border: 1px solid rgba(14, 165, 233, 0.3); 
        }
        .badge-representante { 
            background: rgba(168, 85, 247, 0.18); 
            color: #a78bfa; 
            border: 1px solid rgba(168, 85, 247, 0.3); 
        }
        .badge-alumno { 
            background: rgba(34, 197, 94, 0.18); 
            color: #4ade80; 
            border: 1px solid rgba(34, 197, 94, 0.3); 
        }

        .card-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 1.5rem;
            flex-wrap: wrap;
        }

        .btn-regresar {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-regresar:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(-2px);
        }

        .btn-edit {
            padding: 10px 24px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #ffffff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.5);
        }

        .error-card {
            text-align: center;
            padding: 3rem 1.5rem;
        }

        .error-card i {
            font-size: 3.5rem;
            color: #f87171;
            margin-bottom: 1rem;
        }

        .error-card h2 {
            margin-bottom: 0.5rem;
        }

        /* --- MODO CLARO --- */
        body.light-mode {
            background: #f1f5f9;
            color: #0f172a;
        }

        body.light-mode .sidebar,
        body.light-mode aside,
        body.light-mode .dashboard-container > div:first-child,
        body.light-mode .dashboard-container > nav:first-child {
            background: #ffffff !important;
            border-right: 1px solid #cbd5e1 !important;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.03);
        }

        body.light-mode .sidebar-brand h2,
        body.light-mode .sidebar-brand h2 span {
            color: #0f172a !important;
        }

        body.light-mode .user-card {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
        }

        body.light-mode .user-name {
            color: #0f172a !important;
        }

        body.light-mode .nav-label {
            color: #64748b !important;
        }

        body.light-mode .nav-link {
            color: #475569 !important;
        }

        body.light-mode .nav-link:hover, 
        body.light-mode .nav-link.active {
            color: #4f46e5 !important;
            background: rgba(99, 102, 241, 0.12) !important;
            border: 1px solid rgba(99, 102, 241, 0.3) !important;
        }

        body.light-mode .btn-logout {
            background: rgba(239, 68, 68, 0.08) !important;
            border-color: rgba(239, 68, 68, 0.2) !important;
            color: #dc2626 !important;
        }

        body.light-mode .btn-logout:hover {
            background: rgba(239, 68, 68, 0.15) !important;
            color: #b91c1c !important;
        }

        body.light-mode .card-detail {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        body.light-mode .card-title,
        body.light-mode .welcome-text h1 {
            color: #0f172a;
            border-bottom-color: #e2e8f0;
        }

        body.light-mode .welcome-text p,
        body.light-mode .profile-info p,
        body.light-mode .detail-label {
            color: #64748b;
        }

        body.light-mode .profile-info h2,
        body.light-mode .detail-value {
            color: #0f172a;
        }

        body.light-mode .profile-header,
        body.light-mode .card-actions {
            border-color: #e2e8f0;
        }

        body.light-mode .detail-item {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        body.light-mode .btn-regresar,
        body.light-mode .btn-back {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #475569;
        }

        body.light-mode .btn-regresar:hover,
        body.light-mode .btn-back:hover {
            background: #f1f5f9;
        }

        body.light-mode .theme-toggle-btn {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        body.light-mode .badge-administrador { 
            background: rgba(99, 102, 241, 0.12); 
            color: #4f46e5; 
            border-color: rgba(99, 102, 241, 0.2); 
        }
        body.light-mode .badge-administrativo { 
            background: rgba(14, 165, 233, 0.12); 
            color: #0284c7; 
            border-color: rgba(14, 165, 233, 0.2); 
        }
        body.light-mode .badge-representante { 
            background: rgba(168, 85, 247, 0.12); 
            color: #7c3aed; 
            border-color: rgba(168, 85, 247, 0.2); 
        }
        body.light-mode .badge-alumno { 
            background: rgba(34, 197, 94, 0.12); 
            color: #16a34a; 
            border-color: rgba(34, 197, 94, 0.2); 
        }

        /* RESPONSIVO EN PANTALLAS PEQUEÑAS */
        @media (max-width: 992px) {
            .sidebar, 
            aside, 
            .dashboard-container > div:first-child, 
            .dashboard-container > nav:first-child {
                position: relative !important;
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
            }
            .main-content {
                padding: 20px !important;
            }
            .dashboard-container {
                flex-direction: column;
            }
        }

        @media (max-width: 600px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
            .top-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            .card-detail {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <!-- Menú Lateral -->
        <?php include 'menu.php'; ?>

        <!-- Contenido Principal -->
        <main class="main-content">
            
            <div class="top-header">
                <div class="welcome-text">
                    <h1>Detalles del Usuario 👤</h1>
                    <p>Información detallada de la cuenta registrada en la base de datos.</p>
                </div>
                
                <div class="header-actions">
                    <!-- Interruptor de Tema -->
                    <button id="theme-toggle" class="theme-toggle-btn" type="button" title="Cambiar Tema">
                        <i id="theme-icon" class="fa-solid fa-sun"></i>
                    </button>
                    
                    <a href="crear_usuario.php" class="btn-back">
                        <i class="fa-solid fa-arrow-left"></i> Regresar
                    </a>
                </div>
            </div>

            <?php if ($usuario_datos): ?>
                <div class="card-detail">
                    <div class="card-title">
                        <i class="fa-solid fa-user"></i>
                        Información del Usuario
                    </div>
                    
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="profile-info">
                            <h2><?php echo htmlspecialchars($usuario_datos['nombre']); ?></h2>
                            <p>@<?php echo htmlspecialchars($usuario_datos['usuario']); ?></p>
                        </div>
                    </div>

                    <div class="details-grid">
                        <div class="detail-item">
                            <div class="detail-label"><i class="fa-solid fa-hashtag"></i> ID Usuario</div>
                            <div class="detail-value">#<?php echo $usuario_datos['id']; ?></div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="fa-solid fa-id-card"></i> Nombre Completo</div>
                            <div class="detail-value"><?php echo htmlspecialchars($usuario_datos['nombre']); ?></div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="fa-solid fa-at"></i> Nombre de Usuario</div>
                            <div class="detail-value">@<?php echo htmlspecialchars($usuario_datos['usuario']); ?></div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="fa-solid fa-user-shield"></i> Rol de Acceso</div>
                            <div class="detail-value">
                                <span class="badge badge-<?php echo strtolower($usuario_datos['rol']); ?>">
                                    <?php echo htmlspecialchars($usuario_datos['rol']); ?>
                                </span>
                            </div>
                        </div>

                        <div class="detail-item" style="grid-column: 1 / -1;">
                            <div class="detail-label"><i class="fa-solid fa-calendar-check"></i> Fecha de Creación</div>
                            <div class="detail-value">
                                <?php 
                                    if (isset($usuario_datos['creado_en'])) {
                                        echo date('d/m/Y - h:i A', strtotime($usuario_datos['creado_en']));
                                    } else {
                                        echo "No registrada";
                                    }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="card-actions">
                        <a href="crear_usuario.php" class="btn-regresar">
                            <i class="fa-solid fa-arrow-left"></i> Regresar
                        </a>
                        <a href="editar_usuario.php?id=<?php echo $usuario_datos['id']; ?>" class="btn-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Editar Usuario
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="card-detail error-card">
                    <i class="fa-solid fa-user-slash"></i>
                    <h2>Usuario no encontrado</h2>
                    <p style="color: #94a3b8; margin-top: 0.5rem; margin-bottom: 1.5rem;">
                        El usuario solicitado no existe o fue eliminado del sistema.
                    </p>
                    <a href="crear_usuario.php" class="btn-regresar">
                        <i class="fa-solid fa-arrow-left"></i> Regresar a Gestión
                    </a>
                </div>
            <?php endif; ?>

        </main>
    </div>

    <!-- Script de Cambio de Tema -->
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

        window.addEventListener('storage', (e) => {
            if (e.key === 'saga_theme') {
                if (e.newValue === 'light') {
                    document.body.classList.add('light-mode');
                    themeIcon.classList.replace('fa-sun', 'fa-moon');
                } else {
                    document.body.classList.remove('light-mode');
                    themeIcon.classList.replace('fa-moon', 'fa-sun');
                }
            }
        });
    </script>
</body>
</html>