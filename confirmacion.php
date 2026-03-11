<?php
session_start();
include_once(__DIR__ . '/config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id_nuevo = isset($_GET['id']) ? $_GET['id'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eco Puntos Cusco | Confirmación de Registro</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
--primary:#00ff88;
--primary-dark:#00cc66;
--accent:#00d4ff;
--gold:#D4AF37;
--dark:#0f172a;
--dark-soft:#1e293b;
--light:#f8fafc;
--glass:rgba(255,255,255,0.08);
--glass-hover:rgba(255,255,255,0.15);
--border:rgba(255,255,255,0.15);
--shadow:0 30px 80px rgba(0,0,0,0.6);
--success:#00ff88;
--success-bg:rgba(0,255,136,0.15);
}

body{
font-family:'Poppins',sans-serif;
color:var(--light);
min-height:100vh;
position:relative;
}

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

.slide:nth-child(1){
background-image:url('https://images.unsplash.com/photo-1621451537084-482c73073a0f?w=1920');
animation-delay:0s;
}
.slide:nth-child(2){
background-image:url('https://images.unsplash.com/photo-1604187351574-c75ca79f5807?w=1920');
animation-delay:6s;
}
.slide:nth-child(3){
background-image:url('https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?w=1920');
animation-delay:12s;
}
.slide:nth-child(4){
background-image:url('https://images.unsplash.com/photo-1584473457409-ce0e2b41c2d8?w=1920');
animation-delay:18s;
}
.slide:nth-child(5){
background-image:url('https://images.unsplash.com/photo-1595273670150-bd0c3c392e46?w=1920');
animation-delay:24s;
}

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
background:linear-gradient(135deg,rgba(15,23,42,0.85),rgba(15,23,42,0.7));
z-index:-2;
}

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
color:var(--primary);
font-size:1.6rem;
}

.nav-buttons{
display:flex;
gap:15px;
}

.nav-btn{
padding:10px 22px;
border-radius:30px;
text-decoration:none;
font-weight:600;
transition:.3s;
display:inline-flex;
align-items:center;
gap:8px;
}

.btn-primary-nav{
background:var(--primary);
color:var(--dark);
}

.btn-primary-nav:hover{
background:#fff;
transform:translateY(-3px);
}

.btn-outline-nav{
background:transparent;
border:2px solid var(--primary);
color:var(--light);
}

.btn-outline-nav:hover{
background:var(--primary);
color:var(--dark);
transform:translateY(-3px);
}

.confirmacion-hero{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:120px 2% 60px 2%;
}

.confirmacion-card{
width:98%;
max-width:1400px;
background:var(--glass);
backdrop-filter:blur(20px);
border:1px solid var(--border);
border-radius:50px;
padding:70px 60px;
box-shadow:var(--shadow);
}

.success-message{
background:var(--success-bg);
border:2px solid var(--success);
border-radius:30px;
padding:30px;
text-align:center;
margin-bottom:40px;
animation:pulseSuccess 2s infinite;
}

@keyframes pulseSuccess{
0%,100%{box-shadow:0 0 20px rgba(0,255,136,0.3);}
50%{box-shadow:0 0 40px rgba(0,255,136,0.6);}
}

.success-message i{
font-size:4rem;
color:var(--success);
margin-bottom:15px;
}

.success-message h2{
font-family:'Montserrat',sans-serif;
font-size:2.5rem;
color:var(--success);
margin-bottom:10px;
}

.success-message p{
font-size:1.1rem;
opacity:.9;
}

.table-responsive{
overflow-x:auto;
border-radius:30px;
background:rgba(255,255,255,0.02);
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:rgba(0,255,136,0.15);
color:var(--primary);
font-weight:600;
text-transform:uppercase;
font-size:0.85rem;
letter-spacing:1px;
padding:20px 15px;
text-align:left;
border-bottom:2px solid var(--primary);
}

td{
padding:18px 15px;
border-bottom:1px solid var(--border);
color:rgba(255,255,255,0.9);
}

tr:hover{
background:rgba(255,255,255,0.05);
}

.highlight-row{
background:rgba(0,255,136,0.1);
font-weight:600;
border-left:4px solid var(--primary);
}

.puntos-badge{
background:var(--primary);
color:var(--dark);
padding:5px 15px;
border-radius:50px;
font-weight:700;
font-size:1rem;
display:inline-block;
}

.star-icon{
color:var(--primary);
margin-right:5px;
font-size:1.2rem;
}

.action-buttons{
display:flex;
gap:20px;
justify-content:center;
margin-top:40px;
flex-wrap:wrap;
}

.btn-action{
padding:18px 40px;
border-radius:50px;
text-decoration:none;
font-weight:700;
font-size:1.1rem;
transition:.4s;
display:inline-flex;
align-items:center;
gap:12px;
border:2px solid transparent;
}

.btn-primary-action{
background:var(--primary);
color:var(--dark);
}

.btn-secondary-action{
background:transparent;
border:2px solid var(--primary);
color:var(--light);
}

.btn-action:hover{
transform:scale(1.05);
}

.modern-footer{
text-align:center;
padding:20px;
background:rgba(0,0,0,0.4);
font-size:0.9rem;
border-top:1px solid var(--border);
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
<i class="fas fa-recycle"></i> ECO PUNTOS CUSCO
</div>
<div class="nav-buttons">
<a href="index.php" class="nav-btn btn-outline-nav">
<i class="fas fa-home"></i> Inicio
</a>
<a href="operador.php" class="nav-btn btn-primary-nav">
<i class="fas fa-user-plus"></i> Operador
</a>
</div>
</header>

<section class="confirmacion-hero">
<div class="confirmacion-card">

<?php if($id_nuevo > 0): ?>
<div class="success-message">
<i class="fas fa-check-circle"></i>
<h2>¡Registro Completado con Éxito!</h2>
<p>El ciudadano ha sido agregado al sistema Eco Puntos Cusco. ¡Bienvenido a la comunidad!</p>
</div>
<?php endif; ?>

<div class="table-responsive">
<table>
<thead>
<tr>
<th>Nombre Completo</th>
<th>DNI</th>
<th style="text-align:right;">Puntos Acumulados</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM usuarios ORDER BY id_usuario DESC LIMIT 15");

if(mysqli_num_rows($res)>0){
while($u=mysqli_fetch_assoc($res)){
$nombre_completo=$u['nombre'].' '.($u['apellido']??'');
$highlight=($u['id_usuario']==$id_nuevo)?'highlight-row':'';

echo "<tr class='{$highlight}'>";
echo "<td>";
if($u['id_usuario']==$id_nuevo){
echo "<span class='star-icon'><i class='fas fa-star'></i></span>";
}
echo htmlspecialchars($nombre_completo)."</td>";
echo "<td>".htmlspecialchars($u['dni'])."</td>";
echo "<td style='text-align:right;'><span class='puntos-badge'>".number_format($u['puntos_accumulados'])." pts</span></td>";
echo "</tr>";
}
}else{
echo "<tr><td colspan='3' style='text-align:center;padding:40px;'>Aún no hay ciudadanos registrados en el sistema.</td></tr>";
}
?>
</tbody>
</table>
</div>

<div class="action-buttons">
<a href="operador.php" class="btn-action btn-primary-action">
<i class="fas fa-user-plus"></i> Registrar otro ciudadano
</a>
<a href="dashboard.php" class="btn-action btn-secondary-action">
<i class="fas fa-chart-line"></i> Ver Dashboard
</a>
</div>

</div>
</section>

<footer class="modern-footer">
© 2026 Eco Puntos Cusco - Programa de Reciclaje Ambiental - Municipalidad Provincial del Cusco
</footer>

</body>
</html>