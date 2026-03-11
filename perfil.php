<?php 
include_once(__DIR__ . '/config/db.php'); 
session_start();
if(isset($_SESSION['user_dni'])) { header("Location: mis-logros.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eco Puntos | Consulta tus puntos</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
--primary:#00c853;
--primary-dark:#009624;
--accent:#64dd17;
--dark:#0f172a;
--light:#f1f5f9;
--glass:rgba(255,255,255,0.08);
--border:rgba(255,255,255,0.15);
}

body{
font-family:'Poppins',sans-serif;
color:var(--light);
min-height:100vh;
position:relative;
}

/* ===== FONDO ===== */

.bg-slideshow{
position:fixed;
inset:0;
z-index:-3;
}

.slide{
position:absolute;
inset:0;
background-size:cover;
background-position:center;
opacity:0;
animation:slideshow 30s infinite;
}

.slide:nth-child(1){background-image:url('https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=1600');animation-delay:0s;}
.slide:nth-child(2){background-image:url('https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=1600');animation-delay:6s;}
.slide:nth-child(3){background-image:url('https://images.unsplash.com/photo-1618477461853-cf6ed80faba5?w=1600');animation-delay:12s;}
.slide:nth-child(4){background-image:url('https://images.unsplash.com/photo-1581091012184-7a15c8b1b1b3?w=1600');animation-delay:18s;}
.slide:nth-child(5){background-image:url('https://images.unsplash.com/photo-1509395176047-4a66953fd231?w=1600');animation-delay:24s;}

@keyframes slideshow{
0%{opacity:0}
5%{opacity:1}
20%{opacity:1}
25%{opacity:0}
100%{opacity:0}
}

body::after{
content:"";
position:fixed;
inset:0;
background:linear-gradient(rgba(15,23,42,0.85),rgba(15,23,42,0.85));
z-index:-2;
}

/* ===== HEADER ===== */

.modern-header{
position:fixed;
top:0;
left:0;
width:100%;
padding:15px 4%;
display:flex;
justify-content:space-between;
align-items:center;
background:rgba(15,23,42,0.5);
backdrop-filter:blur(10px);
border-bottom:1px solid var(--border);
z-index:100;
}

.logo{
display:flex;
align-items:center;
gap:12px;
font-family:'Montserrat',sans-serif;
font-weight:900;
font-size:1.4rem;
}

.logo i{
color:var(--accent);
font-size:1.6rem;
}

.nav-btn{
background:var(--primary);
color:#fff;
padding:10px 22px;
border-radius:30px;
text-decoration:none;
font-weight:600;
transition:.3s;
}
.nav-btn:hover{background:var(--primary-dark);}

/* ===== HERO ===== */

.perfil-hero{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:120px 2% 60px 2%;
}

/* 🔥 AQUÍ ESTÁ LA CORRECCIÓN REAL */

.perfil-card{
width:96%;
max-width:1400px; /* mucho más ancho */
background:var(--glass);
backdrop-filter:blur(20px);
border:1px solid var(--border);
border-radius:40px;
padding:70px 100px; /* más relleno interno */
text-align:center;
box-shadow:0 30px 80px rgba(0,0,0,0.6);
}

/* CONTENIDO */

.perfil-icon{
font-size:3.5rem;
color:var(--accent);
margin-bottom:25px;
}

.perfil-card h1{
font-family:'Montserrat',sans-serif;
font-size:3rem;
margin-bottom:15px;
}

.perfil-card p{
font-size:1.2rem;
opacity:.9;
margin-bottom:35px;
}

.eco-frase{
font-size:1rem;
font-style:italic;
margin-bottom:35px;
color:var(--accent);
}

/* FORM */

.input-group{
margin-bottom:30px;
max-width:600px;
margin-left:auto;
margin-right:auto;
}

.input-group label{
font-size:.9rem;
letter-spacing:1px;
color:var(--accent);
margin-bottom:10px;
display:block;
}

.input-wrapper{
position:relative;
}

.input-wrapper i{
position:absolute;
left:20px;
top:50%;
transform:translateY(-50%);
color:var(--accent);
}

.input-wrapper input{
width:100%;
padding:18px 18px 18px 55px;
background:rgba(255,255,255,0.12);
border:2px solid rgba(255,255,255,0.25);
border-radius:18px;
color:white;
font-size:1.5rem;
text-align:center;
letter-spacing:8px;
outline:none;
transition:.3s;
}

.input-wrapper input:focus{
border-color:var(--accent);
box-shadow:0 0 25px rgba(100,221,23,.5);
}

.btn-consultar{
max-width:600px;
margin:auto;
display:block;
padding:18px;
background:var(--primary);
border:none;
border-radius:18px;
color:white;
font-weight:700;
font-size:1.1rem;
cursor:pointer;
transition:.3s;
}
.btn-consultar:hover{background:var(--primary-dark);}

/* BENEFICIOS */

.features{
margin-top:50px;
display:flex;
justify-content:center;
gap:80px;
flex-wrap:wrap;
}

.feature-item{
font-size:1rem;
opacity:.9;
}
.feature-item i{
display:block;
font-size:2rem;
color:var(--accent);
margin-bottom:10px;
}

/* FOOTER */

.modern-footer{
text-align:center;
padding:20px;
background:rgba(0,0,0,0.4);
font-size:.9rem;
}

/* RESPONSIVE */

@media(max-width:992px){
.perfil-card{padding:50px 30px;}
.features{gap:40px;}
}

@media(max-width:768px){
.perfil-card{width:95%;padding:40px 20px;}
.perfil-card h1{font-size:2rem;}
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
<i class="fas fa-recycle"></i> ECO PUNTOS
</div>
<a href="index.php" class="nav-btn">Inicio</a>
</header>

<section class="perfil-hero">
<div class="perfil-card">

<div class="perfil-icon">
<i class="fas fa-leaf"></i>
</div>

<h1>Consulta tus Puntos</h1>
<p>Ingresa tu DNI y descubre cuánto has contribuido al planeta.</p>

<div class="eco-frase">
"Reciclar no es una obligación, es una responsabilidad con las futuras generaciones."
</div>

<form action="verificar_usuario.php" method="POST">
<div class="input-group">
<label>DOCUMENTO NACIONAL DE IDENTIDAD</label>
<div class="input-wrapper">
<i class="fas fa-id-card"></i>
<input type="text" name="dni" maxlength="8" minlength="8" pattern="\d{8}" required oninput="this.value=this.value.replace(/[^0-9]/g,'')" placeholder="00000000">
</div>
</div>
<button type="submit" class="btn-consultar">CONSULTAR MIS PUNTOS</button>
</form>

<div class="features">
<div class="feature-item"><i class="fas fa-recycle"></i>Recicla responsablemente</div>
<div class="feature-item"><i class="fas fa-seedling"></i>Reduce tu huella</div>
<div class="feature-item"><i class="fas fa-globe"></i>Protege el planeta</div>
</div>

</div>
</section>

<footer class="modern-footer">
© 2026 Eco Puntos - Programa de Reciclaje Ambiental
</footer>

</body>
</html>