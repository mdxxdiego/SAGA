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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'crear') {
            $nuevo_canton = trim($_POST['nombre_canton'] ?? '');
            $id_provincia = intval($_POST['id_provincia'] ?? 0);
            $estado_inicial = $_POST['estado'] ?? 'Activo';

            if (!empty($nuevo_canton) && $id_provincia > 0) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO cantones (nombre_canton, id_provincia, estado) VALUES (:nombre_canton, :id_provincia, :estado)");
                    $stmt->execute([
                        ':nombre_canton' => $nuevo_canton,
                        ':id_provincia' => $id_provincia,
                        ':estado' => $estado_inicial
                    ]);
                    $mensaje = 'Cantón creado correctamente.';
                    $tipo_mensaje = 'exito';
                } catch (PDOException $e) {
                    $mensaje = 'Error al guardar el cantón: ' . $e->getMessage();
                    $tipo_mensaje = 'error';
                }
            } else {
                $mensaje = 'Por favor ingresa el nombre del cantón y selecciona una provincia.';
                $tipo_mensaje = 'error';
            }
        } elseif ($_POST['accion'] === 'editar') {
            $id = intval($_POST['id'] ?? 0);
            $edit_canton = trim($_POST['nombre_canton'] ?? '');
            $edit_id_provincia = intval($_POST['id_provincia'] ?? 0);

            if (!empty($edit_canton) && $id > 0 && $edit_id_provincia > 0) {
                try {
                    $stmt = $pdo->prepare("UPDATE cantones SET nombre_canton = :nombre_canton, id_provincia = :id_provincia WHERE id = :id");
                    $stmt->execute([
                        ':nombre_canton' => $edit_canton,
                        ':id_provincia' => $edit_id_provincia,
                        ':id' => $id
                    ]);
                    $mensaje = 'Cantón actualizado correctamente.';
                    $tipo_mensaje = 'exito';
                } catch (PDOException $e) {
                    $mensaje = 'Error al actualizar el cantón.';
                    $tipo_mensaje = 'error';
                }
            } else {
                $mensaje = 'Todos los campos son obligatorios.';
                $tipo_mensaje = 'error';
            }
        } elseif ($_POST['accion'] === 'cambiar_estado') {
            $id = intval($_POST['id'] ?? 0);
            $nuevo_estado = $_POST['estado'] === 'Activo' ? 'Inactivo' : 'Activo';
            
            try {
                $stmt = $pdo->prepare("UPDATE cantones SET estado = :estado WHERE id = :id");
                $stmt->execute([':estado' => $nuevo_estado, ':id' => $id]);
                $mensaje = 'Estado actualizado correctamente.';
                $tipo_mensaje = 'exito';
            } catch (PDOException $e) {
                $mensaje = 'Error al cambiar el estado.';
                $tipo_mensaje = 'error';
            }
        } elseif ($_POST['accion'] === 'eliminar') {
            $id = intval($_POST['id'] ?? 0);
            try {
                $stmt = $pdo->prepare("DELETE FROM cantones WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $mensaje = 'Cantón eliminado correctamente.';
                $tipo_mensaje = 'exito';
            } catch (PDOException $e) {
                $mensaje = 'Error al eliminar el cantón.';
                $tipo_mensaje = 'error';
            }
        }
    }
}

$provincias = [];
$provincias_map = [];

try {
    $stmt = $pdo->query("SELECT * FROM provincias");
    $provincias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($provincias as $p) {
        $p_id = $p['id'] ?? $p['id_provincia'] ?? $p['cod_provincia'] ?? null;
        $p_nombre = $p['nombre_provincia'] ?? $p['provincia'] ?? $p['nombre'] ?? $p['descripcion'] ?? '';
        
        if ($p_id !== null) {
            $provincias_map[$p_id] = $p_nombre;
        }
    }
} catch (PDOException $e) {
    $provincias = [];
}

$limite = 10;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
if ($pagina < 1) {
    $pagina = 1;
}

$total_registros = 0;
try {
    $stmt_total = $pdo->query("SELECT COUNT(*) FROM cantones");
    $total_registros = $stmt_total->fetchColumn();
} catch (PDOException $e) {
    $total_registros = 0;
}

$total_paginas = ceil($total_registros / $limite);
if ($total_paginas > 0 && $pagina > $total_paginas) {
    $pagina = $total_paginas;
}

$offset = ($pagina - 1) * $limite;
if ($offset < 0) {
    $offset = 0;
}

$cantones = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM cantones ORDER BY id ASC LIMIT :limite OFFSET :offset");
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $cantones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($cantones as &$c) {
        $fk_provincia = $c['id_provincia'] ?? $c['provincia_id'] ?? $c['idprovincia'] ?? null;
        if ($fk_provincia !== null && isset($provincias_map[$fk_provincia]) && !empty($provincias_map[$fk_provincia])) {
            $c['provincia_nombre'] = $provincias_map[$fk_provincia];
        } else {
            $c['provincia_nombre'] = 'Sin Provincia';
        }
    }
    unset($c);
} catch (PDOException $e) {
    $cantones = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cantones - SAGA Panel</title>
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
            margin-bottom: 35px;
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
            gap: 15px;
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

        .grid-container {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 25px;
        }

        .card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: #818cf8;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 12px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: #ffffff;
            font-size: 14px;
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
            background-position: right 1rem center;
            background-size: 1em;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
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
            padding: 16px;
            font-size: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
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

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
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

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            padding: 8px 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .pagination a:hover {
            background: rgba(99, 102, 241, 0.2);
            border-color: rgba(99, 102, 241, 0.4);
            color: #818cf8;
        }

        .pagination .active {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border-color: transparent;
            color: #ffffff;
            font-weight: 600;
        }

        .pagination .disabled {
            opacity: 0.4;
            cursor: not-allowed;
            pointer-events: none;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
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
            width: 90%;
            max-width: 450px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            transform: translateY(-20px);
            transition: all 0.3s ease;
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
            border: none;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 20px;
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
        body.light-mode th {
            color: #64748b;
        }

        body.light-mode .card h3,
        body.light-mode .modal-header h3 {
            color: #4f46e5;
            border-bottom-color: #e2e8f0;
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

        body.light-mode .pagination a, body.light-mode .pagination span {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #475569;
        }

        body.light-mode .pagination a:hover {
            background: #e2e8f0;
            color: #4f46e5;
        }

        body.light-mode .pagination .active {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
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
            .grid-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .top-header {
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
                    <h1>Gestión de Cantones 🏙️</h1>
                    <p>Crea y administra los cantones de cada provincia.</p>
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

            <div class="grid-container">
                <div class="card">
                    <h3><i class="fa-solid fa-city"></i> Nuevo Cantón</h3>
                    <form action="" method="POST">
                        <input type="hidden" name="accion" value="crear">
                        
                        <div class="form-group">
                            <label for="nombre_canton">Nombre del Cantón</label>
                            <input type="text" id="nombre_canton" name="nombre_canton" class="form-control" placeholder="Ej. Quito, Guayaquil, Cuenca" required autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="id_provincia">Provincia</label>
                            <select id="id_provincia" name="id_provincia" class="form-control" required>
                                <option value="">-- Selecciona una Provincia --</option>
                                <?php foreach ($provincias as $p): 
                                    $p_id = $p['id'] ?? $p['id_provincia'] ?? $p['cod_provincia'] ?? 0;
                                    $nombre_p = $p['nombre_provincia'] ?? $p['provincia'] ?? $p['nombre'] ?? 'Provincia #'.$p_id;
                                ?>
                                    <option value="<?= $p_id ?>"><?= htmlspecialchars($nombre_p) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado Inicial</label>
                            <select id="estado" name="estado" class="form-control">
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Cantón
                        </button>
                    </form>
                </div>

                <div class="card">
                    <h3><i class="fa-solid fa-list-check"></i> Cantones Registrados</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cantón</th>
                                    <th>Provincia</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($cantones)): ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #94a3b8; padding: 20px;">
                                            No hay cantones registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($cantones as $c): ?>
                                        <tr>
                                            <td>#<?= $c['id'] ?></td>
                                            <td><strong><?= htmlspecialchars($c['nombre_canton']) ?></strong></td>
                                            <td><i class="fa-solid fa-location-dot" style="color: #818cf8; margin-right: 6px;"></i><?= htmlspecialchars($c['provincia_nombre']) ?></td>
                                            <td>
                                                <span class="badge badge-<?= strtolower($c['estado']) ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i>
                                                    <?= $c['estado'] ?>
                                                </span>
                                            </td>
                                            <td class="actions">
                                                <button type="button" class="btn-action edit" title="Editar Cantón" onclick="abrirModalEditar(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['nombre_canton']), ENT_QUOTES) ?>', <?= intval($c['id_provincia'] ?? $c['provincia_id'] ?? 0) ?>)">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>

                                                <form action="" method="POST" style="display:inline;">
                                                    <input type="hidden" name="accion" value="cambiar_estado">
                                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                                    <input type="hidden" name="estado" value="<?= $c['estado'] ?>">
                                                    <button type="submit" class="btn-action" title="Cambiar Estado">
                                                        <i class="fa-solid fa-rotate"></i>
                                                    </button>
                                                </form>

                                                <form action="" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este cantón?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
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

                    <?php if ($total_paginas > 1): ?>
                        <div class="pagination">
                            <?php if ($pagina > 1): ?>
                                <a href="?pagina=<?= $pagina - 1 ?>"><i class="fa-solid fa-chevron-left"></i> Anterior</a>
                            <?php else: ?>
                                <span class="disabled"><i class="fa-solid fa-chevron-left"></i> Anterior</span>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                                <?php if ($i == $pagina): ?>
                                    <span class="active"><?= $i ?></span>
                                <?php else: ?>
                                    <a href="?pagina=<?= $i ?>"><?= $i ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($pagina < $total_paginas): ?>
                                <a href="?pagina=<?= $pagina + 1 ?>">Siguiente <i class="fa-solid fa-chevron-right"></i></a>
                            <?php else: ?>
                                <span class="disabled">Siguiente <i class="fa-solid fa-chevron-right"></i></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <div id="modalEditar" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fa-solid fa-pen-to-square"></i> Editar Cantón</h3>
                <button type="button" class="modal-close" onclick="cerrarModalEditar()">&times;</button>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" id="edit_id" name="id" value="">
                
                <div class="form-group">
                    <label for="edit_nombre_canton">Nombre del Cantón</label>
                    <input type="text" id="edit_nombre_canton" name="nombre_canton" class="form-control" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="edit_id_provincia">Provincia</label>
                    <select id="edit_id_provincia" name="id_provincia" class="form-control" required>
                        <option value="">-- Selecciona una Provincia --</option>
                        <?php foreach ($provincias as $p): 
                            $p_id = $p['id'] ?? $p['id_provincia'] ?? $p['cod_provincia'] ?? 0;
                            $nombre_p = $p['nombre_provincia'] ?? $p['provincia'] ?? $p['nombre'] ?? 'Provincia #'.$p_id;
                        ?>
                            <option value="<?= $p_id ?>"><?= htmlspecialchars($nombre_p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="cerrarModalEditar()">Cancelar</button>
                    <button type="submit" class="btn-primary" style="width: auto; padding: 10px 20px;">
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

        function abrirModalEditar(id, nombreCanton, idProvincia) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nombre_canton').value = nombreCanton;
            document.getElementById('edit_id_provincia').value = idProvincia;
            document.getElementById('modalEditar').classList.add('active');
        }

        function cerrarModalEditar() {
            document.getElementById('modalEditar').classList.remove('active');
        }

        document.getElementById('modalEditar').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModalEditar();
            }
        });
    </script>
</body>
</html>