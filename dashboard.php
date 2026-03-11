<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
include_once(__DIR__ . '/config/db.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Eco Puntos Cusco</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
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
            background-color: var(--dark);
            color: var(--light);
            min-height: 100vh;
            position: relative;
        }

        .bg-slideshow {
            position: fixed;
            inset: 0;
            z-index: -3;
        }

        .slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            animation: slideshow 30s infinite;
        }

        .slide:nth-child(1) { 
            background-image: url('https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 0s;
        }
        .slide:nth-child(2) { 
            background-image: url('https://images.unsplash.com/photo-1605600659908-0ef719419d41?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 6s;
        }
        .slide:nth-child(3) { 
            background-image: url('https://images.unsplash.com/photo-1583947215259-38e31be8751f?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 12s;
        }
        .slide:nth-child(4) { 
            background-image: url('https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 18s;
        }
        .slide:nth-child(5) { 
            background-image: url('https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 24s;
        }

        @keyframes slideshow {
            0% { opacity: 0; }
            5% { opacity: 1; }
            20% { opacity: 1; }
            25% { opacity: 0; }
            100% { opacity: 0; }
        }

        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, 
                rgba(15, 23, 42, 0.85) 0%,
                rgba(15, 23, 42, 0.7) 100%);
            z-index: -2;
        }

        .modern-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 15px 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            z-index: 100;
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
            box-shadow: 0 10px 20px rgba(0, 255, 136, 0.3);
        }

        .btn-danger-nav {
            background: rgba(255, 68, 68, 0.2);
            border: 1px solid var(--danger);
            color: var(--danger);
        }

        .btn-danger-nav:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-3px);
        }

        .dashboard-main {
            padding: 120px 4% 60px 4%;
            min-height: 100vh;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            transition: width 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 255, 136, 0.2);
        }

        .stat-card:hover::before {
            width: 8px;
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            background: rgba(0, 255, 136, 0.15);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--primary);
        }

        .stat-content h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-content p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table-section {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 40px;
            margin-top: 40px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .section-header h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header h3 i {
            color: var(--primary);
        }

        .badge-total {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            border: 1px solid var(--border);
        }

        .table-responsive {
            overflow-x: auto;
            border-radius: 20px;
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
            padding: 18px 15px;
            border-bottom: 1px solid var(--border);
            color: rgba(255, 255, 255, 0.9);
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .badge-puntos {
            background: var(--primary);
            color: var(--dark);
            padding: 5px 15px;
            border-radius: 30px;
            font-weight: 700;
            display: inline-block;
            font-size: 0.95rem;
        }

        .btn-ver-detalle {
            background: rgba(0, 212, 255, 0.2);
            color: var(--accent);
            border: 1px solid var(--accent);
            padding: 8px 16px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            margin-right: 8px;
        }

        .btn-ver-detalle:hover {
            background: var(--accent);
            color: var(--dark);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.4);
        }

        .btn-canjear {
            background: rgba(255, 215, 0, 0.2);
            color: var(--gold);
            border: 1px solid var(--gold);
            padding: 8px 16px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-canjear:hover {
            background: var(--gold);
            color: var(--dark);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }

        .btn-canjear:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* ===== MODAL DE CANJE ===== */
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
            border: 2px solid var(--gold);
            border-radius: 40px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            animation: modalFadeIn 0.3s;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-icon {
            font-size: 4rem;
            color: var(--gold);
            margin-bottom: 20px;
        }

        .modal-content h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2rem;
            color: var(--gold);
            margin-bottom: 15px;
        }

        .modal-puntos {
            background: rgba(255, 215, 0, 0.15);
            border: 2px solid var(--gold);
            border-radius: 50px;
            padding: 15px;
            margin: 20px 0;
            font-size: 2rem;
            font-weight: 900;
            color: var(--gold);
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-modal-confirm {
            background: var(--gold);
            color: var(--dark);
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }

        .btn-modal-confirm:hover {
            background: white;
            transform: scale(1.05);
        }

        .btn-modal-cancel {
            background: transparent;
            border: 2px solid var(--border);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }

        .btn-modal-cancel:hover {
            background: var(--danger);
            border-color: var(--danger);
        }

        .modern-footer {
            text-align: center;
            padding: 20px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-top: 1px solid var(--border);
            font-size: 0.9rem;
            margin-top: 40px;
        }

        @media (max-width: 992px) {
            .modern-header {
                flex-direction: column;
                gap: 15px;
                padding: 15px 4%;
            }

            .user-info {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-section {
                padding: 20px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }

            th, td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }

            .modal-content {
                padding: 30px 20px;
            }

            .modal-content h2 {
                font-size: 1.5rem;
            }

            .modal-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="bg-slideshow">
    <div class="slide"></div>
    <div class="slide"></div>
    <div class="slide"></div>
    <div class="slide"></div>
    <div class="slide"></div>
</div>

<header class="modern-header">
    <div class="logo">
        <i class="fas fa-chart-line"></i> ECO PUNTOS <span style="color: var(--primary);">CUSCO</span>
    </div>
    <div class="user-info">
        <span class="user-name">
            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?>
        </span>
        <div class="nav-buttons">
            <a href="operador.php" class="nav-btn btn-primary-nav">
                <i class="fas fa-plus-circle"></i> Operador
            </a>
            <a href="logout.php" class="nav-btn btn-danger-nav">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </div>
</header>

<main class="dashboard-main">
    <div class="dashboard-container">

        <div class="stats-grid">
            <?php
            $u_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM usuarios"))['total'];
            $p_sum = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(puntos_accumulados) as total FROM usuarios"))['total'] ?? 0;
            $d_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM depositos"))['total'];
            $e_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM estaciones WHERE estado='activo'"))['total'];
            ?>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($u_count); ?></h3>
                    <p>Ciudadanos Registrados</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($p_sum); ?></h3>
                    <p>Puntos Totales</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($d_count); ?></h3>
                    <p>Depósitos Realizados</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo number_format($e_count); ?></h3>
                    <p>Estaciones Activas</p>
                </div>
            </div>
        </div>

        <div class="table-section">
            <div class="section-header">
                <h3>
                    <i class="fas fa-users"></i>
                    Ciudadanos Registrados
                </h3>
                <span class="badge-total">
                    <i class="fas fa-sort-amount-down"></i> Ordenados por puntos
                </span>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre Completo</th>
                            <th>DNI</th>
                            <th style="text-align: right;">Puntos</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM usuarios ORDER BY puntos_accumulados DESC");
                        
                        if ($res && mysqli_num_rows($res) > 0) {
                            while($u = mysqli_fetch_assoc($res)) {
                                $nombre_completo = $u['nombre'] . ' ' . ($u['apellido'] ?? '');
                                $puntos = $u['puntos_accumulados'];
                                $disabled = ($puntos < 100) ? 'disabled' : '';
                                $btn_text = ($puntos < 100) ? 'Mínimo 100 pts' : 'Canjear';
                                $btn_icon = ($puntos < 100) ? 'fa-lock' : 'fa-gift';
                                
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($nombre_completo) . "</td>";
                                echo "<td>" . htmlspecialchars($u['dni']) . "</td>";
                                echo "<td style='text-align: right;'><span class='badge-puntos'>" . number_format($puntos) . " pts</span></td>";
                                echo "<td style='text-align: center;'>";
                                echo "<a href='ver_detalle.php?id=" . $u['id_usuario'] . "' class='btn-ver-detalle'>";
                                echo "<i class='fas fa-eye'></i> Ver Detalle";
                                echo "</a>";
                                echo "<button class='btn-canjear' onclick='abrirModalCanje(\"" . htmlspecialchars($nombre_completo) . "\", " . $puntos . ", " . $u['id_usuario'] . ")' " . $disabled . ">";
                                echo "<i class='fas " . $btn_icon . "'></i> " . $btn_text;
                                echo "</button>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align: center; padding: 40px;'>";
                            echo "No hay ciudadanos registrados aún.";
                            echo "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- MODAL DE CANJE -->
<div class="modal" id="modalCanje">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-gift"></i>
        </div>
        <h2>Confirmar Canje</h2>
        <p id="modalCiudadano">Ciudadano: <strong></strong></p>
        <p>Puntos disponibles:</p>
        <div class="modal-puntos" id="modalPuntosCanje">0 pts</div>
        <p>Selecciona la estación para el canje:</p>
        
        <select id="estacionCanje" style="width: 100%; padding: 15px; margin: 15px 0; background: rgba(255,255,255,0.1); border: 1px solid var(--gold); border-radius: 30px; color: white;">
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
                <i class="fas fa-check-circle"></i> Confirmar Canje
            </button>
            <button class="btn-modal-cancel" onclick="cerrarModal()">
                <i class="fas fa-times-circle"></i> Cancelar
            </button>
        </div>
    </div>
</div>

<footer class="modern-footer">
    © 2026 Eco Puntos Cusco derechos reservados
</footer>

<script>
    let usuarioSeleccionado = null;
    let puntosSeleccionados = 0;

    function abrirModalCanje(nombre, puntos, idUsuario) {
        usuarioSeleccionado = idUsuario;
        puntosSeleccionados = puntos;
        
        document.getElementById('modalCiudadano').innerHTML = 'Ciudadano: <strong>' + nombre + '</strong>';
        document.getElementById('modalPuntosCanje').innerHTML = puntos + ' pts';
        document.getElementById('modalCanje').classList.add('active');
    }

    function cerrarModal() {
        document.getElementById('modalCanje').classList.remove('active');
        usuarioSeleccionado = null;
        puntosSeleccionados = 0;
    }

    function confirmarCanje() {
        const estacionId = document.getElementById('estacionCanje').value;
        
        if (!estacionId) {
            alert('Por favor selecciona una estación');
            return;
        }

        if (!usuarioSeleccionado) {
            alert('Error: Usuario no válido');
            cerrarModal();
            return;
        }

        // Aquí iría la lógica para procesar el canje
        alert('✅ Canje registrado exitosamente\nCiudadano ID: ' + usuarioSeleccionado + '\nPuntos: ' + puntosSeleccionados + '\nEstación ID: ' + estacionId);
        
        cerrarModal();
    }

    window.addEventListener('click', function(event) {
        const modal = document.getElementById('modalCanje');
        if (event.target === modal) {
            cerrarModal();
        }
    });
</script>

</body>
</html>