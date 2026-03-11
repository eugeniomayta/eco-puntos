<?php
session_start();
include_once(__DIR__ . '/config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Estación | Eco-Puntos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --primary: #00ff88;
            --secondary: #00d4ff;
            --dark-glass: rgba(15, 23, 42, 0.75);
            --white-glass: rgba(255, 255, 255, 0.1);
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            height: 100%;
            color: white;
            overflow-x: hidden;
        }

        body {
            background: url('https://images.unsplash.com/photo-1526392060635-9d6019884377?q=80&w=1600') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle, rgba(0,0,0,0) 0%, rgba(0,0,0,0.6) 100%);
            z-index: -1;
        }

        header {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(15px);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo { font-family: 'Montserrat', sans-serif; font-weight: 900; font-size: 1.4rem; letter-spacing: -1px; }
        .logo span { color: var(--primary); }

        nav { display: flex; gap: 20px; align-items: center; }
        .user-info { font-weight: 600; font-size: 0.9rem; color: var(--secondary); }
        
        .nav-btn {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-portal { background: var(--white-glass); color: white; border: 1px solid rgba(255,255,255,0.2); }
        .btn-dashboard { background: rgba(0, 255, 136, 0.2); color: var(--primary); border: 1px solid var(--primary); }
        .btn-logout { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .nav-btn:hover { transform: translateY(-2px); filter: brightness(1.2); }

        main {
            padding: 40px 5%;
            display: flex;
            justify-content: center;
            max-width: 1400px;
            margin: auto;
        }

        .glass-card {
            background: var(--dark-glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 35px;
            border: 1px solid rgba(255,255,255,0.1);
            width: 100%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            transition: 0.4s;
        }

        .glass-card:hover { border-color: var(--primary); }

        h3 { 
            font-family: 'Montserrat', sans-serif; 
            font-size: 1.6rem; 
            margin-bottom: 25px; 
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        h3 i {
            color: var(--primary);
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 25px;
        }

        .deposito-table {
            width: 100%;
            border-collapse: collapse;
        }

        .deposito-table td {
            padding: 10px 10px;
            vertical-align: top;
        }

        .form-group { 
            text-align: left; 
        }
        
        label { 
            display: block; 
            font-size: 0.7rem; 
            text-transform: uppercase; 
            font-weight: 700; 
            color: var(--primary); 
            margin-bottom: 5px; 
            letter-spacing: 1px; 
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        input:focus, select:focus { 
            outline: none; 
            border-color: var(--primary); 
            background: rgba(255, 255, 255, 0.1); 
        }
        
        select option { 
            background: #1e293b; 
            color: white; 
        }

        .dni-wrapper {
            position: relative;
        }

        .dni-wrapper input {
            padding-right: 40px;
        }

        .dni-wrapper i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .dni-wrapper i:hover {
            color: var(--secondary);
            transform: translateY(-50%) scale(1.1);
        }

        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translateY(-50%) rotate(0deg); }
            100% { transform: translateY(-50%) rotate(360deg); }
        }

        .btn-action {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-weight: 800;
            font-size: 1rem;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            white-space: nowrap;
        }

        .btn-dep { 
            background: var(--primary); 
            color: #0f172a; 
        }
        
        .btn-action:hover { 
            transform: scale(1.02); 
            filter: brightness(1.1); 
        }

        .mensaje {
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mensaje.success {
            background: rgba(0, 255, 136, 0.2);
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .mensaje.error {
            background: rgba(255, 68, 68, 0.2);
            border: 1px solid #ff4444;
            color: #ff8888;
        }

        .mensaje.warning {
            background: rgba(255, 187, 51, 0.2);
            border: 1px solid #ffbb33;
            color: #ffdd88;
        }

        .info-ayuda {
            text-align: center;
            margin-top: 15px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 15px;
        }

        .info-ayuda i {
            color: var(--primary);
            margin-right: 5px;
        }

        @media (max-width: 1200px) {
            .deposito-table, .deposito-table tbody, .deposito-table tr, .deposito-table td {
                display: block;
            }
            
            .deposito-table tr {
                margin-bottom: 20px;
                padding: 15px;
                background: rgba(255, 255, 255, 0.02);
                border-radius: 15px;
            }
            
            .deposito-table td {
                padding: 8px 0;
            }
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<header>
    <div class="logo">ECO-PUNTOS <span>ESTACIÓN</span></div>
    <nav>
        <span class="user-info"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['admin_nombre']; ?></span>
        <a href="index.php" class="nav-btn btn-portal">Portal</a>
        <a href="dashboard.php" class="nav-btn btn-dashboard"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="logout.php" class="nav-btn btn-logout">Cerrar Sesión</a>
    </nav>
</header>

<main>
    <div class="glass-card animate__animated animate__fadeInUp">
        <h3>
            <i class="fas fa-recycle"></i>
            Registrar Ciudadano / Depósito
        </h3>

        <div id="mensaje-container"></div>

        <form action="deposito.php" method="POST" id="formDeposito">
            <div class="table-container">
                <table class="deposito-table">
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <label><i class="fas fa-id-card"></i> DNI <span style="color: var(--primary);">*</span></label>
                                    <div class="dni-wrapper">
                                        <input type="text" 
                                               name="dni" 
                                               id="dni"
                                               maxlength="8" 
                                               pattern="\d*" 
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                                               placeholder="12345678" 
                                               required>
                                        <i class="fas fa-search" id="buscarDni" title="Buscando"></i>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Nombres <span style="color: var(--primary);">*</span></label>
                                    <input type="text" 
                                           name="nombre" 
                                           id="nombres"
                                           pattern="[A-Za-zÁéíóúÁÉÍÓÚñÑ ]+" 
                                           oninput="this.value = this.value.replace(/[^A-Za-zÁéíóúÁÉÍÓÚñÑ ]/g, '')" 
                                           placeholder="Nombres" 
                                           required>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <label><i class="fas fa-user"></i> Apellidos <span style="color: var(--primary);">*</span></label>
                                    <input type="text" 
                                           name="apellido" 
                                           id="apellidos"
                                           pattern="[A-Za-zÁéíóúÁÉÍÓÚñÑ ]+" 
                                           oninput="this.value = this.value.replace(/[^A-Za-zÁéíóúÁÉÍÓÚñÑ ]/g, '')" 
                                           placeholder="Apellidos" 
                                           required>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <label><i class="fas fa-trash-alt"></i> Material</label>
                                    <select name="id_material" id="material">
                                        <option value="">-- Opcional (solo para depositar) --</option>
                                        <?php
                                        $mats = mysqli_query($conn, "SELECT * FROM materiales");
                                        if ($mats && mysqli_num_rows($mats) > 0) {
                                            while($m = mysqli_fetch_assoc($mats)) {
                                                $unidad = $m['unidad_medida'];
                                                echo "<option value='{$m['id_material']}' data-unidad='{$unidad}'>{$m['descripcion']} ({$unidad})</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <label><i class="fas fa-weight"></i> Cantidad</label>
                                    <input type="number" 
                                           name="cantidad" 
                                           id="cantidad"
                                           step="0.01" 
                                           min="0.01" 
                                           placeholder="0.00 (opcional)">
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <label><i class="fas fa-map-marker-alt"></i> Estación</label>
                                    <select name="id_estacion" id="estacion">
                                        <option value="">-- Opcional (solo para depositar) --</option>
                                        <?php
                                        $estaciones = mysqli_query($conn, "SELECT * FROM estaciones WHERE estado='activo'");
                                        if ($estaciones && mysqli_num_rows($estaciones) > 0) {
                                            while($e = mysqli_fetch_assoc($estaciones)) {
                                                echo "<option value='{$e['id_estacion']}'>{$e['nombre_estacion']} - {$e['distrito']}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn-action btn-dep">
                <i class="fas fa-plus-circle"></i> PROCESAR
            </button>
        </form>
        
        <div class="info-ayuda">
            <i class="fas fa-info-circle"></i> 
            <strong>DNI nuevo:</strong> Solo registra ciudadano | 
            <strong>DNI existente:</strong> Procesa depósito (requiere material, cantidad y estación)
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dniInput = document.getElementById('dni');
    const nombresInput = document.getElementById('nombres');
    const apellidosInput = document.getElementById('apellidos');
    const buscarBtn = document.getElementById('buscarDni');
    const form = document.getElementById('formDeposito');
    const mensajeContainer = document.getElementById('mensaje-container');

    window.mostrarMensaje = function(tipo, texto) {
        if (!mensajeContainer) return;
        
        mensajeContainer.innerHTML = `
            <div class="mensaje ${tipo}">
                <i class="fas ${tipo === 'success' ? 'fa-check-circle' : tipo === 'error' ? 'fa-exclamation-circle' : 'fa-exclamation-triangle'}"></i>
                ${texto}
            </div>
        `;

        setTimeout(() => {
            if (mensajeContainer) {
                mensajeContainer.innerHTML = '';
            }
        }, 5000);
    }

    async function consultarReniec() {
        const dni = dniInput.value.trim();

        if (dni.length !== 8 || !/^\d+$/.test(dni)) {
            window.mostrarMensaje('warning', '⚠️ Ingresa un DNI válido de 8 dígitos');
            return;
        }

        buscarBtn.className = 'fas fa-spinner';

        try {
            const response = await fetch(`api/consultar_dni.php?dni=${dni}`);
            const data = await response.json();

            if (data.success) {
                nombresInput.value = data.nombres;
                apellidosInput.value = data.apellidos;
                window.mostrarMensaje('success', '✅ Datos cargados');
            } else {
                nombresInput.value = '';
                apellidosInput.value = '';
                window.mostrarMensaje('error', '❌ ' + (data.error || 'DNI no encontrado'));
            }
        } catch (error) {
            console.error('Error:', error);
            window.mostrarMensaje('error', '❌ Error al conectar con el servidor');
        } finally {
            buscarBtn.className = 'fas fa-search';
        }
    }

    buscarBtn.addEventListener('click', consultarReniec);
    dniInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            consultarReniec();
        }
    });
    dniInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Cambiar placeholder según material
    document.getElementById('material').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const unidad = selected.dataset.unidad || 'unidad';
        document.getElementById('cantidad').placeholder = `0.00 (${unidad})`;
    });

    // Verificar parámetros en la URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('status')) {
        if (urlParams.get('status') === 'success') {
            window.mostrarMensaje('success', '✅ ¡Depósito registrado! Puntos ganados: ' + urlParams.get('pts'));
        } 
        else if (urlParams.get('status') === 'success_registro') {
            window.mostrarMensaje('success', '✅ ¡Nuevo ciudadano registrado! ' + decodeURIComponent(urlParams.get('nombre')));
        }
        else if (urlParams.get('status') === 'error') {
            window.mostrarMensaje('error', '❌ ' + decodeURIComponent(urlParams.get('msg')));
        }
        
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
</script>

</body>
</html>