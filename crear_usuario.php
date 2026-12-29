<?php
// Configuración de la conexión a la base de datos
$host     = "localhost";
$db_user  = "root";
$db_pass  = "";
$db_name  = "saga";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}

$mensaje = "";
$tipo_mensaje = "";

// ACCIÓN 1: ELIMINAR USUARIO
if (isset($_GET['action']) && $_GET['action'] === 'eliminar' && isset($_GET['id'])) {
    $id_eliminar = intval($_GET['id']);
    try {
        $stmt_del = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $stmt_del->execute([':id' => $id_eliminar]);
        $mensaje = "Usuario eliminado correctamente.";
        $tipo_mensaje = "success";
    } catch (PDOException $e) {
        $mensaje = "Error al eliminar el usuario: " . $e->getMessage();
        $tipo_mensaje = "error";
    }
}

// ACCIÓN 2: CREAR USUARIO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['crear_usuario'])) {
    $nombre  = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $clave   = $_POST['clave'];
    $rol     = $_POST['rol'];

    if (!empty($nombre) && !empty($usuario) && !empty($clave) && !empty($rol)) {
        try {
            $clave_encriptada = password_hash($clave, PASSWORD_BCRYPT);

            $sql = "INSERT INTO usuarios (nombre, usuario, clave, rol) VALUES (:nombre, :usuario, :clave, :rol)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre'  => $nombre,
                ':usuario' => $usuario,
                ':clave'   => $clave_encriptada,
                ':rol'     => $rol
            ]);

            $mensaje = "Usuario registrado correctamente.";
            $tipo_mensaje = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $mensaje = "El nombre de usuario ya existe. Elige otro.";
            } else {
                $mensaje = "Error al guardar: " . $e->getMessage();
            }
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje = "Por favor, completa todos los campos requeridos.";
        $tipo_mensaje = "error";
    }
}

// OBTENER LISTA DE USUARIOS
try {
    $stmt_list = $pdo->query("SELECT id, nombre, usuario, rol, creado_en FROM usuarios ORDER BY id DESC");
    $usuarios = $stmt_list->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $usuarios = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - SAGA Panel</title>
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Mantenimiento del tema guardado -->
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

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.92), rgba(15, 23, 42, 0.88)), 
                        url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
        }

        .dashboard-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
        }

        /* BARRA LATERAL (SIDEBAR) FIJA DE 280PX */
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

        /* CONTENIDO PRINCIPAL: ALINEADO A LA DERECHA DEL SIDEBAR */
        .main-content {
            margin-left: 280px !important;
            width: calc(100% - 280px) !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 35px 40px !important;
            box-sizing: border-box;
        }

        .content-body {
            flex: 1 0 auto;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 20px;
            flex-wrap: wrap;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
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

        /* BOTÓN DE TEMA CLARO/OSCURO */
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

        /* GRID PRINCIPAL DE FORMULARIO Y TABLA */
        .content-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 30px;
            align-items: start;
            width: 100%;
        }

        @media (max-width: 1300px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* TARJETAS */
        .card-form, .card-table {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            width: 100%;
        }

        .card-table {
            overflow: hidden;
            width: 100%;
        }

        .card-table .table-wrapper {
            overflow-x: auto;
            width: 100%;
            margin: 0 -4px;
            padding: 0 4px;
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

        /* INPUTS Y FORMULARIO */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group label i {
            margin-right: 6px;
            color: #6366f1;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        .form-control:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        select.form-control {
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }

        select.form-control option {
            background: #1e1b3a;
            color: #ffffff;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.5);
        }

        /* TABLA */
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            color: #ffffff;
            font-size: 14px;
            table-layout: auto;
        }

        .table-custom th, 
        .table-custom td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            white-space: nowrap;
        }

        .table-custom th {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.02);
        }

        .table-custom tr:hover td {
            background: rgba(255, 255, 255, 0.03);
        }

        .table-custom td:last-child {
            text-align: center;
            min-width: 120px;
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

        /* ACCIONES DE TABLA */
        .action-btns {
            display: flex;
            gap: 6px;
            justify-content: center;
        }

        .btn-action {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-view {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
        .btn-view:hover { background: #3b82f6; color: #fff; transform: scale(1.05); }

        .btn-edit {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }
        .btn-edit:hover { background: #f59e0b; color: #fff; transform: scale(1.05); }

        .btn-delete {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        .btn-delete:hover { background: #ef4444; color: #fff; transform: scale(1.05); }

        /* ALERTAS */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .empty-table {
            text-align: center;
            padding: 30px !important;
            color: #94a3b8;
        }

        .empty-table i {
            font-size: 32px;
            margin-bottom: 10px;
            display: block;
            opacity: 0.5;
        }

        /* MODO CLARO */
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

        body.light-mode .card-form,
        body.light-mode .card-table {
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
        body.light-mode .form-group label {
            color: #64748b;
        }

        body.light-mode .form-control {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        body.light-mode .theme-toggle-btn {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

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
                margin-left: 0 !important;
                width: 100% !important;
                padding: 20px !important;
            }
            .dashboard-container {
                flex-direction: column;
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
            
            <div class="content-body">
                <div class="top-header">
                    <div class="welcome-text">
                        <h1>Gestión de Usuarios 👤</h1>
                        <p>Administra las cuentas de usuario, sus roles y permisos del sistema.</p>
                    </div>

                    <div class="header-actions">
                        <button id="theme-toggle" class="theme-toggle-btn" title="Cambiar tema">
                            <i class="fa-solid fa-sun" id="theme-icon"></i>
                        </button>
                    </div>
                </div>

                <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                        <i class="fa-solid <?php echo $tipo_mensaje === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <div class="content-grid">
                    
                    <!-- Formulario de Registro -->
                    <div class="card-form">
                        <div class="card-title">
                            <i class="fa-solid fa-user-plus"></i>
                            Nuevo Usuario
                        </div>

                        <form action="crear_usuario.php" method="POST">
                            <input type="hidden" name="crear_usuario" value="1">
                            
                            <div class="form-group">
                                <label for="nombre"><i class="fa-solid fa-id-card"></i> Nombre Completo</label>
                                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej. Carlos Mendoza" required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="usuario"><i class="fa-solid fa-user"></i> Usuario</label>
                                <input type="text" id="usuario" name="usuario" class="form-control" placeholder="Ej. cmendoza" required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="clave"><i class="fa-solid fa-key"></i> Contraseña</label>
                                <input type="password" id="clave" name="clave" class="form-control" placeholder="••••••••" required>
                            </div>

                            <div class="form-group">
                                <label for="rol"><i class="fa-solid fa-user-gear"></i> Rol de Acceso</label>
                                <select id="rol" name="rol" class="form-control" required>
                                    <option value="" disabled selected>Selecciona un rol</option>
                                    <option value="administrador">Administrador</option>
                                    </select>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-plus"></i> Guardar Usuario
                            </button>
                        </form>
                    </div>

                    <!-- Tabla de Usuarios -->
                    <div class="card-table">
                        <div class="card-title">
                            <i class="fa-solid fa-users"></i>
                            Usuarios Registrados (<?php echo count($usuarios); ?>)
                        </div>

                        <div class="table-wrapper">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Usuario</th>
                                        <th>Rol</th>
                                        <th>Fecha</th>
                                        <th style="text-align: center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($usuarios) > 0): ?>
                                        <?php foreach ($usuarios as $usr): ?>
                                            <tr>
                                                <td><?php echo $usr['id']; ?></td>
                                                <td><strong><?php echo htmlspecialchars($usr['nombre']); ?></strong></td>
                                                <td>@<?php echo htmlspecialchars($usr['usuario']); ?></td>
                                                <td>
                                                    <span class="badge badge-<?php echo strtolower($usr['rol']); ?>">
                                                        <?php echo htmlspecialchars($usr['rol']); ?>
                                                    </span>
                                                </td>
                                                <td style="color: #94a3b8; font-size: 13px;">
                                                    <?php echo date("d/m/Y", strtotime($usr['creado_en'])); ?>
                                                </td>
                                                <td>
                                                    <div class="action-btns">
                                                        <a href="ver_usuario.php?id=<?php echo $usr['id']; ?>" class="btn-action btn-view" title="Ver detalles">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>
                                                        <a href="editar_usuario.php?id=<?php echo $usr['id']; ?>" class="btn-action btn-edit" title="Editar">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </a>
                                                        <a href="crear_usuario.php?action=eliminar&id=<?php echo $usr['id']; ?>" 
                                                           class="btn-action btn-delete" 
                                                           title="Eliminar"
                                                           onclick="return confirm('¿Estás seguro de eliminar a <?php echo htmlspecialchars($usr['usuario']); ?>?');">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="empty-table">
                                                <i class="fa-solid fa-user-slash"></i>
                                                No hay usuarios registrados aún.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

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