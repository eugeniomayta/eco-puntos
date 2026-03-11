<?php 
session_start();
if(isset($_SESSION['admin_id'])) { 
    header("Location: operador.php");
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo | Eco Puntos Cusco</title>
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
            --accent: #00d4ff;
            --dark: #0f172a;
            --dark-soft: #1e293b;
            --light: #f8fafc;
            --error: #ff4444;
            --success: #00ff88;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(15,23,42,0.9)),
                        url('https://images.unsplash.com/photo-1526392060635-9d6019884377?auto=format&fit=crop&q=80&w=1600');
            background-size: cover;
            background-position: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 2px solid rgba(0, 255, 136, 0.2);
            border-radius: 40px;
            padding: 50px 40px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            border: 3px solid white;
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.5);
        }

        .logo-icon i {
            font-size: 3rem;
            color: var(--dark);
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            color: white;
            font-weight: 900;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        h2 span {
            color: var(--primary);
        }

        .subtitle {
            color: rgba(255, 255, 255, 0.7);
            text-align: center;
            margin-bottom: 35px;
            font-size: 0.95rem;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.2rem;
            z-index: 2;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 16px 16px 50px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 25px rgba(0, 255, 136, 0.3);
        }

        .input-wrapper input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            border-radius: 30px;
            color: var(--dark);
            font-weight: 800;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 30px 0 20px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 255, 136, 0.4);
        }

        .btn-login i {
            transition: transform 0.3s;
        }

        .btn-login:hover i {
            transform: translateX(5px);
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .back-link i {
            transition: transform 0.3s;
        }

        .back-link:hover i {
            transform: translateX(-5px);
        }

        .error-message {
            background: rgba(255, 68, 68, 0.2);
            border: 2px solid var(--error);
            border-radius: 15px;
            padding: 12px 20px;
            margin-bottom: 20px;
            color: #ff8888;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-message i {
            color: var(--error);
            font-size: 1.2rem;
        }

        .success-message {
            background: rgba(0, 255, 136, 0.2);
            border: 2px solid var(--success);
            border-radius: 15px;
            padding: 12px 20px;
            margin-bottom: 20px;
            color: var(--success);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 35px 25px;
            }

            h2 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div class="logo-icon">
            <i class="fas fa-leaf"></i>
        </div>
        
        <h2>ECO PUNTOS <span>CUSCO</span></h2>
        <p class="subtitle">Panel de Gestión Administrativa</p>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php 
                    if($_GET['error'] == 'credenciales') echo "Correo o contraseña incorrectos";
                    else if($_GET['error'] == 'correo') echo "Formato de correo no válido";
                    else if($_GET['error'] == 'sesion') echo "Debes iniciar sesión primero";
                ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['success']) && $_GET['success'] == 'registro'): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                Usuario registrado exitosamente. ¡Bienvenido!
            </div>
        <?php endif; ?>
        
        <form action="auth.php" method="POST">
            <div class="input-group">
                <label><i class="fas fa-envelope"></i> CORREO ELECTRÓNICO</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="correo" placeholder="admin@ecopuntos.com" required autocomplete="off">
                </div>
            </div>

            <div class="input-group">
                <label><i class="fas fa-lock"></i> CONTRASEÑA</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                INICIAR SESIÓN <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <a href="index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Regresar al Inicio
        </a>
    </div>
</div>

</body>
</html>