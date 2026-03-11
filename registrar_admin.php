<?php
include_once(__DIR__ . '/config/db.php');

$nombre = "Eugenio Mayta";
$correo = "eugeniomayta05@gmail.com";
$password = "vicente123";
$rol = "admin";

// Verificar si el usuario ya existe
$check = mysqli_query($conn, "SELECT id_admin FROM administradores WHERE correo = '$correo'");

if (mysqli_num_rows($check) > 0) {
    echo "El usuario ya existe en la base de datos.";
} else {
    // NOTA: En producción deberías usar password_hash()
    // $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO administradores (nombre_admin, correo, password, rol) 
            VALUES ('$nombre', '$correo', '$password', '$rol')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Usuario registrado con éxito. Ya puedes iniciar sesión.";
    } else {
        echo "Error al registrar: " . mysqli_error($conn);
    }
}
?>