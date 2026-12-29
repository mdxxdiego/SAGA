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
            // Se convierte a mayúsculas en PHP soportando caracteres especiales (Ñ, tildes, etc.)
            $nivel = mb_strtoupper(trim($_POST['nivel'] ?? ''), 'UTF-8');
            $paralelo = mb_strtoupper(trim($_POST['paralelo'] ?? ''), 'UTF-8');
            $tutor = trim($_POST['tutor'] ?? '');
            $periodo = trim($_POST['periodo'] ?? '');

            if (!empty($nivel) && !empty($periodo)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO niveles (nivel, paralelo, tutor, periodo) VALUES (:nivel, :paralelo, :tutor, :periodo)");
                    $stmt->execute([
                        ':nivel'    => $nivel,
                        ':paralelo' => $paralelo,
                        ':tutor'    => $tutor,
                        ':periodo'  => $periodo
                    ]);
                    $mensaje = 'Nivel creado correctamente.';
                    $tipo_mensaje = 'exito';
                } catch (PDOException $e) {
                    $mensaje = 'Error al guardar el nivel.';
                    $tipo_mensaje = 'error';
                }
            } else {
                $mensaje = 'El nombre del nivel y el período son obligatorios.';
                $tipo_mensaje = 'error';
            }
        } elseif ($_POST['accion'] === 'eliminar') {
            $id = intval($_POST['id'] ?? 0);
            try {
                $stmt = $pdo->prepare("DELETE FROM niveles WHERE id = :id");
                $stmt->execute([':id' => $id]);
                $mensaje = 'Nivel eliminado correctamente.';
                $tipo_mensaje = 'exito';
            } catch (PDOException $e) {
                $mensaje = 'Error al eliminar el nivel.';
                $tipo_mensaje = 'error';
            }
        }
    }
}

$niveles = [];
try {
    $stmt = $pdo->query("SELECT id, nivel, paralelo, tutor, periodo FROM niveles ORDER BY id ASC");
    $niveles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
}

$docentes = [];
try {
    $stmtDocentes = $pdo->query("SELECT nombres, apellidos FROM docentes WHERE estado = 'ACTIVO' ORDER BY apellidos ASC, nombres ASC");
    $docentes = $stmtDocentes->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
}

$periodos = [];
try {
    $stmtPeriodos = $pdo->query("SELECT periodo FROM periodos WHERE estado = 'Activo' ORDER BY id DESC");
    $periodos = $stmtPeriodos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Niveles - SAGA Panel</title>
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
            grid-template-columns: 340px 1fr;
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
            /* Fuerza el texto visual a mayúsculas */
            text-transform: uppercase; 
        }

        .form-control::placeholder {
            text-transform: none;
        }

        .form-control option {
            background-color: #1e293b;
            color: #ffffff;
        }

        .form-control:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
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

        /* TABLA */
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

        .btn-action.delete:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.4);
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

        body.light-mode .card {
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

        body.light-mode .card h3 {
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
                    <h1>Gestión de Niveles 🏫</h1>
                    <p>Administra los niveles educativos, paralelos, tutores y períodos académicos.</p>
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
                    <h3><i class="fa-solid fa-layer-group"></i> Nuevo Nivel</h3>
                    <form action="" method="POST">
                        <input type="hidden" name="accion" value="crear">
                        
                        <div class="form-group">
                            <label for="nivel">Nombre del Nivel</label>
                            <input type="text" id="nivel" name="nivel" class="form-control" placeholder="Ej. PRIMERO DE BÁSICA" required autocomplete="off" oninput="this.value = this.value.toUpperCase();">
                        </div>

                        <div class="form-group">
                            <label for="paralelo">Paralelo</label>
                            <input type="text" id="paralelo" name="paralelo" class="form-control" placeholder="Ej. A" autocomplete="off" oninput="this.value = this.value.toUpperCase();">
                        </div>

                        <div class="form-group">
                            <label for="tutor">Docente / Tutor</label>
                            <select id="tutor" name="tutor" class="form-control">
                                <option value="">-- SELECCIONE UN DOCENTE --</option>
                                <?php foreach ($docentes as $doc): ?>
                                    <?php $nombreCompleto = mb_strtoupper(trim($doc['nombres'] . ' ' . $doc['apellidos']), 'UTF-8'); ?>
                                    <option value="<?= htmlspecialchars($nombreCompleto) ?>">
                                        <?= htmlspecialchars($nombreCompleto) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="periodo">Período Académico</label>
                            <select id="periodo" name="periodo" class="form-control" required>
                                <option value="">-- SELECCIONE UN PERÍODO --</option>
                                <?php foreach ($periodos as $p): ?>
                                    <option value="<?= htmlspecialchars($p['periodo']) ?>">
                                        <?= htmlspecialchars($p['periodo']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Nivel
                        </button>
                    </form>
                </div>

                <div class="card">
                    <h3><i class="fa-solid fa-list-check"></i> Niveles Registrados</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nivel</th>
                                    <th>Paralelo</th>
                                    <th>Tutor</th>
                                    <th>Período</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($niveles)): ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: #94a3b8; padding: 20px;">
                                            No hay niveles registrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($niveles as $n): ?>
                                        <tr>
                                            <td>#<?= htmlspecialchars($n['id']) ?></td>
                                            <td><strong><?= htmlspecialchars($n['nivel']) ?></strong></td>
                                            <td><?= htmlspecialchars($n['paralelo'] ?: '-') ?></td>
                                            <td><?= htmlspecialchars($n['tutor'] ?: 'SIN ASIGNAR') ?></td>
                                            <td><?= htmlspecialchars($n['periodo']) ?></td>
                                            <td class="actions">
                                                <form action="" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este nivel?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?= $n['id'] ?>">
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
            </div>
        </main>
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
    </script>
</body>
</html>