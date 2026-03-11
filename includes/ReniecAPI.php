<?php
/**
 * Clase profesional para consulta de DNI en RENIEC
 * Eco Puntos Cusco - Municipalidad Provincial del Cusco
 */

class ReniecAPI {
    private $token;
    private $api_url;
    private $timeout = 10;
    private $log_file;
    
    /**
     * Constructor
     * @param string $token Token de API (de tecactus.com o apisperu.com)
     */
    public function __construct($token) {
        $this->token = $token;
        $this->api_url = "https://api.tecactus.com/v1/dni"; // O https://api.apisperu.com/v1/dni
        $this->log_file = __DIR__ . '/../logs/api_errors.log';
        
        // Crear directorio de logs si no existe
        $log_dir = dirname($this->log_file);
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
    }
    
    /**
     * Consultar DNI en RENIEC
     * @param string $dni Número de DNI (8 dígitos)
     * @return array Respuesta con datos o error
     */
    public function consultar($dni) {
        // Validar DNI
        if (!$this->validarDNI($dni)) {
            return $this->errorResponse('DNI inválido. Debe tener 8 dígitos.');
        }
        
        // Intentar consulta
        try {
            $resultado = $this->consultaAPI($dni);
            
            if ($resultado['success']) {
                return $this->successResponse(
                    $resultado['nombres'],
                    $resultado['apellido_paterno'],
                    $resultado['apellido_materno']
                );
            } else {
                // Si falla, intentar con API alternativa
                return $this->consultaAlternativa($dni);
            }
            
        } catch (Exception $e) {
            $this->logError("Error en consulta RENIEC: " . $e->getMessage());
            return $this->errorResponse('Error al consultar RENIEC. Intente nuevamente.');
        }
    }
    
    /**
     * Consulta principal a API de tecactus
     */
    private function consultaAPI($dni) {
        $url = $this->api_url . '/' . $dni;
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
                'User-Agent: EcoPuntosCusco/1.0'
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_FAILONERROR => true
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            $this->logError("cURL Error: $error");
            return ['success' => false, 'error' => $error];
        }
        
        if ($httpCode !== 200) {
            $this->logError("HTTP Error $httpCode para DNI: $dni");
            return ['success' => false, 'error' => "HTTP $httpCode"];
        }
        
        $data = json_decode($response, true);
        
        if (!$data || !isset($data['success']) || !$data['success']) {
            return ['success' => false, 'error' => 'Respuesta inválida de API'];
        }
        
        return [
            'success' => true,
            'nombres' => $data['nombres'] ?? '',
            'apellido_paterno' => $data['apellidoPaterno'] ?? $data['paterno'] ?? '',
            'apellido_materno' => $data['apellidoMaterno'] ?? $data['materno'] ?? ''
        ];
    }
    
    /**
     * Consulta alternativa (ApisPeru) si la principal falla
     */
    private function consultaAlternativa($dni) {
        // ApisPeru como respaldo
        $url = "https://api.apisperu.com/v1/dni/$dni?token=" . $this->token;
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            
            if ($data && isset($data['success']) && $data['success']) {
                return [
                    'success' => true,
                    'nombres' => $data['nombres'] ?? '',
                    'apellido_paterno' => $data['apellidoPaterno'] ?? '',
                    'apellido_materno' => $data['apellidoMaterno'] ?? ''
                ];
            }
        }
        
        return $this->errorResponse('No se encontraron datos para este DNI');
    }
    
    /**
     * Validar formato de DNI
     */
    private function validarDNI($dni) {
        return preg_match('/^[0-9]{8}$/', $dni);
    }
    
    /**
     * Formatear respuesta exitosa
     */
    private function successResponse($nombres, $paterno, $materno) {
        return [
            'success' => true,
            'nombres' => mb_convert_case(trim($nombres), MB_CASE_UPPER, "UTF-8"),
            'apellido_paterno' => mb_convert_case(trim($paterno), MB_CASE_UPPER, "UTF-8"),
            'apellido_materno' => mb_convert_case(trim($materno), MB_CASE_UPPER, "UTF-8"),
            'apellidos_completos' => trim($paterno . ' ' . $materno),
            'nombre_completo' => trim($nombres . ' ' . $paterno . ' ' . $materno),
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Formatear respuesta de error
     */
    private function errorResponse($mensaje) {
        return [
            'success' => false,
            'error' => $mensaje,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * Registrar errores en log
     */
    private function logError($mensaje) {
        $log = "[" . date('Y-m-d H:i:s') . "] " . $mensaje . PHP_EOL;
        file_put_contents($this->log_file, $log, FILE_APPEND | LOCK_EX);
    }
}
?>