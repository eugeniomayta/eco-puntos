<?php
session_start();
include_once(__DIR__ . '/config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $dni = mysqli_real_escape_string($conn, $_POST['dni']);
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conn, $_POST['apellido']);
    $id_material = isset($_POST['id_material']) ? intval($_POST['id_material']) : 0;
    $cantidad = isset($_POST['cantidad']) ? floatval($_POST['cantidad']) : 0;
    $id_estacion = isset($_POST['id_estacion']) ? intval($_POST['id_estacion']) : 0;
    $id_admin = $_SESSION['admin_id'];
    
    // Validar campos obligatorios SIEMPRE (DNI, nombres, apellidos)
    if (empty($dni) || strlen($dni) !== 8) {
        header("Location: operador.php?status=error&msg=" . urlencode("DNI inválido"));
        exit();
    }
    
    if (empty($nombre) || empty($apellido)) {
        header("Location: operador.php?status=error&msg=" . urlencode("Debe completar nombres y apellidos"));
        exit();
    }
    
    // Verificar si el usuario ya existe
    $check_query = mysqli_query($conn, "SELECT id_usuario FROM usuarios WHERE dni = '$dni'");
    $usuario_existe = ($check_query && mysqli_num_rows($check_query) > 0);
    
    if ($usuario_existe) {
        // 🔴 CASO 1: Usuario YA EXISTE → SOLO PROCESAR DEPÓSITO
        
        // Validar que los campos de depósito estén completos
        if ($id_material <= 0 || $cantidad <= 0 || $id_estacion <= 0) {
            header("Location: operador.php?status=error&msg=" . urlencode("Para depositar debe completar material, cantidad y estación"));
            exit();
        }
        
        $user = mysqli_fetch_assoc($check_query);
        $id_usuario = $user['id_usuario'];
        
        // Obtener información del material
        $mat_query = mysqli_query($conn, "SELECT * FROM materiales WHERE id_material = $id_material");
        if (!$mat_query || mysqli_num_rows($mat_query) == 0) {
            header("Location: operador.php?status=error&msg=" . urlencode("Material no válido"));
            exit();
        }
        $mat = mysqli_fetch_assoc($mat_query);
        
        // Calcular puntos
        $puntos_ganados = 0;
        if ($mat['unidad_medida'] == 'kg') {
            $puntos_ganados = round($cantidad * 10);
        } else {
            $puntos_ganados = round($cantidad * 5);
        }
        
        // Insertar depósito
        $insert = mysqli_query($conn, "INSERT INTO depositos (id_usuario, id_material, id_estacion, id_admin, fecha_deposito) 
                                       VALUES ($id_usuario, $id_material, $id_estacion, $id_admin, NOW())");
        
        if ($insert) {
            // Actualizar puntos del usuario
            mysqli_query($conn, "UPDATE usuarios SET puntos_accumulados = puntos_accumulados + $puntos_ganados 
                                WHERE id_usuario = $id_usuario");
            
            header("Location: operador.php?status=success&pts=$puntos_ganados");
            exit();
        } else {
            header("Location: operador.php?status=error&msg=" . urlencode("Error al registrar depósito"));
            exit();
        }
        
    } else {
        // ✅ CASO 2: Usuario NUEVO → SOLO REGISTRAR (ignorar campos de depósito)
        
        // Insertar nuevo usuario (puntos = 0)
        $insert_user = mysqli_query($conn, "INSERT INTO usuarios (nombre, apellido, dni, puntos_accumulados, fecha_registro) 
                                            VALUES ('$nombre', '$apellido', '$dni', 0, NOW())");
        
        if ($insert_user) {
            $id_usuario = mysqli_insert_id($conn);
            header("Location: operador.php?status=success_registro&nombre=" . urlencode($nombre . " " . $apellido));
            exit();
        } else {
            header("Location: operador.php?status=error&msg=" . urlencode("Error al registrar usuario: " . mysqli_error($conn)));
            exit();
        }
    }
    
} else {
    header("Location: operador.php");
    exit();
}
?>