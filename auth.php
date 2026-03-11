<?php
include_once(__DIR__ . '/config/db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = strtolower(trim($_POST['correo']));
    $password = trim($_POST['password']);
    
    $correo_db = mysqli_real_escape_string($conn, $correo);

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('ERROR: Formato de correo no válido.'); window.location.href='login.php';</script>";
        exit();
    }

    $sql = "SELECT * FROM administradores WHERE LOWER(correo) = '$correo_db' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        if ($password === $user['password']) {
            $_SESSION['admin_id'] = $user['id_admin'];
            $_SESSION['admin_nombre'] = $user['nombre_admin'];
            $_SESSION['admin_rol'] = $user['rol'];

            header("Location: operador.php");
            exit();
        } else {
            echo "<script>alert('Contraseña incorrecta.'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('El usuario no existe: " . htmlspecialchars($correo) . "'); window.location.href='login.php';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>