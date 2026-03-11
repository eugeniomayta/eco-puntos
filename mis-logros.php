<?php
include_once(__DIR__ . '/config/db.php');
session_start();

if (!isset($_SESSION['user_dni'])) { 
    header("Location: perfil.php"); 
    exit(); 
}

$dni = $_SESSION['user_dni'];
$query = mysqli_query($conn, "SELECT * FROM usuarios WHERE dni = '$dni'");
$u = mysqli_fetch_assoc($query);

if (!$u) {
    session_destroy();
    header("Location: perfil.php");
    exit();
}

$id_usuario = $u['id_usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Eco-Puntos | Cusco</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00ff88;
            --primary-dark: #00cc66;
            --gold: #D4AF37;
            --dark: #0f172a;
            --dark-soft: #1e293b;
            --light: #f8fafc;
            --glass: rgba(255, 255, 255, 0.08);
            --border: rgba(255, 255, 255, 0.15);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: var(--light);
            min-height: 100vh;
        }

        /* Header */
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

        .btn-logout {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            padding: 8px 18px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(239, 68, 68, 0.3);
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        /* Contenedor principal */
        .main-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Tarjeta de bienvenida */
        .welcome-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 40px;
            margin-bottom: 40px;
            text-align: center;
        }

        .welcome-card h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .welcome-card h1 span {
            color: var(--primary);
        }

        .welcome-card p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }

        /* Tarjeta de puntos */
        .puntos-card {
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.2), rgba(0, 212, 255, 0.2));
            border: 2px solid var(--primary);
            border-radius: 30px;
            padding: 30px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .puntos-info h3 {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .puntos-info .puntos-value {
            font-family: 'Montserrat', sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            color: var(--primary);
            line-height: 1.2;
        }

        .puntos-info small {
            color: rgba(255, 255, 255, 0.5);
        }

        .fecha-registro {
            text-align: right;
        }

        .fecha-registro p {
            color: rgba(255, 255, 255, 0.7);
        }

        .fecha-registro .fecha-value {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gold);
        }

        /* Sección de premios - EXACTAMENTE COMO LA IMAGEN */
        .premios-section {
            margin-top: 40px;
        }

        .premios-section h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .premios-section h2 i {
            color: var(--primary);
        }

        .premios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        /* Tarjeta de premio - DISEÑO IDÉNTICO A LA IMAGEN */
        .premio-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 25px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .premio-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(0, 255, 136, 0.2);
        }

        .premio-puntos {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .premio-puntos small {
            font-size: 1rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.5);
        }

        .premio-card h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: white;
        }

        .premio-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .premio-stock {
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 15px;
        }

        .premio-stock i {
            color: var(--primary);
            margin-right: 5px;
        }

        /* Botón Canjear - SOLO aparece si hay suficientes puntos */
        .btn-canjear {
            width: 100%;
            background: var(--primary);
            color: var(--dark);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-canjear:hover {
            background: white;
            transform: scale(1.02);
        }

        .btn-canjear:disabled {
            background: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.3);
            cursor: not-allowed;
        }

        .btn-canjear:disabled:hover {
            transform: none;
        }

        /* Mensaje cuando no hay suficientes puntos */
        .puntos-insuficientes {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            text-align: center;
        }

        .puntos-insuficientes i {
            color: var(--gold);
            margin-right: 5px;
        }

        /* Modal para canje */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 2px solid var(--primary);
            border-radius: 30px;
            padding: 40px;
            max-width: 450px;
            width: 90%;
            text-align: center;
        }

        .modal-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .modal-content h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .modal-premio-detalle {
            background: rgba(0, 255, 136, 0.1);
            border: 2px solid var(--primary);
            border-radius: 20px;
            padding: 20px;
            margin: 20px 0;
        }

        .modal-premio-detalle h3 {
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .modal-premio-detalle .puntos {
            font-size: 2rem;
            font-weight: 900;
            color: var(--primary);
        }

        .modal-select {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid var(--primary);
            border-radius: 15px;
            color: white;
            margin: 20px 0;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-modal-confirm {
            flex: 1;
            background: var(--primary);
            color: var(--dark);
            border: none;
            padding: 15px;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-modal-cancel {
            flex: 1;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 15px;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-modal-cancel:hover {
            background: rgba(255, 68, 68, 0.2);
            border-color: #ff4444;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .puntos-card {
                flex-direction: column;
                text-align: center;
            }
            
            .fecha-registro {
                text-align: center;
            }
            
            .premios-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header class="modern-header">
    <div class="logo">
        <i class="fas fa-recycle"></i> ECO PUNTOS <span style="color: var(--primary);">CUSCO</span>
    </div>
    <div class="user-info">
        <span class="user-name">
            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($u['nombre'] . ' ' . ($u['apellido'] ?? '')); ?>
        </span>
        <a href="salir_perfil.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Salir
        </a>
    </div>
</header>

<main class="main-container">
    <!-- Tarjeta de bienvenida -->
    <div class="welcome-card">
        <h1>¡Hola, <span><?php echo htmlspecialchars($u['nombre']); ?></span>!</h1>
        <p>Cusco brilla gracias a tu esfuerzo. Sigue reciclando y acumulando puntos.</p>
    </div>

    <!-- Tarjeta de puntos - ESTILO MEJORADO -->
    <div class="puntos-card">
        <div class="puntos-info">
            <h3>Tus Eco-Puntos</h3>
            <div class="puntos-value"><?php echo number_format($u['puntos_accumulados']); ?> <small>pts</small></div>
        </div>
        <div class="fecha-registro">
            <p>Miembro desde</p>
            <div class="fecha-value"><?php echo date('d/m/Y', strtotime($u['fecha_registro'])); ?></div>
        </div>
    </div>

    <!-- SECCIÓN DE PREMIOS - EXACTAMENTE COMO LA IMAGEN -->
    <section class="premios-section">
        <h2>
            <i class="fas fa-gift"></i> Premios Disponibles
        </h2>

        <div class="premios-grid">
            <?php
            $premios = mysqli_query($conn, "SELECT * FROM premios WHERE stock > 0 ORDER BY puntos ASC");
            
            while($p = mysqli_fetch_assoc($premios)):
                $puede_canjear = ($u['puntos_accumulados'] >= $p['puntos']);
                $faltan = $p['puntos'] - $u['puntos_accumulados'];
            ?>
            <div class="premio-card">
                <!-- Puntos del premio (grande, como en la imagen) -->
                <div class="premio-puntos">
                    <?php echo $p['puntos']; ?> <small>pts</small>
                </div>
                
                <!-- Nombre del premio -->
                <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
                
                <!-- Descripción -->
                <p><?php echo htmlspecialchars($p['descripcion'] ?? 'Premio exclusivo Eco Puntos Cusco'); ?></p>
                
                <!-- Stock -->
                <div class="premio-stock">
                    <i class="fas fa-box"></i> Stock: <?php echo $p['stock']; ?>
                </div>
                
                <!-- Botón Canjear o mensaje de puntos insuficientes -->
                <?php if($puede_canjear): ?>
                    <button class="btn-canjear" onclick="abrirModalCanje(<?php echo $p['id_premio']; ?>, '<?php echo $p['nombre']; ?>', <?php echo $p['puntos']; ?>)">
                        <i class="fas fa-exchange-alt"></i> Canjear →
                    </button>
                <?php else: ?>
                    <div class="puntos-insuficientes">
                        <i class="fas fa-lock"></i> Faltan <?php echo $faltan; ?> pts
                    </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<!-- MODAL PARA CANJE -->
<div class="modal" id="modalCanje">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-gift"></i>
        </div>
        <h2>Confirmar Canje</h2>
        <div class="modal-premio-detalle" id="modalPremioDetalle">
            <h3 id="modalPremioNombre">-</h3>
            <div class="puntos" id="modalPremioPuntos">0 pts</div>
        </div>
        <p>Selecciona la estación para recoger tu premio:</p>
        
        <select class="modal-select" id="estacionCanje">
            <option value="">-- Selecciona una estación --</option>
            <?php
            $estaciones = mysqli_query($conn, "SELECT * FROM estaciones WHERE estado='activo'");
            while($e = mysqli_fetch_assoc($estaciones)) {
                echo "<option value='" . $e['id_estacion'] . "'>" . $e['nombre_estacion'] . " - " . $e['distrito'] . "</option>";
            }
            ?>
        </select>
        
        <div class="modal-buttons">
            <button class="btn-modal-confirm" onclick="confirmarCanje()">
                <i class="fas fa-check-circle"></i> Confirmar
            </button>
            <button class="btn-modal-cancel" onclick="cerrarModal()">
                <i class="fas fa-times-circle"></i> Cancelar
            </button>
        </div>
    </div>
</div>

<script>
// Variables para el modal
let premioSeleccionado = {
    id: null,
    nombre: '',
    puntos: 0
};

// Abrir modal
function abrirModalCanje(id, nombre, puntos) {
    premioSeleccionado = { id, nombre, puntos };
    document.getElementById('modalPremioNombre').innerText = nombre;
    document.getElementById('modalPremioPuntos').innerText = puntos + ' pts';
    document.getElementById('modalCanje').classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Cerrar modal
function cerrarModal() {
    document.getElementById('modalCanje').classList.remove('active');
    document.body.style.overflow = 'auto';
    premioSeleccionado = { id: null, nombre: '', puntos: 0 };
}

// Confirmar canje
function confirmarCanje() {
    const estacionId = document.getElementById('estacionCanje').value;
    
    if (!estacionId) {
        alert('⚠️ Selecciona una estación');
        return;
    }
    
    if (!premioSeleccionado.id) {
        alert('❌ Error: Premio no válido');
        cerrarModal();
        return;
    }

    fetch('procesar_canje.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            id_premio: premioSeleccionado.id,
            id_estacion: parseInt(estacionId),
            puntos: premioSeleccionado.puntos
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            alert(`✅ ¡CANJE EXITOSO!\n\nCódigo de entrega: ${data.data.codigo_entrega}\n\nPresenta este código en la estación para recoger tu premio.`);
            location.reload();
        } else {
            alert('❌ ' + data.message);
        }
    })
    .catch(() => alert('❌ Error de conexión'))
    .finally(() => cerrarModal());
}

// Cerrar modal al hacer click fuera
window.addEventListener('click', function(event) {
    const modal = document.getElementById('modalCanje');
    if (event.target === modal) {
        cerrarModal();
    }
});
</script>

</body>
</html>