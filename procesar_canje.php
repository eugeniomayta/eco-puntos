<?php
session_start();
include_once(__DIR__ . '/config/db.php');

header('Content-Type: application/json');

// Verificar si hay sesión de usuario
if (!isset($_SESSION['user_dni']) && !isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para canjear']);
    exit();
}

// Obtener datos del POST
$datos = json_decode(file_get_contents('php://input'), true);

if (!$datos) {
    echo json_encode(['success' => false, 'message' => 'Datos no válidos']);
    exit();
}

$id_premio = intval($datos['id_premio'] ?? 0);
$id_estacion = intval($datos['id_estacion'] ?? 0);
$puntos_requeridos = intval($datos['puntos'] ?? 0);

// Validar datos
if (!$id_premio || !$id_estacion || !$puntos_requeridos) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos']);
    exit();
}

// Obtener información del usuario
if (isset($_SESSION['user_dni'])) {
    $dni = $_SESSION['user_dni'];
    $user_query = mysqli_query($conn, "SELECT id_usuario, nombre, puntos_accumulados FROM usuarios WHERE dni = '$dni'");
    $user = mysqli_fetch_assoc($user_query);
    
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
        exit();
    }
    
    $id_usuario = $user['id_usuario'];
    $puntos_usuario = $user['puntos_accumulados'];
} else {
    $id_usuario = null;
    $puntos_usuario = 999999;
}

// Verificar stock del premio
$premio_query = mysqli_query($conn, "SELECT * FROM premios WHERE id_premio = $id_premio AND stock > 0");
$premio = mysqli_fetch_assoc($premio_query);

if (!$premio) {
    echo json_encode(['success' => false, 'message' => 'El premio no está disponible o no hay stock']);
    exit();
}

// Verificar puntos del usuario
if ($id_usuario && $puntos_usuario < $puntos_requeridos) {
    echo json_encode(['success' => false, 'message' => 'No tienes suficientes puntos']);
    exit();
}

// Verificar que la estación existe
$estacion_query = mysqli_query($conn, "SELECT * FROM estaciones WHERE id_estacion = $id_estacion AND estado = 'activo'");
$estacion = mysqli_fetch_assoc($estacion_query);

if (!$estacion) {
    echo json_encode(['success' => false, 'message' => 'La estación seleccionada no está disponible']);
    exit();
}

// Iniciar transacción
mysqli_begin_transaction($conn);

try {
    // Generar código de entrega único
    $codigo_entrega = 'CAN-' . strtoupper(substr(md5(uniqid()), 0, 8)) . '-' . rand(100, 999);
    
    // Insertar en historial_canjes (tabla existente en tu BD)
    $insert_canje = "INSERT INTO historial_canjes 
                     (id_usuario, id_premio, id_estacion, puntos, codigo, fecha_canje) 
                     VALUES 
                     (" . ($id_usuario ? $id_usuario : 'NULL') . ", $id_premio, $id_estacion, $puntos_requeridos, '$codigo_entrega', NOW())";
    
    if (!mysqli_query($conn, $insert_canje)) {
        throw new Exception('Error al registrar el canje: ' . mysqli_error($conn));
    }
    
    // Actualizar stock del premio
    $update_stock = "UPDATE premios SET stock = stock - 1 WHERE id_premio = $id_premio";
    if (!mysqli_query($conn, $update_stock)) {
        throw new Exception('Error al actualizar stock');
    }
    
    // Restar puntos al usuario
    if ($id_usuario) {
        $update_puntos = "UPDATE usuarios SET puntos_accumulados = puntos_accumulados - $puntos_requeridos WHERE id_usuario = $id_usuario";
        if (!mysqli_query($conn, $update_puntos)) {
            throw new Exception('Error al actualizar puntos');
        }
    }
    
    mysqli_commit($conn);
    
    echo json_encode([
        'success' => true,
        'message' => '¡Canje realizado con éxito!',
        'data' => [
            'id_canje' => mysqli_insert_id($conn),
            'codigo_entrega' => $codigo_entrega,
            'premio' => $premio['nombre'],
            'estacion' => $estacion['nombre_estacion'],
            'puntos' => $puntos_requeridos
        ]
    ]);
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>