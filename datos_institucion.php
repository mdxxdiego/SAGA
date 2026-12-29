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

$mensaje = "";
$tipo_mensaje = "";

try {
    $stmt = $pdo->query("SELECT * FROM institucion LIMIT 1");
    $institucion = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $institucion = null;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar_institucion'])) {
    $nombre    = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);
    $correo    = trim($_POST['correo']);
    
    $logo_nombre = $institucion['logo'] ?? '';

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp  = $_FILES['logo']['tmp_name'];
        $file_name = $_FILES['logo']['name'];
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $ext_permitidas = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

        if (in_array($ext, $ext_permitidas)) {
            $dir_img = 'img/';
            if (!file_exists($dir_img)) {
                mkdir($dir_img, 0777, true);
            }

            $nuevo_nombre = 'logo_inst_' . time() . '.' . $ext;
            $ruta_destino = $dir_img . $nuevo_nombre;

            if (move_uploaded_file($file_tmp, $ruta_destino)) {
                if (!empty($logo_nombre) && file_exists($dir_img . $logo_nombre)) {
                    @unlink($dir_img . $logo_nombre);
                }
                $logo_nombre = $nuevo_nombre;
            } else {
                $mensaje = "No se pudo guardar la imagen en la carpeta img/";
                $tipo_mensaje = "error";
            }
        } else {
            $mensaje = "Formato de imagen no válido. Usa JPG, PNG, WEBP o SVG.";
            $tipo_mensaje = "error";
        }
    }

    if (empty($mensaje)) {
        try {
            if ($institucion) {
                $sql = "UPDATE institucion SET nombre = :nombre, direccion = :direccion, correo = :correo, logo = :logo WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nombre'    => $nombre,
                    ':direccion' => $direccion,
                    ':correo'    => $correo,
                    ':logo'      => $logo_nombre,
                    ':id'        => $institucion['id']
                ]);
            } else {
                $sql = "INSERT INTO institucion (nombre, direccion, correo, logo) VALUES (:nombre, :direccion, :correo, :logo)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nombre'    => $nombre,
                    ':direccion' => $direccion,
                    ':correo'    => $correo,
                    ':logo'      => $logo_nombre
                ]);
            }

            $mensaje = "Información de la institución guardada correctamente.";
            $tipo_mensaje = "success";

            $stmt = $pdo->query("SELECT * FROM institucion LIMIT 1");
            $institucion = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $mensaje = "Error al guardar en la base de datos: " . $e->getMessage();
            $tipo_mensaje = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración de Institución - SAGA</title>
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

        .welcome-text h1 {
            font-size: 26px;
            font-weight: 600;
        }

        .welcome-text p {
            font-size: 14px;
            color: #94a3b8;
            margin-top: 4px;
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

        .card-form {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 680px;
            margin: 0 auto;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 24px;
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

        .logo-preview-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.02);
            border: 2px dashed rgba(255, 255, 255, 0.15);
            border-radius: 14px;
            margin-bottom: 24px;
            text-align: center;
        }

        /* AJUSTE PARA LOGO CON FONDO BLANCO EN MODO OSCURO */
        .logo-preview {
            max-height: 90px;
            max-width: 260px;
            object-fit: contain;
            margin-bottom: 10px;
            background-color: #ffffff;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .logo-placeholder {
            width: 64px;
            height: 64px;
            border-radius: 14px;
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 10px;
            border: 1px solid rgba(99, 102, 241, 0.25);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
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

        input[type="file"].form-control {
            padding: 8px 12px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 13px;
            margin-right: 12px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-submit {
            padding: 12px 24px;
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
            gap: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.5);
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 680px;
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

        body.light-mode {
            background: #f1f5f9;
            color: #0f172a;
        }

        body.light-mode .sidebar {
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

        body.light-mode .card-title,
        body.light-mode .welcome-text h1 {
            color: #0f172a;
            border-bottom-color: #e2e8f0;
        }

        body.light-mode .welcome-text p,
        body.light-mode .form-group label {
            color: #64748b;
        }

        body.light-mode .logo-preview-container {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        body.light-mode .form-control {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        body.light-mode .form-control:focus {
            background: #ffffff;
        }

        body.light-mode .form-actions {
            border-top-color: #e2e8f0;
        }

        body.light-mode .theme-toggle-btn {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        @media (max-width: 900px) {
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
                <h1>Configuración de Institución 🏛️</h1>
                <p>Administra los datos generales de la institución y el logotipo del sistema</p>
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

        <div class="card-form">
            <div class="card-title">
                <i class="fa-solid fa-sliders"></i>
                Datos Generales
            </div>

            <form action="datos_institucion.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="guardar_institucion" value="1">

                <div class="logo-preview-container">
                    <?php if (!empty($institucion['logo']) && file_exists('img/' . $institucion['logo'])): ?>
                        <img src="img/<?php echo htmlspecialchars($institucion['logo']); ?>" alt="Logo Institución" class="logo-preview">
                        <span style="font-size: 12px; color: #94a3b8; font-weight: 500;">Logo Registrado</span>
                    <?php else: ?>
                        <div class="logo-placeholder">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        <span style="font-size: 12px; color: #94a3b8; font-weight: 500;">Sin logo cargado</span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="nombre"><i class="fa-solid fa-font"></i> Nombre de la Institución</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" 
                           value="<?php echo htmlspecialchars($institucion['nombre'] ?? ''); ?>" required placeholder="Ej. Instituto Superior Yavirac">
                </div>

                <div class="form-group">
                    <label for="direccion"><i class="fa-solid fa-location-dot"></i> Dirección</label>
                    <input type="text" id="direccion" name="direccion" class="form-control" 
                           value="<?php echo htmlspecialchars($institucion['direccion'] ?? ''); ?>" placeholder="Ej. Av. Principal #123, Quito">
                </div>

                <div class="form-group">
                    <label for="correo"><i class="fa-solid fa-envelope"></i> Correo Electrónico</label>
                    <input type="email" id="correo" name="correo" class="form-control" 
                           value="<?php echo htmlspecialchars($institucion['correo'] ?? ''); ?>" placeholder="contacto@institucion.edu.ec">
                </div>

                <div class="form-group">
                    <label for="logo"><i class="fa-solid fa-image"></i> Cargar / Cambiar Logo</label>
                    <input type="file" id="logo" name="logo" class="form-control" accept="image/png, image/jpeg, image/webp, image/svg+xml">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </main>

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