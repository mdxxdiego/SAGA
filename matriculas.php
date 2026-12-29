<?php
include 'conexion.php';

$mensaje = "";
$tipo_mensaje = "";

try {
    $stmt_num = $pdo->query("SELECT MAX(id) as max_id FROM matriculas");
    $row_num = $stmt_num->fetch();
    $siguiente_id = ($row_num['max_id'] ?? 0) + 1;
    $n_matricula_default = "MAT-" . date('Y') . "-" . str_pad($siguiente_id, 3, "0", STR_PAD_LEFT);
} catch (Exception $e) {
    $n_matricula_default = "MAT-" . date('Y') . "-001";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar_matricula'])) {
    try {
        $sql = "INSERT INTO matriculas (
            n_matricula, fecha, folio, numero_cedula, cue, nombres, apellidos, lugar_nacimiento, fecha_nacimiento, edad,
            anio_curso, instruccion, paralelo, especialidad, direccion, provincia, canton, parroquia, barrio,
            nombre_padre, cedula_padre, ocupacion_padre, telefono_padre, correo_padre,
            nombre_madre, cedula_madre, ocupacion_madre, telefono_madre, correo_madre,
            observaciones
        ) VALUES (
            :n_matricula, :fecha, :folio, :numero_cedula, :cue, :nombres, :apellidos, :lugar_nacimiento, :fecha_nacimiento, :edad,
            :anio_curso, :instruccion, :paralelo, :especialidad, :direccion, :provincia, :canton, :parroquia, :barrio,
            :nombre_padre, :cedula_padre, :ocupacion_padre, :telefono_padre, :correo_padre,
            :nombre_madre, :cedula_madre, :ocupacion_madre, :telefono_madre, :correo_madre,
            :observaciones
        )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':n_matricula'      => trim($_POST['n_matricula'] ?? $n_matricula_default),
            ':fecha'            => $_POST['fecha'] ?? date('Y-m-d'),
            ':folio'            => trim($_POST['folio'] ?? $n_matricula_default),
            ':numero_cedula'    => trim($_POST['numero_cedula'] ?? ''),
            ':cue'              => trim($_POST['cue'] ?? ''),
            ':nombres'          => trim($_POST['nombres'] ?? ''),
            ':apellidos'        => trim($_POST['apellidos'] ?? ''),
            ':lugar_nacimiento' => trim($_POST['lugar_nacimiento'] ?? ''),
            ':fecha_nacimiento' => !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null,
            ':edad'             => !empty($_POST['edad']) ? intval($_POST['edad']) : null,
            ':anio_curso'       => trim($_POST['anio_curso'] ?? ''),
            ':instruccion'      => trim($_POST['instruccion'] ?? ''),
            ':paralelo'         => trim($_POST['paralelo'] ?? ''),
            ':especialidad'     => trim($_POST['especialidad'] ?? ''),
            ':direccion'        => trim($_POST['direccion'] ?? ''),
            ':provincia'        => trim($_POST['provincia'] ?? ''),
            ':canton'           => trim($_POST['canton'] ?? ''),
            ':parroquia'        => trim($_POST['parroquia'] ?? ''),
            ':barrio'           => trim($_POST['barrio'] ?? ''),
            ':nombre_padre'     => trim($_POST['nombre_padre'] ?? ''),
            ':cedula_padre'     => trim($_POST['cedula_padre'] ?? ''),
            ':ocupacion_padre'  => trim($_POST['ocupacion_padre'] ?? ''),
            ':telefono_padre'   => trim($_POST['telefono_padre'] ?? ''),
            ':correo_padre'     => strtolower(trim($_POST['correo_padre'] ?? '')),
            ':nombre_madre'     => trim($_POST['nombre_madre'] ?? ''),
            ':cedula_madre'     => trim($_POST['cedula_madre'] ?? ''),
            ':ocupacion_madre'  => trim($_POST['ocupacion_madre'] ?? ''),
            ':telefono_madre'   => trim($_POST['telefono_madre'] ?? ''),
            ':correo_madre'     => strtolower(trim($_POST['correo_madre'] ?? '')),
            ':observaciones'    => trim($_POST['observaciones'] ?? '')
        ]);

        $mensaje = "Matrícula registrada correctamente.";
        $tipo_mensaje = "success";

        $siguiente_id++;
        $n_matricula_default = "MAT-" . date('Y') . "-" . str_pad($siguiente_id, 3, "0", STR_PAD_LEFT);

    } catch (PDOException $e) {
        $mensaje = "Error al guardar la matrícula: " . $e->getMessage();
        $tipo_mensaje = "error";
    }
}

$provincias = [];
try {
    $stmt_prov = $pdo->query("SELECT id, nombre FROM provincias WHERE estado = 1 ORDER BY nombre");
    $provincias = $stmt_prov->fetchAll();
} catch (PDOException $e) {
    $provincias = [];
}

$cantones_data = [];
try {
    $stmt_cant = $pdo->query("SELECT id, nombre_canton as nombre, id_provincia FROM cantones WHERE estado = 'Activo' ORDER BY nombre_canton");
    $cantones_data = $stmt_cant->fetchAll();
} catch (PDOException $e) {
    $cantones_data = [];
}

$niveles = [];
try {
    $stmt_niv = $pdo->query("SELECT DISTINCT nivel FROM niveles ORDER BY nivel");
    $niveles = $stmt_niv->fetchAll();
} catch (PDOException $e) {
    $niveles = [];
}

$paralelos = [];
try {
    $stmt_par = $pdo->query("SELECT DISTINCT paralelo FROM niveles ORDER BY paralelo");
    $paralelos = $stmt_par->fetchAll();
} catch (PDOException $e) {
    $paralelos = [];
}

$cantones_json = json_encode($cantones_data);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Matrículas - SAGA Panel</title>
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
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            width: 100%;
        }

        .card-header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
            margin: 0;
        }

        .card-title i {
            color: #6366f1;
        }

        .matricula-badge-container {
            display: flex;
            align-items: center;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.4);
            border-radius: 14px;
            padding: 6px 16px;
            gap: 15px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
            flex-wrap: wrap;
        }

        .matricula-badge-container .badge-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .matricula-badge-container label {
            font-size: 12px;
            font-weight: 700;
            color: #818cf8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            white-space: nowrap;
            margin: 0;
        }

        .form-control-matricula {
            background: transparent;
            border: none;
            color: #38bdf8;
            font-size: 16px;
            font-weight: 700;
            width: 150px;
            text-align: center;
            outline: none;
            cursor: not-allowed;
            letter-spacing: 1px;
            user-select: none;
        }

        .form-control-fecha-badge {
            background: transparent;
            border: none;
            color: #38bdf8;
            font-size: 14px;
            font-weight: 600;
            width: 130px;
            text-align: center;
            outline: none;
            cursor: not-allowed;
            user-select: none;
        }

        .badge-divider {
            color: rgba(255, 255, 255, 0.2);
            font-size: 18px;
        }

        .section-subtitle {
            font-size: 14px;
            font-weight: 600;
            color: #818cf8;
            margin: 25px 0 15px 0;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .form-grid-full {
            grid-column: 1 / -1;
        }

        .form-grid-parents {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .parent-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 18px 20px 20px 20px;
        }

        .parent-section-title {
            font-size: 13px;
            font-weight: 600;
            color: #818cf8;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 10px;
        }

        .parent-section-title i {
            color: #6366f1;
        }

        .parent-section .form-group {
            margin-bottom: 12px;
        }

        .form-group {
            margin-bottom: 5px;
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

        .form-control:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .form-control[readonly] {
            opacity: 0.7;
            cursor: not-allowed;
            background: rgba(255, 255, 255, 0.03);
        }

        .form-control-edad {
            background: rgba(255, 255, 255, 0.03) !important;
            cursor: not-allowed !important;
            user-select: none !important;
        }

        select.form-control option {
            background-color: #0f172a;
            color: #ffffff;
        }

        .form-control:focus {
            border-color: #6366f1;
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }

        .btn-submit {
            width: auto;
            min-width: 220px;
            padding: 14px 28px;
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
            margin-top: 25px;
            float: right;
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

        body.light-mode .card-form {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        body.light-mode .card-header-flex {
            border-bottom-color: #e2e8f0;
        }

        body.light-mode .card-title,
        body.light-mode .welcome-text h1 {
            color: #0f172a;
        }

        body.light-mode .matricula-badge-container {
            background: #e0e7ff;
            border-color: #a5b4fc;
        }

        body.light-mode .matricula-badge-container label {
            color: #4338ca;
        }

        body.light-mode .form-control-matricula,
        body.light-mode .form-control-fecha-badge {
            color: #1e40af;
        }

        body.light-mode .badge-divider {
            color: rgba(0, 0, 0, 0.15);
        }

        body.light-mode .welcome-text p,
        body.light-mode .form-group label {
            color: #64748b;
        }

        body.light-mode .section-subtitle {
            color: #4f46e5;
        }

        body.light-mode .form-control {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        body.light-mode .form-control[readonly] {
            background: #f1f5f9;
        }

        body.light-mode .form-control-edad {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }

        body.light-mode .parent-section {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        body.light-mode .parent-section-title {
            color: #4f46e5;
            border-bottom-color: #e2e8f0;
        }

        body.light-mode .form-control::placeholder {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }

        body.light-mode textarea.form-control::placeholder {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }

        body.light-mode select.form-control option {
            background-color: #ffffff;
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
            .btn-submit {
                width: 100%;
                float: none;
            }
            .matricula-badge-container {
                width: 100%;
                justify-content: center;
            }
            .form-grid-parents {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        
        <?php include 'menu.php'; ?>

        <main class="main-content">
            
            <div class="content-body">
                <div class="top-header">
                    <div class="welcome-text">
                        <h1>Registro de Matrícula 📝</h1>
                        <p>Completa el formulario para ingresar un nuevo estudiante al sistema.</p>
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
                    
                    <div class="card-header-flex">
                        <div class="card-title">
                            <i class="fa-solid fa-file-pen"></i>
                            Formulario de Ficha Académica
                        </div>

                        <div class="matricula-badge-container">
                            <div class="badge-item">
                                <label for="n_matricula"><i class="fa-solid fa-hashtag"></i> N° Matrícula:</label>
                                <input type="text" id="n_matricula" name="n_matricula" class="form-control-matricula" value="<?php echo htmlspecialchars($n_matricula_default); ?>" readonly>
                            </div>
                            
                            <span class="badge-divider">|</span>
                            
                            <div class="badge-item">
                                <label for="fecha_badge"><i class="fa-solid fa-calendar-day"></i> Fecha:</label>
                                <input type="text" id="fecha_badge" class="form-control-fecha-badge" value="<?php echo date('d/m/Y'); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <form action="matriculas.php" method="POST">
                        <input type="hidden" name="guardar_matricula" value="1">
                        <input type="hidden" name="n_matricula" value="<?php echo htmlspecialchars($n_matricula_default); ?>">
                        <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">

                        <div class="section-subtitle">
                            <i class="fa-solid fa-user-graduate"></i> Datos del Estudiante
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="folio"><i class="fa-solid fa-address-card"></i> Folio</label>
                                <input type="text" id="folio" name="folio" class="form-control" value="<?php echo htmlspecialchars($n_matricula_default); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="numero_cedula"><i class="fa-solid fa-id-card"></i> Número de Cédula</label>
                                <input type="text" id="numero_cedula" name="numero_cedula" class="form-control" maxlength="10" placeholder="Ej. 1726384950" required>
                            </div>

                            <div class="form-group">
                                <label for="cue"><i class="fa-solid fa-bolt"></i> CUE (10 dígitos)</label>
                                <input type="text" id="cue" name="cue" class="form-control" maxlength="10" placeholder="Ej. 1300000000">
                            </div>

                            <div class="form-group">
                                <label for="nombres"><i class="fa-solid fa-signature"></i> Nombres</label>
                                <input type="text" id="nombres" name="nombres" class="form-control" placeholder="Ej. Juan Carlos" required>
                            </div>

                            <div class="form-group">
                                <label for="apellidos"><i class="fa-solid fa-signature"></i> Apellidos</label>
                                <input type="text" id="apellidos" name="apellidos" class="form-control" placeholder="Ej. Pérez Gómez" required>
                            </div>

                            <div class="form-group">
                                <label for="lugar_nacimiento"><i class="fa-solid fa-earth-americas"></i> Lugar Nacimiento</label>
                                <input type="text" id="lugar_nacimiento" name="lugar_nacimiento" class="form-control" placeholder="Ej. Cayambe">
                            </div>

                            <div class="form-group">
                                <label for="fecha_nacimiento"><i class="fa-solid fa-cake-candles"></i> Fecha Nacimiento</label>
                                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="edad"><i class="fa-solid fa-hashtag"></i> Edad</label>
                                <input type="text" id="edad" name="edad" class="form-control form-control-edad" placeholder="Ej. 15 AÑOS" readonly>
                            </div>

                            <div class="form-group">
                                <label for="instruccion"><i class="fa-solid fa-graduation-cap"></i> Instrucción</label>
                                <select id="instruccion" name="instruccion" class="form-control">
                                    <option value="" disabled selected>Seleccione Instrucción</option>
                                    <option value="EDUCACION BASICA">EDUCACION BASICA</option>
                                    <option value="BACHILLERATO">BACHILLERATO</option>
                                </select>
                            </div>
                        </div>

                        <div class="section-subtitle">
                            <i class="fa-solid fa-school"></i> Datos Académicos y Dirección
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="anio_curso"><i class="fa-solid fa-book-bookmark"></i> Año / Curso</label>
                                <select id="anio_curso" name="anio_curso" class="form-control" required>
                                    <option value="" disabled selected>Seleccione Año / Curso</option>
                                    <?php foreach ($niveles as $nivel): ?>
                                        <option value="<?php echo htmlspecialchars($nivel['nivel']); ?>"><?php echo htmlspecialchars($nivel['nivel']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="paralelo"><i class="fa-solid fa-layer-group"></i> Paralelo</label>
                                <select id="paralelo" name="paralelo" class="form-control" required>
                                    <option value="" disabled selected>Seleccione Paralelo</option>
                                    <?php foreach ($paralelos as $paralelo): ?>
                                        <option value="<?php echo htmlspecialchars($paralelo['paralelo']); ?>"><?php echo htmlspecialchars($paralelo['paralelo']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="especialidad"><i class="fa-solid fa-award"></i> Especialidad</label>
                                <select id="especialidad" name="especialidad" class="form-control">
                                    <option value="NINGUNA" selected>NINGUNA</option>
                                    <option value="GENERAL">GENERAL</option>
                                    <option value="COMUN">COMUN</option>
                                    <option value="FISICO MATEMATICAS">FISICO MATEMATICAS</option>
                                    <option value="QUIMICO BIOLOGICAS">QUIMICO BIOLOGICAS</option>
                                    <option value="CONTABILIDAD">CONTABILIDAD</option>
                                    <option value="ADMINISTRACION">ADMINISTRACION</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="provincia"><i class="fa-solid fa-map-location-dot"></i> Provincia</label>
                                <select id="provincia" name="provincia" class="form-control" required>
                                    <option value="" disabled selected>Seleccione Provincia</option>
                                    <?php foreach ($provincias as $provincia): ?>
                                        <option value="<?php echo htmlspecialchars($provincia['nombre']); ?>"><?php echo htmlspecialchars($provincia['nombre']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="canton"><i class="fa-solid fa-city"></i> Cantón</label>
                                <select id="canton" name="canton" class="form-control" required>
                                    <option value="" disabled selected>Seleccione Cantón</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="parroquia"><i class="fa-solid fa-church"></i> Parroquia</label>
                                <input type="text" id="parroquia" name="parroquia" class="form-control" placeholder="Ej. CAYAMBE">
                            </div>

                            <div class="form-group">
                                <label for="barrio"><i class="fa-solid fa-people-group"></i> Barrio</label>
                                <input type="text" id="barrio" name="barrio" class="form-control" placeholder="Ej. RIO BLANCO">
                            </div>

                            <div class="form-group form-grid-full">
                                <label for="direccion"><i class="fa-solid fa-house"></i> Dirección Domiciliaria</label>
                                <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Ej. AV. AMAZONAS Y GARCIA MORENO">
                            </div>
                        </div>

                        <div class="section-subtitle">
                            <i class="fa-solid fa-users-between-lines"></i> Información del Padre y Madre
                        </div>

                        <div class="form-grid-parents">
                            <div class="parent-section">
                                <div class="parent-section-title">
                                    <i class="fa-solid fa-user-tie"></i> Datos del Padre
                                </div>
                                
                                <div class="form-group">
                                    <label for="nombre_padre"><i class="fa-solid fa-user"></i> Nombre del Padre</label>
                                    <input type="text" id="nombre_padre" name="nombre_padre" class="form-control" placeholder="NOMBRE Y APELLIDO">
                                </div>

                                <div class="form-group">
                                    <label for="cedula_padre"><i class="fa-solid fa-id-card"></i> Cédula Padre</label>
                                    <input type="text" id="cedula_padre" name="cedula_padre" class="form-control" maxlength="10" placeholder="10 DÍGITOS">
                                </div>

                                <div class="form-group">
                                    <label for="telefono_padre"><i class="fa-solid fa-phone"></i> Teléfono Padre</label>
                                    <input type="text" id="telefono_padre" name="telefono_padre" class="form-control" placeholder="EJ. 0991234567">
                                </div>

                                <div class="form-group">
                                    <label for="ocupacion_padre"><i class="fa-solid fa-briefcase"></i> Ocupación Padre</label>
                                    <input type="text" id="ocupacion_padre" name="ocupacion_padre" class="form-control" placeholder="EJ. INGENIERO">
                                </div>

                                <div class="form-group">
                                    <label for="correo_padre"><i class="fa-solid fa-envelope"></i> Correo Padre</label>
                                    <input type="email" id="correo_padre" name="correo_padre" class="form-control" placeholder="correo@ejemplo.com">
                                </div>
                            </div>

                            <div class="parent-section">
                                <div class="parent-section-title">
                                    <i class="fa-solid fa-user-tie"></i> Datos de la Madre
                                </div>
                                
                                <div class="form-group">
                                    <label for="nombre_madre"><i class="fa-solid fa-user"></i> Nombre de la Madre</label>
                                    <input type="text" id="nombre_madre" name="nombre_madre" class="form-control" placeholder="NOMBRE Y APELLIDO">
                                </div>

                                <div class="form-group">
                                    <label for="cedula_madre"><i class="fa-solid fa-id-card"></i> Cédula Madre</label>
                                    <input type="text" id="cedula_madre" name="cedula_madre" class="form-control" maxlength="10" placeholder="10 DÍGITOS">
                                </div>

                                <div class="form-group">
                                    <label for="telefono_madre"><i class="fa-solid fa-phone"></i> Teléfono Madre</label>
                                    <input type="text" id="telefono_madre" name="telefono_madre" class="form-control" placeholder="EJ. 0997654321">
                                </div>

                                <div class="form-group">
                                    <label for="ocupacion_madre"><i class="fa-solid fa-briefcase"></i> Ocupación Madre</label>
                                    <input type="text" id="ocupacion_madre" name="ocupacion_madre" class="form-control" placeholder="EJ. DRA. EN MEDICINA">
                                </div>

                                <div class="form-group">
                                    <label for="correo_madre"><i class="fa-solid fa-envelope"></i> Correo Madre</label>
                                    <input type="email" id="correo_madre" name="correo_madre" class="form-control" placeholder="correo@ejemplo.com">
                                </div>
                            </div>
                        </div>

                        <div class="section-subtitle">
                            <i class="fa-solid fa-comment-dots"></i> Notas Adicionales
                        </div>

                        <div class="form-group form-grid-full">
                            <label for="observaciones"><i class="fa-solid fa-pen-to-square"></i> Observaciones</label>
                            <textarea id="observaciones" name="observaciones" class="form-control" placeholder="AGREGA AQUÍ ANTECEDENTES MÉDICOS, NOTAS O REQUERIMIENTOS ESPECIALES DEL ESTUDIANTE..."></textarea>
                        </div>

                        <div style="overflow: hidden;">
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Registrar Matrícula
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>

    <script>
        const cantonesData = <?php echo $cantones_json; ?>;

        function convertirAMayusculas(event) {
            const elemento = event.target;
            if ((elemento.tagName === 'INPUT' && elemento.type === 'text') || 
                elemento.tagName === 'TEXTAREA' || 
                elemento.tagName === 'SELECT') {
                
                if (elemento.hasAttribute('readonly') || elemento.hasAttribute('disabled')) {
                    return;
                }
                
                const start = elemento.selectionStart;
                const end = elemento.selectionEnd;
                
                const valorActual = elemento.value;
                const valorMayusculas = valorActual.toUpperCase();
                
                if (valorActual !== valorMayusculas) {
                    elemento.value = valorMayusculas;
                    elemento.setSelectionRange(start, end);
                }
            }
        }

        function convertirAMayusculasInput(event) {
            const elemento = event.target;
            if ((elemento.tagName === 'INPUT' && elemento.type === 'text') || 
                elemento.tagName === 'TEXTAREA') {
                
                if (elemento.hasAttribute('readonly') || elemento.hasAttribute('disabled')) {
                    return;
                }
                
                const start = elemento.selectionStart;
                const end = elemento.selectionEnd;
                const valorActual = elemento.value;
                const valorMayusculas = valorActual.toUpperCase();
                
                if (valorActual !== valorMayusculas) {
                    elemento.value = valorMayusculas;
                    elemento.setSelectionRange(start, end);
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const elementosTexto = document.querySelectorAll('input[type="text"]:not(.form-control-edad), textarea');
            elementosTexto.forEach(function(elemento) {
                elemento.addEventListener('blur', function(e) {
                    convertirAMayusculas(e);
                });
                elemento.addEventListener('input', function(e) {
                    convertirAMayusculasInput(e);
                });
            });

            const correos = document.querySelectorAll('input[type="email"]');
            correos.forEach(function(input) {
                input.addEventListener('input', function(e) {
                    const start = this.selectionStart;
                    const end = this.selectionEnd;
                    const valorActual = this.value;
                    const valorMinusculas = valorActual.toLowerCase();
                    
                    if (valorActual !== valorMinusculas) {
                        this.value = valorMinusculas;
                        this.setSelectionRange(start, end);
                    }
                });
            });

            inicializarUbicacion();
        });

        function inicializarUbicacion() {
            const selectProvincia = document.getElementById('provincia');
            const selectCanton = document.getElementById('canton');

            if (selectProvincia.options.length > 1) {
                if (!selectProvincia.value) {
                    selectProvincia.selectedIndex = 1;
                }
                actualizarCantones();
            }
        }

        function actualizarCantones() {
            const selectProvincia = document.getElementById('provincia');
            const selectCanton = document.getElementById('canton');

            const provinciaSeleccionada = selectProvincia.value;

            selectCanton.innerHTML = '<option value="" disabled selected>Seleccione Cantón</option>';

            if (!provinciaSeleccionada) {
                selectCanton.disabled = true;
                return;
            }

            const cantonesFiltrados = cantonesData.filter(c => c.id_provincia == getProvinciaId(provinciaSeleccionada));

            if (cantonesFiltrados.length > 0) {
                selectCanton.disabled = false;
                cantonesFiltrados.forEach(function(canton) {
                    const option = document.createElement('option');
                    option.value = canton.nombre;
                    option.textContent = canton.nombre;
                    selectCanton.appendChild(option);
                });
            } else {
                selectCanton.disabled = true;
            }
        }

        function getProvinciaId(nombreProvincia) {
            const provincias = <?php echo json_encode($provincias); ?>;
            for (const p of provincias) {
                if (p.nombre === nombreProvincia) {
                    return p.id;
                }
            }
            return null;
        }

        document.getElementById('provincia').addEventListener('change', function() {
            actualizarCantones();
        });

        document.getElementById('fecha_nacimiento').addEventListener('change', function() {
            const fechaNacimientoVal = this.value;
            if (!fechaNacimientoVal) {
                document.getElementById('edad').value = '';
                return;
            }

            const fechaNac = new Date(fechaNacimientoVal);
            const hoy = new Date();

            let edad = hoy.getFullYear() - fechaNac.getFullYear();
            const mes = hoy.getMonth() - fechaNac.getMonth();

            if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNac.getDate())) {
                edad--;
            }

            if (edad >= 0) {
                document.getElementById('edad').value = edad + " AÑOS";
            } else {
                document.getElementById('edad').value = '';
            }
        });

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