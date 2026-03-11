<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include_once(__DIR__ . '/config/db.php');

$id_usuario = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_usuario <= 0) {
    header("Location: dashboard.php");
    exit();
}

// Obtener información del usuario
$user_query = mysqli_query($conn, "SELECT * FROM usuarios WHERE id_usuario = $id_usuario");
$usuario = mysqli_fetch_assoc($user_query);

if (!$usuario) {
    header("Location: dashboard.php");
    exit();
}

// Obtener depósitos del usuario con cálculo de puntos
$depositos_query = "
    SELECT 
        DATE_FORMAT(d.fecha_deposito, '%d/%m/%Y %H:%i') as fecha,
        m.descripcion as material,
        m.unidad_medida as unidad,
        d.id_material,
        e.nombre_estacion as estacion
    FROM depositos d
    LEFT JOIN materiales m ON d.id_material = m.id_material
    LEFT JOIN estaciones e ON d.id_estacion = e.id_estacion
    WHERE d.id_usuario = $id_usuario
    ORDER BY d.fecha_deposito DESC
";

$depositos = mysqli_query($conn, $depositos_query);

// Obtener puntos canjeados (de la tabla historial_canjes si existe)
$canjes_query = mysqli_query($conn, "
    SELECT SUM(puntos) as total_canjeados 
    FROM historial_canjes 
    WHERE id_usuario = $id_usuario
");
$canjes = mysqli_fetch_assoc($canjes_query);
$puntos_canjeados = $canjes['total_canjeados'] ?? 0;

// Calcular estadísticas por material
$materiales_stats = [];
$total_puntos_calculados = 0;

if (mysqli_num_rows($depositos) > 0) {
    // Reiniciar el puntero del resultado
    mysqli_data_seek($depositos, 0);
    
    while ($row = mysqli_fetch_assoc($depositos)) {
        $material = $row['material'] ?? 'Sin material';
        $unidad = $row['unidad'] ?? 'kg';
        
        // Calcular puntos según unidad (igual que en deposito.php)
        // Como no tenemos cantidad, asumimos 1 unidad/kg por depósito
        $puntos = ($unidad == 'kg') ? 10 : 5;
        $total_puntos_calculados += $puntos;
        
        if (!isset($materiales_stats[$material])) {
            $materiales_stats[$material] = [
                'nombre' => $material,
                'cantidad' => 0,
                'puntos' => 0,
                'unidad' => $unidad
            ];
        }
        $materiales_stats[$material]['cantidad']++;
        $materiales_stats[$material]['puntos'] += $puntos;
    }
    
    // Volver a reiniciar el puntero para la tabla
    mysqli_data_seek($depositos, 0);
}

// Ordenar materiales por puntos (de mayor a menor)
uasort($materiales_stats, function($a, $b) {
    return $b['puntos'] <=> $a['puntos'];
});

$total_depositos = mysqli_num_rows($depositos);
$puntos_acumulados = $usuario['puntos_accumulados'];
$puntos_disponibles = $puntos_acumulados - $puntos_canjeados;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Detalle | Eco Puntos Cusco</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00ff88;
            --primary-dark: #00cc66;
            --accent: #00d4ff;
            --gold: #D4AF37;
            --dark: #0f172a;
            --dark-soft: #1e293b;
            --light: #f8fafc;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-hover: rgba(255, 255, 255, 0.15);
            --border: rgba(255, 255, 255, 0.15);
            --shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
            --danger: #ff4444;
            --warning: #ffbb33;
            --success: #00ff88;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: var(--light);
            min-height: 100vh;
        }

        .modern-header {
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
        }

        .logo i {
            color: var(--primary);
            font-size: 1.6rem;
        }

        .logo span {
            color: var(--primary);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-name {
            font-weight: 600;
            color: var(--primary);
            background: rgba(0, 255, 136, 0.15);
            padding: 8px 18px;
            border-radius: 30px;
            border: 1px solid var(--primary);
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .nav-btn {
            padding: 10px 22px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-nav {
            background: var(--primary);
            color: var(--dark);
        }

        .btn-primary-nav:hover {
            background: #fff;
            transform: translateY(-3px);
        }

        .btn-secondary-nav {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid var(--border);
        }

        .btn-secondary-nav:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .main-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .detalle-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 40px;
            box-shadow: var(--shadow);
        }

        .detalle-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .detalle-header h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .detalle-header h1 i {
            color: var(--primary);
        }

        .detalle-header h1 span {
            color: var(--primary);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid var(--primary);
            border-radius: 30px;
            padding: 20px;
            text-align: center;
        }

        .info-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .info-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
        }

        .info-value small {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .grafico-container {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 30px;
            padding: 25px;
            margin: 30px 0;
        }

        .grafico-titulo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--accent);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .grafico-wrapper {
            height: 300px;
            position: relative;
        }

        .puntos-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 30px 0;
        }

        .puntos-card {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 30px;
            padding: 25px;
            text-align: center;
            border-left: 5px solid;
        }

        .puntos-card.acumulados { border-color: var(--primary); }
        .puntos-card.canjeados { border-color: var(--gold); }
        .puntos-card.disponibles { border-color: var(--accent); }

        .puntos-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .puntos-icon.acumulados { color: var(--primary); }
        .puntos-icon.canjeados { color: var(--gold); }
        .puntos-icon.disponibles { color: var(--accent); }

        .puntos-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 1px;
        }

        .puntos-valor {
            font-size: 2rem;
            font-weight: 800;
        }
        .puntos-valor.acumulados { color: var(--primary); }
        .puntos-valor.canjeados { color: var(--gold); }
        .puntos-valor.disponibles { color: var(--accent); }

        .table-responsive {
            overflow-x: auto;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.02);
            padding: 20px;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: rgba(0, 255, 136, 0.15);
            border-bottom: 2px solid var(--primary);
        }

        th {
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        td {
            padding: 15px 15px;
            border-bottom: 1px solid var(--border);
        }

        .badge-material {
            background: rgba(0, 212, 255, 0.15);
            color: var(--accent);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .no-data {
            text-align: center;
            padding: 60px;
            color: rgba(255, 255, 255, 0.5);
        }

        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            border: 2px solid var(--border);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-volver:hover {
            background: var(--danger);
            border-color: var(--danger);
        }

        @media (max-width: 992px) {
            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .puntos-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .detalle-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<header class="modern-header">
    <div class="logo">
        <i class="fas fa-recycle"></i> ECO PUNTOS <span>CUSCO</span>
    </div>
    <div class="user-info">
        <span class="user-name">
            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?>
        </span>
        <div class="nav-buttons">
            <a href="dashboard.php" class="nav-btn btn-primary-nav">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="operador.php" class="nav-btn btn-secondary-nav">
                <i class="fas fa-plus-circle"></i> Operador
            </a>
            <a href="logout.php" class="nav-btn btn-secondary-nav">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </div>
</header>

<main class="main-container">
    <div class="detalle-card">
        <div class="detalle-header">
            <h1>
                <i class="fas fa-user-circle"></i>
                Detalle de <span><?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?></span>
            </h1>
            <a href="dashboard.php" class="btn-volver">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>

        <!-- Información básica -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-id-card"></i></div>
                <div class="info-label">DNI</div>
                <div class="info-value"><?php echo htmlspecialchars($usuario['dni']); ?></div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
                <div class="info-label">Miembro desde</div>
                <div class="info-value"><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-recycle"></i></div>
                <div class="info-label">Total Depósitos</div>
                <div class="info-value"><?php echo $total_depositos; ?></div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-star"></i></div>
                <div class="info-label">Total Puntos</div>
                <div class="info-value"><?php echo number_format($puntos_acumulados); ?></div>
            </div>
        </div>

        <!-- GRÁFICO DE BARRAS DE MATERIALES -->
        <?php if (!empty($materiales_stats)): ?>
        <div class="grafico-container">
            <div class="grafico-titulo">
                <i class="fas fa-chart-bar"></i>
                <span>Materiales Reciclados por este Ciudadano</span>
            </div>
            <div class="grafico-wrapper">
                <canvas id="graficoMateriales"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- ESTADÍSTICAS DE PUNTOS -->
        <div class="puntos-stats">
            <div class="puntos-card acumulados">
                <div class="puntos-icon acumulados"><i class="fas fa-star"></i></div>
                <div class="puntos-label">Puntos Acumulados</div>
                <div class="puntos-valor acumulados"><?php echo number_format($puntos_acumulados); ?></div>
            </div>
            <div class="puntos-card canjeados">
                <div class="puntos-icon canjeados"><i class="fas fa-gift"></i></div>
                <div class="puntos-label">Puntos Canjeados</div>
                <div class="puntos-valor canjeados"><?php echo number_format($puntos_canjeados); ?></div>
            </div>
            <div class="puntos-card disponibles">
                <div class="puntos-icon disponibles"><i class="fas fa-coins"></i></div>
                <div class="puntos-label">Puntos Disponibles</div>
                <div class="puntos-valor disponibles"><?php echo number_format($puntos_disponibles); ?></div>
            </div>
        </div>

        <!-- HISTORIAL DE DEPÓSITOS -->
        <h2 style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-history" style="color: var(--accent);"></i>
            Historial de Depósitos
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Material</th>
                        <th>Estación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($depositos) > 0): ?>
                        <?php while($dep = mysqli_fetch_assoc($depositos)): ?>
                        <tr>
                            <td><?php echo $dep['fecha']; ?></td>
                            <td>
                                <span class="badge-material">
                                    <?php echo htmlspecialchars($dep['material'] ?? 'Sin material'); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($dep['estacion'] ?? 'Sin estación'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="no-data">
                                <i class="fas fa-box-open"></i>
                                <p>No hay depósitos registrados</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php if (!empty($materiales_stats)): ?>
<script>
    // Preparar datos para el gráfico
    const materiales = <?php echo json_encode(array_values($materiales_stats)); ?>;
    
    const ctx = document.getElementById('graficoMateriales').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: materiales.map(m => m.nombre),
            datasets: [
                {
                    label: 'Puntos generados',
                    data: materiales.map(m => m.puntos),
                    backgroundColor: 'rgba(0, 255, 136, 0.7)',
                    borderColor: '#00ff88',
                    borderWidth: 2,
                    borderRadius: 10,
                    barPercentage: 0.6
                },
                {
                    label: 'Cantidad de depósitos',
                    data: materiales.map(m => m.cantidad),
                    backgroundColor: 'rgba(0, 212, 255, 0.7)',
                    borderColor: '#00d4ff',
                    borderWidth: 2,
                    borderRadius: 10,
                    barPercentage: 0.6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: 'white',
                        font: { family: 'Poppins', size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    titleColor: '#00ff88',
                    bodyColor: 'white',
                    borderColor: '#00ff88',
                    borderWidth: 2
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.1)' },
                    ticks: { color: 'white' }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        color: 'white',
                        font: { family: 'Poppins', size: 11 }
                    }
                }
            }
        }
    });
</script>
<?php endif; ?>

</body>
</html>