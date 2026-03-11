<?php
include_once(__DIR__ . '/config/db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = mysqli_real_escape_string($conn, $_POST['dni']);

    $sql = "SELECT * FROM usuarios WHERE dni = '$dni'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $_SESSION['user_dni'] = $user['dni'];
        $_SESSION['user_nombre'] = $user['nombre'];
        header("Location: mis-logros.php");
    } else {
        echo "<script>alert('DNI no encontrado. Regístrate en un punto de acopio.'); window.location.href='perfil.php';</script>";
    }
}
?>