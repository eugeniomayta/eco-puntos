<?php
session_start();
include_once(__DIR__ . '/config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conn, $_POST['apellido']);
    $dni = mysqli_real_escape_string($conn, $_POST['dni']);

    $check = mysqli_query($conn, "SELECT id_usuario FROM usuarios WHERE dni = '$dni'");
    
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('El DNI ya está registrado.'); window.location.href='operador.php';</script>";
        exit();
    } else {
        $sql = "INSERT INTO usuarios (nombre, apellido, dni, puntos_accumulados, fecha_registro) 
                VALUES ('$nombre', '$apellido', '$dni', 0, NOW())";
        
        if(mysqli_query($conn, $sql)) {
            $ultimo_id = mysqli_insert_id($conn);
            header("Location: confirmacion.php?id=$ultimo_id");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: operador.php");
    exit();
}
?>