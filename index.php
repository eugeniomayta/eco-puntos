<?php
session_start();
include_once(__DIR__ . '/config/db.php');

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
<style>
<?php
$css_content = file_get_contents(__DIR__ . '/css/style.css');
if ($css_content) {
    echo $css_content;
} else {
    echo "/* Error al cargar CSS */";
}
?>
/* ===== ESTILOS ADICIONALES PARA EL MODAL DE LOGIN ===== */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
    z-index: 2000;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: rgba(15, 23, 42, 0.95);
    backdrop-filter: blur(20px);
    border: 2px solid var(--warning, #ffaa00);
    border-radius: 40px;
    padding: 40px;
    max-width: 400px;
    width: 90%;
    text-align: center;
    animation: modalFade 0.3s ease;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
}

@keyframes modalFade {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-icon {
    font-size: 4rem;
    color: var(--warning, #ffaa00);
    margin-bottom: 20px;
}

.modal-content h2 {
    font-family: 'Montserrat', sans-serif;
    font-size: 2rem;
    color: var(--warning, #ffaa00);
    margin-bottom: 15px;
}

.modal-content p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 25px;
    font-size: 1.1rem;
    line-height: 1.5;
}

.modal-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 20px;
}

.btn-modal-confirm {
    background: var(--warning, #ffaa00);
    color: var(--dark);
    border: none;
    padding: 15px 25px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    flex: 1;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-modal-confirm:hover {
    background: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(255, 170, 0, 0.4);
}

.btn-modal-cancel {
    background: transparent;
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 15px 25px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s;
    flex: 1;
}

.btn-modal-cancel:hover {
    background: rgba(255, 68, 68, 0.2);
    border-color: #ff4444;
    color: #ff4444;
    transform: translateY(-3px);
}

@media (max-width: 768px) {
    .modal-content {
        padding: 30px 20px;
    }
    
    .modal-buttons {
        flex-direction: column;
    }
    
    .modal-content h2 {
        font-size: 1.5rem;
    }
}
</style>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco Puntos Cusco | Municipalidad del Cusco</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #00ff88;
            --primary-dark: #00cc66;
            --secondary: #00d4ff;
            --accent: #facc15;
            --dark: #0f172a;
            --dark-soft: #1e293b;
            --light: #f8fafc;
            --white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.15);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            --shadow-hover: 0 20px 40px rgba(0, 255, 136, 0.2);
            --gold: #D4AF37;
            --danger: #ff4444;
            --warning: #ffaa00;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .modern-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.95);
            border-bottom: 1px solid rgba(0, 255, 136, 0.2);
            transition: all 0.4s ease;
        }

        .modern-header.scrolled {
            padding: 10px 5%;
            background: var(--dark);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: rotate(45deg);
            transition: transform 0.3s;
        }

        .logo-icon i {
            font-size: 1.8rem;
            color: var(--dark);
            transform: rotate(-45deg);
        }

        .logo-container:hover .logo-icon {
            transform: rotate(90deg);
        }

        .logo-text {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            letter-spacing: -1px;
        }

        .logo-text span {
            color: var(--primary);
            margin-left: 5px;
        }

        .modern-nav {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .modern-nav a {
            color: var(--light);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s;
            position: relative;
        }

        .modern-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        .modern-nav a:hover::after,
        .modern-nav a.active::after {
            width: 100%;
        }

        .modern-nav a:hover {
            color: var(--primary);
        }

        .nav-cta {
            background: var(--primary);
            color: var(--dark) !important;
            padding: 10px 22px !important;
            border-radius: 30px;
            font-weight: 700 !important;
        }

        .nav-cta:hover {
            background: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 255, 136, 0.3);
        }

        .nav-cta::after {
            display: none;
        }

        .menu-toggle {
            display: none;
            font-size: 1.8rem;
            color: var(--primary);
            cursor: pointer;
        }

        .hero-cinematic {
            height: 100vh;
            min-height: 700px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        .hero-bg-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        .hero-video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(0,0,0,0.4) 0%, rgba(15,23,42,0.85) 100%);
            z-index: -1;
        }

        .hero-content {
            max-width: 900px;
            padding: 0 20px;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(0, 255, 136, 0.2);
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 2px;
            margin-bottom: 25px;
            backdrop-filter: blur(5px);
        }

        .hero-title {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2.5rem, 8vw, 5.5rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero-title span {
            color: var(--primary);
            display: inline-block;
            animation: glow 3s infinite;
        }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 20px rgba(0, 255, 136, 0.5); }
            50% { text-shadow: 0 0 40px rgba(0, 255, 136, 0.8); }
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 35px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary,
        .btn-outline {
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.4s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
            border: 2px solid transparent;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--dark);
        }

        .btn-primary:hover {
            background: var(--white);
            transform: translateY(-5px);
            box-shadow: 0 20px 30px rgba(0, 255, 136, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--white);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--dark);
            transform: translateY(-5px);
        }

        .hero-stats {
            position: absolute;
            bottom: 100px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 60px;
            z-index: 2;
        }

        .stat-badge {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            padding: 10px 25px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.9rem;
        }

        .stat-number {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.2rem;
            margin-right: 5px;
        }

        .hero-scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            animation: bounce 2s infinite;
            z-index: 2;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }

        .frases-cusco {
            background: var(--dark-soft);
            padding: 15px 0;
            border-top: 1px solid var(--primary);
            border-bottom: 1px solid var(--primary);
            overflow: hidden;
        }

        .marquee {
            overflow: hidden;
        }

        .marquee-content {
            display: flex;
            animation: scroll 30s linear infinite;
            white-space: nowrap;
        }

        .marquee-content span {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            padding: 0 30px;
            color: var(--primary);
            letter-spacing: 2px;
        }

        .marquee-content span::before {
            content: '🌿';
            margin-right: 15px;
        }

        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 5%;
        }

        section {
            padding: 100px 0;
            position: relative;
        }

        .section-header-centered {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-subtitle {
            display: inline-block;
            background: rgba(0, 255, 136, 0.1);
            color: var(--primary);
            padding: 6px 18px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 1px;
            margin-bottom: 15px;
            border: 1px solid rgba(0, 255, 136, 0.3);
        }

        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            margin-bottom: 15px;
        }

        .section-title span {
            color: var(--primary);
        }

        .section-description {
            color: rgba(255, 255, 255, 0.7);
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.1rem;
        }

        .premios-grid-moderno {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .premio-card-moderno {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            position: relative;
        }

        .premio-card-moderno:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary);
        }

        .premio-image {
            position: relative;
            height: 220px;
            overflow: hidden;
        }

        .premio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .premio-card-moderno:hover .premio-image img {
            transform: scale(1.1);
        }

        .premio-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary);
            color: var(--dark);
            font-weight: 800;
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 0.9rem;
            box-shadow: 0 5px 10px rgba(0,0,0,0.3);
            z-index: 2;
        }

        .premio-content {
            padding: 25px;
        }

        .premio-content h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--white);
        }

        .premio-content p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .premio-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .premio-stock {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
        }

        .premio-stock i {
            color: var(--primary);
            margin-right: 5px;
        }

        .btn-canjear-mini {
            background: transparent;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 30px;
            border: 1px solid var(--primary);
            transition: all 0.3s;
            font-size: 0.9rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-canjear-mini:hover {
            background: var(--primary);
            color: var(--dark);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
        }

        .btn-canjear-mini i {
            transition: transform 0.3s;
        }

        .btn-canjear-mini:hover i {
            transform: translateX(5px);
        }

        .experiencia-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .exp-item {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s;
        }

        .exp-item:hover {
            background: rgba(0, 255, 136, 0.1);
            border-color: var(--primary);
            transform: scale(1.05);
        }

        .exp-icon {
            width: 80px;
            height: 80px;
            background: rgba(0, 255, 136, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 2px solid var(--primary);
        }

        .exp-icon i {
            font-size: 2.5rem;
            color: var(--primary);
        }

        .exp-item h4 {
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .exp-item p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .estaciones-grid-moderno {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .estacion-card-horizontal {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.4s;
        }

        .estacion-card-horizontal:hover {
            border-color: var(--secondary);
            background: rgba(0, 212, 255, 0.1);
            transform: translateX(10px);
        }

        .estacion-img {
            width: 80px;
            height: 80px;
            border-radius: 15px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .estacion-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .estacion-info h4 {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .estacion-info p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .estacion-info p i {
            color: var(--primary);
            margin-right: 5px;
        }

        .estado-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .estado-badge.activo {
            background: rgba(0, 255, 136, 0.2);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .certificaciones-section {
            background: var(--dark-soft);
        }

        .cert-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .cert-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.4s;
        }

        .cert-card:hover {
            border-color: var(--accent);
            transform: translateY(-10px);
        }

        .cert-card i {
            font-size: 3rem;
            color: var(--accent);
            margin-bottom: 15px;
        }

        .cert-card h4 {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .cert-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .cta-epica {
            position: relative;
            text-align: center;
            padding: 120px 0;
            background-image: url('https://images.unsplash.com/photo-1526392060635-9d6019884377?w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .cta-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0, 255, 136, 0.9), rgba(0, 212, 255, 0.9));
            z-index: 1;
        }

        .cta-epica .container {
            position: relative;
            z-index: 2;
        }

        .cta-epica h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 20px;
        }

        .cta-epica p {
            font-size: 1.3rem;
            color: var(--dark);
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .btn-cta-gigante {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            background: var(--dark);
            color: white;
            padding: 18px 50px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
            transition: all 0.4s;
            border: 2px solid transparent;
        }

        .btn-cta-gigante:hover {
            background: transparent;
            border-color: var(--dark);
            color: var(--dark);
            transform: scale(1.05);
        }

        .modern-footer {
            background: #0a0f1a;
            color: white;
            padding: 60px 5% 0;
        }

        .footer-main {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            margin-bottom: 50px;
        }

        .footer-logo {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .footer-logo span {
            color: var(--primary);
        }

        .footer-about p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
        }

        .footer-social {
            display: flex;
            gap: 15px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            transition: all 0.3s;
            text-decoration: none;
            font-size: 1.2rem;
        }

        .footer-social a:hover {
            background: var(--primary);
            color: var(--dark);
            transform: translateY(-5px);
        }

        .footer-links h4,
        .footer-contact h4 {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary);
            padding-left: 5px;
        }

        .footer-contact p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-contact i {
            color: var(--primary);
            width: 20px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 25px 0;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }

        @media (max-width: 992px) {
            .modern-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(15, 23, 42, 0.8);
                backdrop-filter: blur(10px);
                flex-direction: column;
                padding: 30px;
                border-bottom: 2px solid var(--primary);
            }
            
            .modern-nav.active {
                display: flex;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .hero-stats {
                flex-direction: column;
                align-items: center;
                gap: 15px;
                bottom: 50px;
            }
        }

        @media (max-width: 768px) {
            section {
                padding: 70px 0;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-primary,
            .btn-outline {
                width: 100%;
                justify-content: center;
            }
            
            .btn-cta-gigante {
                padding: 15px 30px;
                font-size: 1rem;
            }
            
            .estacion-card-horizontal {
                flex-direction: column;
                text-align: center;
            }
            
            .estacion-img {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

<!-- ===== HEADER MODERNO ===== -->
<header class="modern-header" id="header">
    <div class="logo-container">
        <div class="logo-icon">
            <i class="fas fa-leaf"></i>
        </div>
        <div class="logo-text">ECO PUNTOS <span>CUSCO</span></div>
    </div>
    
    <nav class="modern-nav">
        <a href="#inicio" class="active">Inicio</a>
        <a href="#premios">Premios</a>
        <a href="#estaciones">Estaciones</a>
        <a href="#experiencia">Experiencia</a>
        <a href="#contacto">Contacto</a>
        <a href="login.php" class="nav-cta">Gestor Admin</a>
    </nav>
    
    <div class="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
</header>

<!-- ===== HERO CON VIDEO ===== -->
<section class="hero-cinematic" id="inicio">
    <div class="hero-video-overlay"></div>
    <video autoplay muted loop playsinline class="hero-bg-video">
        <source src="https://player.vimeo.com/external/371575389.hd.mp4?s=236c5b5adbe9b15ad049d09195c24da2d8d11ab6&profile_id=175" type="video/mp4">
    </video>
    
    <div class="hero-content" data-aos="fade-up" data-aos-duration="1500">
        <div class="hero-badge animate__animated animate__fadeInUp">
            ECO-PUNTOS CUSCO
        </div>
        <h1 class="hero-title animate__animated animate__fadeInUp animate__delay-1s">
            ECO PUNTOS <span>CUSCO</span>
        </h1>
        <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-2s">
            Por una ciudad mas limpia y saludable. Cada residuo cuenta, cada punto suma.
        </p>
        <div class="hero-buttons animate__animated animate__fadeInUp animate__delay-3s">
            <a href="perfil.php" class="btn-primary">
                <i class="fas fa-leaf"></i> Mis Logros
            </a>
            <a href="#premios" class="btn-outline">
                Conocer Premios <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    
    <div class="hero-stats">
        <div class="stat-badge" data-aos="fade-right">
            <span class="stat-number">+15K</span> Ciudadanos
        </div>
        <div class="stat-badge" data-aos="fade-up">
            <span class="stat-number">+50K</span> kg Reciclados
        </div>
        <div class="stat-badge" data-aos="fade-left">
            <span class="stat-number">3</span> Estaciones
        </div>
    </div>
    
    <div class="hero-scroll-indicator">
        <span>Descubre más</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- ===== FRASES DINÁMICAS ===== -->
<section class="frases-cusco">
    <div class="marquee">
        <div class="marquee-content">
            <span>♻️ ECO PUNTOS CUSCO - RECICLA Y GANA ♻️</span>
            <span>🌿 POR UN CIUDAD MÁS LIMPIA 🌿</span>
            <span>🏔️ HONRA A LA PACHAMAMA 🏔️</span>
            <span>⭐ TUS RESIDUOS VALEN PUNTOS ⭐</span>
            <span>♻️ ECO PUNTOS CUSCO - RECICLA Y GANA ♻️</span>
            <span>🌿 POR UN CIUDAD MÁS LIMPIA 🌿</span>
            <span>🏔️ HONRA A LA PACHAMAMA 🏔️</span>
            <span>⭐ TUS RESIDUOS VALEN PUNTOS ⭐</span>
        </div>
    </div>
</section>

<!-- ===== PREMIOS PACHAMAMA ===== -->
<section class="premios-section" id="premios">
    <div class="container">
        <div class="section-header-centered" data-aos="fade-down">
            <span class="section-subtitle">CANJE AQUÍ</span>
            <h2 class="section-title">Premios <span>Pachamama</span></h2>
            <p class="section-description">
                Canjea tus eco-puntos por estos increíbles premios y sigue ayudando a mantener una ciudad limpia.
            </p>
        </div>

        <div class="premios-grid-moderno">
            <?php
            $premios_query = mysqli_query($conn, "SELECT * FROM premios WHERE stock > 0 LIMIT 6");
            $imagenes_premios = [
                1 => 'imag/pasaje.png',
                2 => 'imag/bolsa.png',
                3 => 'imag/cafe.png',
                4 => 'https://images.unsplash.com/photo-1509358271058-acd22cc93898?w=600',
                5 => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=600',
                6 => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600'
            ];
            
            if ($premios_query && mysqli_num_rows($premios_query) > 0):
                while($p = mysqli_fetch_assoc($premios_query)):
                    $id = $p['id_premio'];
                    $imagen = isset($imagenes_premios[$id]) ? $imagenes_premios[$id] : 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=600';
                    $puntos = $p['puntos'] ?? 0;
            ?>
            <div class="premio-card-moderno" data-aos="zoom-in-up" data-aos-delay="<?php echo $id * 50; ?>">
                <div class="premio-image">
                    <img src="<?php echo $imagen; ?>" alt="<?php echo $p['nombre']; ?>">
                    <div class="premio-badge"><?php echo $puntos; ?> pts</div>
                </div>
                <div class="premio-content">
                    <h3><?php echo $p['nombre']; ?></h3>
                    <p><?php echo $p['descripcion'] ?? 'Premio exclusivo Eco Puntos Cusco'; ?></p>
                    <div class="premio-footer">
                        <span class="premio-stock">
                            <i class="fas fa-box"></i> Stock: <?php echo $p['stock']; ?>
                        </span>
                        <!-- BOTÓN CANJEAR MEJORADO -->
                        <button type="button" class="btn-canjear-mini" onclick="irAPerfil()">
                            Canjear <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<!-- ===== EXPERIENCIA ECO PUNTOS ===== -->
<section class="experiencia-section" id="experiencia">
    <div class="container">
        <div class="section-header-centered" data-aos="fade-down">
            <span class="section-subtitle">NUESTRO IMPACTO</span>
            <h2 class="section-title">Experiencia <span>Eco Puntos</span></h2>
            <p class="section-description">
                Más de 30 años de historia nos respaldan. Juntos haremos una ciudad bien limpia.
            </p>
        </div>

        <div class="experiencia-grid">
            <div class="exp-item" data-aos="flip-left">
                <div class="exp-icon">
                    <i class="fas fa-mountain"></i>
                </div>
                <h4>+15 Puntos de Acopio</h4>
                <p>En los lugares más estratégicos de la ciudad imperial.</p>
            </div>
            
            <div class="exp-item" data-aos="flip-up" data-aos-delay="100">
                <div class="exp-icon">
                    <i class="fas fa-recycle"></i>
                </div>
                <h4>+50,000 kg Reciclados</h4>
                <p>Juntos hemos salvado miles de árboles y litros de agua.</p>
            </div>
            
            <div class="exp-item" data-aos="flip-right" data-aos-delay="200">
                <div class="exp-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h4>+3,000 Familias</h4>
                <p>Beneficiadas directamente con nuestros programas.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== ESTACIONES DE RECICLAJE ===== -->
<section class="estaciones-section" id="estaciones">
    <div class="container">
        <div class="section-header-centered" data-aos="fade-down">
            <span class="section-subtitle">ENCUÉNTRANOS</span>
            <h2 class="section-title">Estaciones <span>de Reciclaje</span></h2>
            <p class="section-description">
                Acércate al punto más cercano y deposita tus materiales. ¡Te esperamos!
            </p>
        </div>

        <div class="estaciones-grid-moderno">
            <?php
            $estaciones = mysqli_query($conn, "SELECT * FROM estaciones WHERE estado='activo'");
            $imagenes_estaciones = [
                1 => 'imag/plaza.png',
                2 => 'imag/sanblas.png',
                3 => 'https://images.unsplash.com/photo-1590496793929-36417d4c2b9d?w=300'
            ];
            
            if ($estaciones):
                while($e = mysqli_fetch_assoc($estaciones)):
                    $id_estacion = $e['id_estacion'];
                    $imagen = isset($imagenes_estaciones[$id_estacion]) ? $imagenes_estaciones[$id_estacion] : 'https://images.unsplash.com/photo-1590050752117-23a9d7fc6f9d?w=300';
            ?>
            <div class="estacion-card-horizontal" data-aos="fade-right">
                <div class="estacion-img">
                    <img src="<?php echo $imagen; ?>" alt="<?php echo $e['nombre_estacion']; ?>">
                </div>
                <div class="estacion-info">
                    <h4><?php echo $e['nombre_estacion']; ?></h4>
                    <p><i class="fas fa-map-pin"></i> <?php echo $e['distrito']; ?></p>
                    <span class="estado-badge <?php echo $e['estado']; ?>">
                        <?php echo ucfirst($e['estado']); ?>
                    </span>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<!-- ===== CERTIFICACIONES ===== -->
<section class="certificaciones-section">
    <div class="container">
        <div class="section-header-centered" data-aos="fade-down">
            <span class="section-subtitle">AVALADO POR</span>
            <h2 class="section-title">Certificaciones <span>Ambientales</span></h2>
        </div>
        
        <div class="cert-grid">
            <div class="cert-card" data-aos="zoom-in">
                <i class="fas fa-certificate"></i>
                <h4>ISO 14001</h4>
                <p>Gestión Ambiental</p>
            </div>
            
            <div class="cert-card" data-aos="zoom-in" data-aos-delay="100">
                <i class="fas fa-leaf"></i>
                <h4>MINAM</h4>
                <p>Reciclador Certificado</p>
            </div>
            
            <div class="cert-card" data-aos="zoom-in" data-aos-delay="200">
                <i class="fas fa-trophy"></i>
                <h4>Premio Nacional</h4>
                <p>Ambiente 2025</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== CALL TO ACTION ===== -->
<section class="cta-epica">
    <div class="cta-overlay"></div>
    <div class="container" data-aos="zoom-in">
        <h2>¿Listo para sumar tus primeros 100 puntos?</h2>
        <p>Regístrate y comienza a reciclar hoy. Cusco te lo agradecerá.</p>
        <a href="perfil.php" class="btn-cta-gigante">
            Consultar mis puntos <i class="fas fa-star"></i>
        </a>
    </div>
</section>

<!-- ===== MODAL PARA MENSAJE DE LOGIN ===== -->
<div class="modal" id="loginMessageModal">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <h2>¡Inicia Sesión!</h2>
        <p>Para poder canjear premios necesitas iniciar sesión o registrarte como ciudadano.</p>
        <div class="modal-buttons">
            <a href="perfil.php" class="btn-modal-confirm">
                <i class="fas fa-user"></i> Ir a Mi Perfil
            </a>
            <button class="btn-modal-cancel" onclick="cerrarModalLogin()">
                <i class="fas fa-times"></i> Cancelar
            </button>
        </div>
    </div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="modern-footer" id="contacto">
    <div class="footer-main">
        <div class="footer-about">
            <div class="footer-logo">ECO PUNTOS <span>CUSCO</span></div>
            <p>
                Trabajando juntos por una ciudad imperial más verde y sostenible. 
                Cada pequeño gesto cuenta.
            </p>
            <div class="footer-social">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        
        <div class="footer-links">
            <h4>Enlaces Rápidos</h4>
            <ul>
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="#premios">Premios</a></li>
                <li><a href="#estaciones">Estaciones</a></li>
                <li><a href="#experiencia">Experiencia</a></li>
            </ul>
        </div>
        
        <div class="footer-contact">
            <h4>Contacto</h4>
            <p><i class="fas fa-phone-alt"></i> (084) 123-456</p>
            <p><i class="fas fa-envelope"></i> ecopuntos@cusco.gob.pe</p>
            <p><i class="fas fa-map-marker-alt"></i> Plaza de Armas s/n, Cusco</p>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; 2026 Eco Puntos Cusco . Todos los derechos reservados.</p>
    </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
    
    // Header scroll effect
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Mobile menu toggle
    document.querySelector('.menu-toggle').addEventListener('click', function() {
        document.querySelector('.modern-nav').classList.toggle('active');
    });
    
    // Smooth scroll para los enlaces del menú
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                document.querySelector('.modern-nav').classList.remove('active');
            }
        });
    });

    // ===== FUNCIÓN PARA IR A PERFIL CON MENSAJE =====
    function irAPerfil() {
        document.getElementById('loginMessageModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // ===== FUNCIÓN PARA CERRAR MODAL =====
    function cerrarModalLogin() {
        document.getElementById('loginMessageModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Cerrar modal al hacer click fuera
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('loginMessageModal');
        if (event.target === modal) {
            cerrarModalLogin();
        }
    });
</script>

</body>
</html>