<?php
// api/consultar_dni.php - VERSIÓN PARA APIPERU.DEV (FUNCIONA)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/../config/db.php';

// TU TOKEN DE APIPERU.DEV
$token = "fa94fe2e7093c9264f689b25fceef54ebb8ccbdaad854745b91fd3e078bdc39c";

$dni = isset($_GET['dni']) ? preg_replace('/[^0-9]/', '', $_GET['dni']) : '';

if (strlen($dni) !== 8) {
    echo json_encode([
        'success' => false, 
        'error' => 'DNI debe tener 8 dígitos'
    ]);
    exit;
}

// 1. Buscar en tu BD local primero
$query = mysqli_query($conn, "SELECT nombre, apellido FROM usuarios WHERE dni = '$dni'");
if ($query && mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    echo json_encode([
        'success' => true,
        'nombres' => $user['nombre'],
        'apellidos' => $user['apellido'],
        'source' => 'local'
    ]);
    exit;
}

// 2. API DE APIPERU.DEV (CON TU TOKEN)
$url = "https://apiperu.dev/api/dni/$dni";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/json'
    ],
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT => 15
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $data = json_decode($response, true);
    
    if ($data && isset($data['success']) && $data['success']) {
        $nombres = $data['data']['nombres'] ?? '';
        $paterno = $data['data']['apellido_paterno'] ?? '';
        $materno = $data['data']['apellido_materno'] ?? '';
        
        echo json_encode([
            'success' => true,
            'nombres' => $nombres,
            'apellidos' => trim($paterno . ' ' . $materno),
            'source' => 'apiperu'
        ]);
        exit;
    }
}

// 3. DATOS DE RESPALDO (por si acaso)
$datos_respaldo = [
    '46027897' => ['nombres' => 'ROXANA KARINA', 'apellidos' => 'DELGADO HUAMANI'],
    '07296714' => ['nombres' => 'MARTHA ELENA', 'apellidos' => 'HILDEBRANDT PEREZ'],
    '06795525' => ['nombres' => 'ALDO ESTEBAN', 'apellidos' => 'MARIATEGUI'],
    '08264992' => ['nombres' => 'GASTON PAUL', 'apellidos' => 'ACURIO JARAMILLO']
];

if (isset($datos_respaldo[$dni])) {
    echo json_encode([
        'success' => true,
        'nombres' => $datos_respaldo[$dni]['nombres'],
        'apellidos' => $datos_respaldo[$dni]['apellidos'],
        'source' => 'respaldo'
    ]);
    exit;
}

echo json_encode([
    'success' => false,
    'error' => 'DNI no encontrado'
]);
?>