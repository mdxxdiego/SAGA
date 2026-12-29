<?php
// editar_usuario.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir la conexión a la base de datos
require_once 'conexion.php';

// Asegurar compatibilidad con la variable de conexión ($pdo)
if (!isset($pdo) && isset($conexion)) {
    $pdo = $conexion;
}

$mensaje = "";
$tipo_mensaje = "";

// Obtener ID del usuario desde GET o POST
$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

// PROCESAR ACTUALIZACIÓN
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar_usuario'])) {
    $nombre  = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $clave   = $_POST['clave'];
    $rol     = $_POST['rol'];

    if (!empty($nombre) && !empty($usuario) && !empty($rol) && $id > 0) {
        try {
            if (!empty($clave)) {
                // Si se ingresó una nueva contraseña, la encriptamos y la actualizamos
                $clave_encriptada = password_hash($clave, PASSWORD_BCRYPT);
                $sql = "UPDATE usuarios SET nombre = :nombre, usuario = :usuario, clave = :clave, rol = :rol WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nombre'  => $nombre,
                    ':usuario' => $usuario,
                    ':clave'   => $clave_encriptada,
                    ':rol'     => $rol,
                    ':id'      => $id
                ]);
            } else {
                // Si no se ingresó contraseña, mantenemos la actual
                $sql = "UPDATE usuarios SET nombre = :nombre, usuario = :usuario, rol = :rol WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nombre'  => $nombre,
                    ':usuario' => $usuario,
                    ':rol'     => $rol,
                    ':id'      => $id
                ]);
            }

            $mensaje = "Usuario actualizado correctamente.";
            $tipo_mensaje = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $mensaje = "El nombre de usuario ya pertenece a otra cuenta.";
            } else {
                $mensaje = "Error al actualizar: " . $e->getMessage();
            }
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje = "Por favor, completa todos los campos requeridos.";
        $tipo_mensaje = "error";
    }
}

// CONSULTAR DATOS DEL USUARIO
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
    <title>Editar Usuario - SAGA Panel</title>
    <!-- Fuentes e Iconos -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Script para evitar destellos de color al cargar la página -->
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

        /* SOBREESCRITURA Y ALINEACIÓN DEL MENÚ INCLUIDO */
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

        /* CONTENIDO PRINCIPAL: Ajustado al margen del menú fijo */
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

        /* TARJETA DE FORMULARIO */
        .card-form {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 650px;
            margin: 0 auto;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-title i {
            color: #6366f1;
        }

        /* FORMULARIO */
        .form-group {
            margin-bottom: 1.25rem;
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

        .field-hint {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 6px;
        }

        .field-hint i {
            margin-right: 4px;
            color: #6366f1;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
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
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-regresar:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(-2px);
        }

        .btn-submit {
            padding: 10px 24px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.5);
        }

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
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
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

        .error-card {
            text-align: center;
            padding: 3rem 1.5rem;
        }

        .error-card i {
            font-size: 3rem;
            color: #f87171;
            margin-bottom: 1rem;
        }

        .error-card h2 {
            margin-bottom: 0.5rem;
        }

        .error-card p {
            color: #94a3b8;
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

        body.light-mode .card-form {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        body.light-mode .card-title {
            color: #0f172a;
            border-bottom-color: #e2e8f0;
        }

        body.light-mode .welcome-text h1 {
            color: #0f172a;
        }

        body.light-mode .welcome-text p {
            color: #64748b;
        }

        body.light-mode .form-control {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        body.light-mode .form-control::placeholder {
            color: #94a3b8;
        }

        body.light-mode .form-control:focus {
            background: #ffffff;
        }

        body.light-mode select.form-control option {
            background: #ffffff;
            color: #0f172a;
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

        body.light-mode .field-hint {
            color: #64748b;
        }

        body.light-mode .form-actions {
            border-top-color: #e2e8f0;
        }

        /* RESPONSIVO */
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

        @media (max-width: 768px) {
            .top-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .card-form {
                padding: 1.5rem;
            }
            .form-actions {
                flex-direction: column;
            }
            .form-actions .btn-regresar,
            .form-actions .btn-submit {
                justify-content: center;
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <!-- Menú Lateral Incluido -->
        <?php include 'menu.php'; ?>

        <!-- Contenido Principal -->
        <main class="main-content">
            
            <div class="top-header">
                <div class="welcome-text">
                    <h1>Editar Usuario ✏️</h1>
                    <p>Modifica la información de la cuenta seleccionada.</p>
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

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                    <i class="fa-solid <?php echo $tipo_mensaje === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <?php if ($usuario_datos): ?>
                <div class="card-form">
                    <div class="card-title">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Actualizar Datos (ID: #<?php echo $usuario_datos['id']; ?>)
                    </div>

                    <form action="editar_usuario.php?id=<?php echo $usuario_datos['id']; ?>" method="POST">
                        <input type="hidden" name="actualizar_usuario" value="1">
                        <input type="hidden" name="id" value="<?php echo $usuario_datos['id']; ?>">
                        
                        <div class="form-group">
                            <label for="nombre"><i class="fa-solid fa-id-card"></i> Nombre Completo</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario_datos['nombre']); ?>" required autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="usuario"><i class="fa-solid fa-user"></i> Nombre de Usuario</label>
                            <input type="text" id="usuario" name="usuario" class="form-control" 
                                   value="<?php echo htmlspecialchars($usuario_datos['usuario']); ?>" required autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="clave"><i class="fa-solid fa-key"></i> Nueva Contraseña</label>
                            <input type="password" id="clave" name="clave" class="form-control" placeholder="••••••••">
                            <p class="field-hint"><i class="fa-solid fa-circle-info"></i> Deja este campo vacío si no deseas cambiar la contraseña actual.</p>
                        </div>

                        <div class="form-group">
                            <label for="rol"><i class="fa-solid fa-user-gear"></i> Rol de Acceso</label>
                            <select id="rol" name="rol" class="form-control" required>
                                <option value="administrador" <?php echo (strtolower($usuario_datos['rol']) === 'administrador') ? 'selected' : ''; ?>>Administrador</option>
                                <option value="administrativo" <?php echo (strtolower($usuario_datos['rol']) === 'administrativo') ? 'selected' : ''; ?>>Administrativo</option>
                                <option value="representante" <?php echo (strtolower($usuario_datos['rol']) === 'representante') ? 'selected' : ''; ?>>Representante</option>
                                <option value="alumno" <?php echo (strtolower($usuario_datos['rol']) === 'alumno') ? 'selected' : ''; ?>>Alumno</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <a href="crear_usuario.php" class="btn-regresar">
                                <i class="fa-solid fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="card-form error-card">
                    <i class="fa-solid fa-user-slash"></i>
                    <h2>Usuario no encontrado</h2>
                    <p style="color: #94a3b8; margin-top: 0.5rem; margin-bottom: 1.5rem;">
                        El usuario solicitado no existe o fue eliminado de la base de datos.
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

        // Cargar preferencia guardada
        if (localStorage.getItem('saga_theme') === 'light') {
            document.body.classList.add('light-mode');
            themeIcon.classList.replace('fa-sun', 'fa-moon');
        }

        // Alternar tema al hacer clic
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

        // Sincronizar en tiempo real si se cambia desde otra pestaña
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