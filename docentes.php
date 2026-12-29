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

$mensaje = '';
$tipo_mensaje = '';

function nullable($val) {
    $val = trim($val ?? '');
    return $val === '' ? null : $val;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        
        if ($_POST['accion'] === 'crear') {
            $tipo_identificacion   = $_POST['tipo_identificacion'] ?? 'CEDULA';
            $numero_identificacion = trim($_POST['numero_identificacion'] ?? '');
            $nombres               = trim($_POST['nombres'] ?? '');
            $apellidos             = trim($_POST['apellidos'] ?? '');
            $fecha_nacimiento      = nullable($_POST['fecha_nacimiento'] ?? '');
            $genero                = nullable($_POST['genero'] ?? '');
            $correo_institucional  = nullable($_POST['correo_institucional'] ?? '');
            $correo_personal       = nullable($_POST['correo_personal'] ?? '');
            $telefono              = nullable($_POST['telefono'] ?? '');
            $celular               = nullable($_POST['celular'] ?? '');
            $direccion             = nullable($_POST['direccion'] ?? '');
            $titulo_academico      = nullable($_POST['titulo_academico'] ?? '');
            $registro_senescyt     = nullable($_POST['registro_senescyt'] ?? '');
            $especialidad          = nullable($_POST['especialidad'] ?? '');
            $tipo_contrato         = $_POST['tipo_contrato'] ?? 'TIEMPO_COMPLETO';
            $fecha_ingreso         = nullable($_POST['fecha_ingreso'] ?? '');
            $estado                = $_POST['estado'] ?? 'ACTIVO';

            if (!empty($numero_identificacion) && !empty($nombres) && !empty($apellidos)) {
                try {
                    $sql = "INSERT INTO docentes (
                                tipo_identificacion, numero_identificacion, nombres, apellidos, 
                                fecha_nacimiento, genero, correo_institucional, correo_personal, 
                                telefono, celular, direccion, titulo_academico, 
                                registro_senescyt, especialidad, tipo_contrato, fecha_ingreso, estado
                            ) VALUES (
                                :tipo_identificacion, :numero_identificacion, :nombres, :apellidos, 
                                :fecha_nacimiento, :genero, :correo_institucional, :correo_personal, 
                                :telefono, :celular, :direccion, :titulo_academico, 
                                :registro_senescyt, :especialidad, :tipo_contrato, :fecha_ingreso, :estado
                            )";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':tipo_identificacion'   => $tipo_identificacion,
                        ':numero_identificacion' => $numero_identificacion,
                        ':nombres'               => $nombres,
                        ':apellidos'             => $apellidos,
                        ':fecha_nacimiento'      => $fecha_nacimiento,
                        ':genero'                => $genero,
                        ':correo_institucional'  => $correo_institucional,
                        ':correo_personal'       => $correo_personal,
                        ':telefono'              => $telefono,
                        ':celular'               => $celular,
                        ':direccion'             => $direccion,
                        ':titulo_academico'      => $titulo_academico,
                        ':registro_senescyt'     => $registro_senescyt,
                        ':especialidad'          => $especialidad,
                        ':tipo_contrato'         => $tipo_contrato,
                        ':fecha_ingreso'         => $fecha_ingreso,
                        ':estado'                => $estado
                    ]);

                    $mensaje = 'Docente registrado correctamente.';
                    $tipo_mensaje = 'exito';
                } catch (PDOException $e) {
                    $mensaje = 'Error al registrar el docente: ' . $e->getMessage();
                    $tipo_mensaje = 'error';
                }
            } else {
                $mensaje = 'Por favor completa los campos obligatorios (Identificación, Nombres, Apellidos).';
                $tipo_mensaje = 'error';
            }

        } elseif ($_POST['accion'] === 'editar') {
            $id                    = intval($_POST['id'] ?? 0);
            $tipo_identificacion   = $_POST['tipo_identificacion'] ?? 'CEDULA';
            $numero_identificacion = trim($_POST['numero_identificacion'] ?? '');
            $nombres               = trim($_POST['nombres'] ?? '');
            $apellidos             = trim($_POST['apellidos'] ?? '');
            $fecha_nacimiento      = nullable($_POST['fecha_nacimiento'] ?? '');
            $genero                = nullable($_POST['genero'] ?? '');
            $correo_institucional  = nullable($_POST['correo_institucional'] ?? '');
            $correo_personal       = nullable($_POST['correo_personal'] ?? '');
            $telefono              = nullable($_POST['telefono'] ?? '');
            $celular               = nullable($_POST['celular'] ?? '');
            $direccion             = nullable($_POST['direccion'] ?? '');
            $titulo_academico      = nullable($_POST['titulo_academico'] ?? '');
            $registro_senescyt     = nullable($_POST['registro_senescyt'] ?? '');
            $especialidad          = nullable($_POST['especialidad'] ?? '');
            $tipo_contrato         = $_POST['tipo_contrato'] ?? 'TIEMPO_COMPLETO';
            $fecha_ingreso         = nullable($_POST['fecha_ingreso'] ?? '');
            $estado                = $_POST['estado'] ?? 'ACTIVO';

            if ($id > 0 && !empty($numero_identificacion) && !empty($nombres) && !empty($apellidos)) {
                try {
                    $sql = "UPDATE docentes SET 
                                tipo_identificacion   = :tipo_identificacion,
                                numero_identificacion = :numero_identificacion,
                                nombres               = :nombres,
                                apellidos             = :apellidos,
                                fecha_nacimiento      = :fecha_nacimiento,
                                genero                = :genero,
                                correo_institucional  = :correo_institucional,
                                correo_personal       = :correo_personal,
                                telefono              = :telefono,
                                celular               = :celular,
                                direccion             = :direccion,
                                titulo_academico      = :titulo_academico,
                                registro_senescyt     = :registro_senescyt,
                                especialidad          = :especialidad,
                                tipo_contrato         = :tipo_contrato,
                                fecha_ingreso         = :fecha_ingreso,
                                estado                = :estado
                            WHERE id = :id";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':tipo_identificacion'   => $tipo_identificacion,
                        ':numero_identificacion' => $numero_identificacion,
                        ':nombres'               => $nombres,
                        ':apellidos'             => $apellidos,
                        ':fecha_nacimiento'      => $fecha_nacimiento,
                        ':genero'                => $genero,
                        ':correo_institucional'  => $correo_institucional,
                        ':correo_personal'       => $correo_personal,
                        ':telefono'              => $telefono,
                        ':celular'               => $celular,
                        ':direccion'             => $direccion,
                        ':titulo_academico'      => $titulo_academico,
                        ':registro_senescyt'     => $registro_senescyt,
                        ':especialidad'          => $especialidad,
                        ':tipo_contrato'         => $tipo_contrato,
                        ':fecha_ingreso'         => $fecha_ingreso,
                        ':estado'                => $estado,
                        ':id'                    => $id
                    ]);

                    $mensaje = 'Docente actualizado correctamente.';
                    $tipo_mensaje = 'exito';
                } catch (PDOException $e) {
                    $mensaje = 'Error al actualizar el docente: ' . $e->getMessage();
                    $tipo_mensaje = 'error';
                }
            } else {
                $mensaje = 'Por favor completa los campos obligatorios.';
                $tipo_mensaje = 'error';
            }

        } elseif ($_POST['accion'] === 'cambiar_estado') {
            $id = intval($_POST['id'] ?? 0);
            $estado_actual = $_POST['estado'] ?? 'ACTIVO';
            $nuevo_estado = ($estado_actual === 'ACTIVO') ? 'INACTIVO' : 'ACTIVO';
            
            try {
                $stmt = $pdo->prepare("UPDATE docentes SET estado = :estado WHERE id = :id");
                $stmt->execute([':estado' => $nuevo_estado, ':id' => $id]);
                $mensaje = 'Estado del docente actualizado a ' . $nuevo_estado . '.';
                $tipo_mensaje = 'exito';
            } catch (PDOException $e) {
                $mensaje = 'Error al cambiar el estado.';
                $tipo_mensaje = 'error';
            }

        } elseif ($_POST['accion'] === 'eliminar') {
            $id = intval($_POST['id'] ?? 0);
            try {
                $stmt = $pdo->prepare("DELETE FROM docentes WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $mensaje = 'Docente eliminado correctamente.';
                $tipo_mensaje = 'exito';
            } catch (PDOException $e) {
                $mensaje = 'Error al eliminar el docente.';
                $tipo_mensaje = 'error';
            }
        }
    }
}

$docentes = [];
try {
    $stmt = $pdo->query("SELECT * FROM docentes ORDER BY id DESC");
    $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes - SAGA Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
            display: flex;
        }

        .dashboard-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
        }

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

        .main-content {
            flex: 1;
            padding: 35px 40px 35px 320px !important;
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

        .welcome-text h1 {
            font-size: 26px;
            font-weight: 600;
        }

        .welcome-text p {
            font-size: 14px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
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

        .card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            width: 100%;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-header h3 {
            font-size: 18px;
            color: #818cf8;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .form-group {
            margin-bottom: 4px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            color: #ffffff;
            font-size: 13px;
            outline: none;
        }

        .form-control option {
            background-color: #1e1b3a;
            color: #ffffff;
        }

        .form-control:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        }

        select.form-control {
            appearance: none;
            cursor: pointer;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.8rem center;
            background-size: 1em;
        }

        .btn-primary {
            padding: 10px 18px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.5);
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 14px 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        td {
            padding: 14px 16px;
            font-size: 13px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
        }

        .docente-info {
            display: flex;
            flex-direction: column;
        }

        .docente-subtext {
            font-size: 11px;
            color: #94a3b8;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-activo {
            background: rgba(52, 211, 153, 0.15);
            color: #34d399;
            border: 1px solid rgba(52, 211, 153, 0.3);
        }

        .badge-inactivo {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-contrato {
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 2px 8px;
            font-size: 10px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .btn-action {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-action:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        .btn-action.edit:hover {
            background: rgba(99, 102, 241, 0.2);
            color: #818cf8;
            border-color: rgba(99, 102, 241, 0.4);
        }

        .btn-action.delete:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.4);
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            padding: 20px;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 24px;
            width: 100%;
            max-width: 900px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            transform: translateY(-20px);
            transition: all 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            font-size: 18px;
            color: #818cf8;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 22px;
            cursor: pointer;
            line-height: 1;
        }

        .modal-close:hover {
            color: #ffffff;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 16px;
        }

        .btn-secondary {
            padding: 10px 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            color: #ffffff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-exito {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .section-title {
            grid-column: 1 / -1;
            font-size: 12px;
            font-weight: 700;
            color: #818cf8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 10px;
            margin-bottom: 2px;
            padding-bottom: 4px;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        }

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

        body.light-mode .theme-toggle-btn {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #475569;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        body.light-mode .card,
        body.light-mode .modal-content {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        body.light-mode .welcome-text h1 {
            color: #0f172a;
        }

        body.light-mode .welcome-text p,
        body.light-mode .form-group label,
        body.light-mode th,
        body.light-mode .docente-subtext {
            color: #64748b;
        }

        body.light-mode .card-header h3,
        body.light-mode .modal-header h3,
        body.light-mode .section-title {
            color: #4f46e5;
        }

        body.light-mode .card-header,
        body.light-mode .modal-header,
        body.light-mode .modal-footer {
            border-bottom-color: #e2e8f0;
            border-top-color: #e2e8f0;
        }

        body.light-mode .section-title {
            border-bottom-color: #cbd5e1;
        }

        body.light-mode .form-control {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        body.light-mode .form-control option {
            background-color: #ffffff;
            color: #0f172a;
        }

        body.light-mode td {
            border-bottom-color: #e2e8f0;
            color: #0f172a;
        }

        body.light-mode .btn-action {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #475569;
        }

        body.light-mode .btn-action:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        body.light-mode .modal-close {
            color: #64748b;
        }

        body.light-mode .modal-close:hover {
            color: #0f172a;
        }

        body.light-mode .btn-secondary {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #475569;
        }

        body.light-mode .btn-secondary:hover {
            background: #e2e8f0;
            color: #0f172a;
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
                padding: 20px !important;
            }
            .dashboard-container {
                flex-direction: column;
            }
        }

        @media (max-width: 600px) {
            .top-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <?php include 'menu.php'; ?>

        <main class="main-content">
            <div class="top-header">
                <div class="welcome-text">
                    <h1>Gestión de Docentes 👨‍🏫</h1>
                    <p>Administra la información completa del personal docente institucional.</p>
                </div>
                <div class="header-actions">
                    <button id="theme-toggle" class="theme-toggle-btn" type="button" title="Cambiar tema">
                        <i class="fa-solid fa-sun" id="theme-icon"></i>
                    </button>
                </div>
            </div>

            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-<?= $tipo_mensaje ?>">
                    <i class="fa-solid <?= $tipo_mensaje === 'exito' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                    <?= htmlspecialchars($mensaje) ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-chalkboard-user"></i> Lista de Docentes</h3>
                    <button type="button" class="btn-primary" onclick="abrirModalCrear()">
                        <i class="fa-solid fa-plus"></i> Nuevo Docente
                    </button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Identificación</th>
                                <th>Docente</th>
                                <th>Contacto</th>
                                <th>Título & Especialidad</th>
                                <th>Contrato</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($docentes)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 25px;">
                                        No hay docentes registrados. Haz clic en "Nuevo Docente" para agregar uno.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($docentes as $d): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($d['numero_identificacion']) ?></strong>
                                            <div class="docente-subtext"><?= htmlspecialchars($d['tipo_identificacion']) ?></div>
                                        </td>
                                        <td>
                                            <div class="docente-info">
                                                <span><strong><?= htmlspecialchars($d['nombres'] . ' ' . $d['apellidos']) ?></strong></span>
                                                <span class="docente-subtext">
                                                    <?= $d['genero'] ? htmlspecialchars($d['genero']) : 'N/E' ?> 
                                                    <?= $d['fecha_nacimiento'] ? ' | ' . date('d/m/Y', strtotime($d['fecha_nacimiento'])) : '' ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="docente-info">
                                                <span><i class="fa-regular fa-envelope"></i> <?= htmlspecialchars($d['correo_institucional'] ?: ($d['correo_personal'] ?: 'Sin correo')) ?></span>
                                                <span class="docente-subtext"><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($d['celular'] ?: ($d['telefono'] ?: 'Sin teléfono')) ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="docente-info">
                                                <span><strong><?= htmlspecialchars($d['titulo_academico'] ?: 'S/N') ?></strong></span>
                                                <span class="docente-subtext"><?= htmlspecialchars($d['especialidad'] ?: 'Sin especialidad') ?></span>
                                                <?php if(!empty($d['registro_senescyt'])): ?>
                                                    <span class="docente-subtext">SENESCYT: <?= htmlspecialchars($d['registro_senescyt']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-contrato">
                                                <?= str_replace('_', ' ', $d['tipo_contrato']) ?>
                                            </span>
                                            <?php if (!empty($d['fecha_ingreso'])): ?>
                                                <div class="docente-subtext">Ingreso: <?= date('d/m/Y', strtotime($d['fecha_ingreso'])) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= strtolower($d['estado']) ?>">
                                                <i class="fa-solid fa-circle" style="font-size: 6px;"></i>
                                                <?= $d['estado'] ?>
                                            </span>
                                        </td>
                                        <td class="actions">
                                            <button type="button" class="btn-action edit" title="Editar Docente" 
                                                    onclick='abrirModalEditar(<?= json_encode($d, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <form action="" method="POST" style="display:inline;">
                                                <input type="hidden" name="accion" value="cambiar_estado">
                                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                <input type="hidden" name="estado" value="<?= $d['estado'] ?>">
                                                <button type="submit" class="btn-action" title="Cambiar Estado">
                                                    <i class="fa-solid fa-rotate"></i>
                                                </button>
                                            </form>

                                            <form action="" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar a este docente?');">
                                                <input type="hidden" name="accion" value="eliminar">
                                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                                <button type="submit" class="btn-action delete" title="Eliminar">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="modalCrear" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fa-solid fa-user-plus"></i> Registrar Nuevo Docente</h3>
                <button type="button" class="modal-close" onclick="cerrarModalCrear()">&times;</button>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="accion" value="crear">
                
                <div class="form-grid">
                    <div class="section-title"><i class="fa-solid fa-id-card"></i> Datos de Identificación</div>
                    
                    <div class="form-group">
                        <label for="create_tipo_identificacion">Tipo Identificación *</label>
                        <select id="create_tipo_identificacion" name="tipo_identificacion" class="form-control" required>
                            <option value="CEDULA">CÉDULA</option>
                            <option value="PASAPORTE">PASAPORTE</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="create_numero_identificacion">Número Identificación *</label>
                        <input type="text" id="create_numero_identificacion" name="numero_identificacion" class="form-control" placeholder="Ej. 1726354890" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="create_nombres">Nombres *</label>
                        <input type="text" id="create_nombres" name="nombres" class="form-control" placeholder="Ej. Juan Carlos" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="create_apellidos">Apellidos *</label>
                        <input type="text" id="create_apellidos" name="apellidos" class="form-control" placeholder="Ej. Pérez Gómez" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="create_fecha_nacimiento">Fecha Nacimiento</label>
                        <input type="date" id="create_fecha_nacimiento" name="fecha_nacimiento" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="create_genero">Género</label>
                        <select id="create_genero" name="genero" class="form-control">
                            <option value="">-- Seleccionar --</option>
                            <option value="MASCULINO">MASCULINO</option>
                            <option value="FEMENINO">FEMENINO</option>
                            <option value="OTRO">OTRO</option>
                        </select>
                    </div>

                    <div class="section-title"><i class="fa-solid fa-address-book"></i> Datos de Contacto y Ubicación</div>

                    <div class="form-group">
                        <label for="create_correo_institucional">Correo Institucional</label>
                        <input type="email" id="create_correo_institucional" name="correo_institucional" class="form-control" placeholder="docente@institucion.edu.ec">
                    </div>

                    <div class="form-group">
                        <label for="create_correo_personal">Correo Personal</label>
                        <input type="email" id="create_correo_personal" name="correo_personal" class="form-control" placeholder="ejemplo@gmail.com">
                    </div>

                    <div class="form-group">
                        <label for="create_telefono">Teléfono Convencional</label>
                        <input type="text" id="create_telefono" name="telefono" class="form-control" placeholder="Ej. 022345678">
                    </div>

                    <div class="form-group">
                        <label for="create_celular">Teléfono Celular</label>
                        <input type="text" id="create_celular" name="celular" class="form-control" placeholder="Ej. 0991234567">
                    </div>

                    <div class="form-group full-width">
                        <label for="create_direccion">Dirección Domiciliaria</label>
                        <input type="text" id="create_direccion" name="direccion" class="form-control" placeholder="Ej. Av. Amazonas y República">
                    </div>

                    <div class="section-title"><i class="fa-solid fa-graduation-cap"></i> Información Académica y Laboral</div>

                    <div class="form-group">
                        <label for="create_titulo_academico">Título Académico</label>
                        <input type="text" id="create_titulo_academico" name="titulo_academico" class="form-control" placeholder="Ej. Lic. en Educación">
                    </div>

                    <div class="form-group">
                        <label for="create_registro_senescyt">Registro SENESCYT</label>
                        <input type="text" id="create_registro_senescyt" name="registro_senescyt" class="form-control" placeholder="Ej. 1005-2021-2233">
                    </div>

                    <div class="form-group">
                        <label for="create_especialidad">Especialidad</label>
                        <input type="text" id="create_especialidad" name="especialidad" class="form-control" placeholder="Ej. Matemáticas Aritmética">
                    </div>

                    <div class="form-group">
                        <label for="create_tipo_contrato">Tipo de Contrato</label>
                        <select id="create_tipo_contrato" name="tipo_contrato" class="form-control">
                            <option value="TIEMPO_COMPLETO">TIEMPO COMPLETO</option>
                            <option value="MEDIO_TIEMPO">MEDIO TIEMPO</option>
                            <option value="POR_HORAS">POR HORAS</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="create_fecha_ingreso">Fecha de Ingreso</label>
                        <input type="date" id="create_fecha_ingreso" name="fecha_ingreso" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="create_estado">Estado Inicial</label>
                        <select id="create_estado" name="estado" class="form-control">
                            <option value="ACTIVO">ACTIVO</option>
                            <option value="INACTIVO">INACTIVO</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="cerrarModalCrear()">Cancelar</button>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar Docente
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEditar" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fa-solid fa-pen-to-square"></i> Editar Docente</h3>
                <button type="button" class="modal-close" onclick="cerrarModalEditar()">&times;</button>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" id="edit_id" name="id" value="">

                <div class="form-grid">
                    <div class="section-title"><i class="fa-solid fa-id-card"></i> Datos de Identificación</div>
                    
                    <div class="form-group">
                        <label for="edit_tipo_identificacion">Tipo Identificación *</label>
                        <select id="edit_tipo_identificacion" name="tipo_identificacion" class="form-control" required>
                            <option value="CEDULA">CÉDULA</option>
                            <option value="PASAPORTE">PASAPORTE</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_numero_identificacion">Número Identificación *</label>
                        <input type="text" id="edit_numero_identificacion" name="numero_identificacion" class="form-control" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="edit_nombres">Nombres *</label>
                        <input type="text" id="edit_nombres" name="nombres" class="form-control" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="edit_apellidos">Apellidos *</label>
                        <input type="text" id="edit_apellidos" name="apellidos" class="form-control" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="edit_fecha_nacimiento">Fecha Nacimiento</label>
                        <input type="date" id="edit_fecha_nacimiento" name="fecha_nacimiento" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_genero">Género</label>
                        <select id="edit_genero" name="genero" class="form-control">
                            <option value="">-- Seleccionar --</option>
                            <option value="MASCULINO">MASCULINO</option>
                            <option value="FEMENINO">FEMENINO</option>
                            <option value="OTRO">OTRO</option>
                        </select>
                    </div>

                    <div class="section-title"><i class="fa-solid fa-address-book"></i> Datos de Contacto y Ubicación</div>

                    <div class="form-group">
                        <label for="edit_correo_institucional">Correo Institucional</label>
                        <input type="email" id="edit_correo_institucional" name="correo_institucional" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_correo_personal">Correo Personal</label>
                        <input type="email" id="edit_correo_personal" name="correo_personal" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_telefono">Teléfono Convencional</label>
                        <input type="text" id="edit_telefono" name="telefono" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_celular">Teléfono Celular</label>
                        <input type="text" id="edit_celular" name="celular" class="form-control">
                    </div>

                    <div class="form-group full-width">
                        <label for="edit_direccion">Dirección Domiciliaria</label>
                        <input type="text" id="edit_direccion" name="direccion" class="form-control">
                    </div>

                    <div class="section-title"><i class="fa-solid fa-graduation-cap"></i> Información Académica y Laboral</div>

                    <div class="form-group">
                        <label for="edit_titulo_academico">Título Académico</label>
                        <input type="text" id="edit_titulo_academico" name="titulo_academico" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_registro_senescyt">Registro SENESCYT</label>
                        <input type="text" id="edit_registro_senescyt" name="registro_senescyt" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_especialidad">Especialidad</label>
                        <input type="text" id="edit_especialidad" name="especialidad" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_tipo_contrato">Tipo de Contrato</label>
                        <select id="edit_tipo_contrato" name="tipo_contrato" class="form-control">
                            <option value="TIEMPO_COMPLETO">TIEMPO COMPLETO</option>
                            <option value="MEDIO_TIEMPO">MEDIO TIEMPO</option>
                            <option value="POR_HORAS">POR HORAS</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_fecha_ingreso">Fecha de Ingreso</label>
                        <input type="date" id="edit_fecha_ingreso" name="fecha_ingreso" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_estado">Estado</label>
                        <select id="edit_estado" name="estado" class="form-control">
                            <option value="ACTIVO">ACTIVO</option>
                            <option value="INACTIVO">INACTIVO</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="cerrarModalEditar()">Cancelar</button>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        if (localStorage.getItem('saga_theme') === 'light') {
            document.body.classList.add('light-mode');
            if (themeIcon) themeIcon.classList.replace('fa-sun', 'fa-moon');
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                document.body.classList.toggle('light-mode');
                const isLight = document.body.classList.contains('light-mode');

                if (isLight) {
                    if (themeIcon) themeIcon.classList.replace('fa-sun', 'fa-moon');
                    localStorage.setItem('saga_theme', 'light');
                } else {
                    if (themeIcon) themeIcon.classList.replace('fa-moon', 'fa-sun');
                    localStorage.setItem('saga_theme', 'dark');
                }
            });
        }

        window.addEventListener('storage', (e) => {
            if (e.key === 'saga_theme') {
                if (e.newValue === 'light') {
                    document.body.classList.add('light-mode');
                    if (themeIcon) themeIcon.classList.replace('fa-sun', 'fa-moon');
                } else {
                    document.body.classList.remove('light-mode');
                    if (themeIcon) themeIcon.classList.replace('fa-moon', 'fa-sun');
                }
            }
        });

        function abrirModalCrear() {
            document.getElementById('modalCrear').classList.add('active');
        }

        function cerrarModalCrear() {
            document.getElementById('modalCrear').classList.remove('active');
        }

        function abrirModalEditar(docente) {
            document.getElementById('edit_id').value = docente.id || '';
            document.getElementById('edit_tipo_identificacion').value = docente.tipo_identificacion || 'CEDULA';
            document.getElementById('edit_numero_identificacion').value = docente.numero_identificacion || '';
            document.getElementById('edit_nombres').value = docente.nombres || '';
            document.getElementById('edit_apellidos').value = docente.apellidos || '';
            document.getElementById('edit_fecha_nacimiento').value = docente.fecha_nacimiento || '';
            document.getElementById('edit_genero').value = docente.genero || '';
            document.getElementById('edit_correo_institucional').value = docente.correo_institucional || '';
            document.getElementById('edit_correo_personal').value = docente.correo_personal || '';
            document.getElementById('edit_telefono').value = docente.telefono || '';
            document.getElementById('edit_celular').value = docente.celular || '';
            document.getElementById('edit_direccion').value = docente.direccion || '';
            document.getElementById('edit_titulo_academico').value = docente.titulo_academico || '';
            document.getElementById('edit_registro_senescyt').value = docente.registro_senescyt || '';
            document.getElementById('edit_especialidad').value = docente.especialidad || '';
            document.getElementById('edit_tipo_contrato').value = docente.tipo_contrato || 'TIEMPO_COMPLETO';
            document.getElementById('edit_fecha_ingreso').value = docente.fecha_ingreso || '';
            document.getElementById('edit_estado').value = docente.estado || 'ACTIVO';

            document.getElementById('modalEditar').classList.add('active');
        }

        function cerrarModalEditar() {
            document.getElementById('modalEditar').classList.remove('active');
        }

        document.getElementById('modalCrear').addEventListener('click', function(e) {
            if (e.target === this) cerrarModalCrear();
        });

        document.getElementById('modalEditar').addEventListener('click', function(e) {
            if (e.target === this) cerrarModalEditar();
        });
    </script>
</body>
</html>