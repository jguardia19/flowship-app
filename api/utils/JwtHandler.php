<?php
/**
 * Clase para manejar tokens JWT
 */

class JwtHandler {
    private $secret;
    private $expiration;
    
    public function __construct() {
        $this->secret = JWT_SECRET;
        $this->expiration = JWT_EXPIRATION;
    }
    
    /**
     * Generar un token JWT
     * @param array $payload Datos a incluir en el token
     * @return string Token JWT
     */
    public function generateToken($payload) {
        // Crear encabezado
        $header = json_encode([
            'typ' => 'JWT',
            'alg' => 'HS256'
        ]);
        
        // Añadir tiempo de expiración al payload
        $payload['exp'] = time() + $this->expiration;
        $payload['iat'] = time();
        
        // Codificar header y payload
        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode(json_encode($payload));
        
        // Crear firma
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $this->secret, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        // Crear token
        $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
        
        return $jwt;
    }
    
    /**
     * Validar un token JWT
     * @param string $token Token JWT a validar
     * @return array|bool Payload del token si es válido, false si no lo es
     */
    public function validateToken($token) {
        // Dividir el token en sus partes
        $tokenParts = explode('.', $token);
        
        if (count($tokenParts) != 3) {
            return false;
        }
        
        $header = $tokenParts[0];
        $payload = $tokenParts[1];
        $signatureProvided = $tokenParts[2];
        
        // Verificar firma
        $base64UrlHeader = $header;
        $base64UrlPayload = $payload;
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $this->secret, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        if ($base64UrlSignature !== $signatureProvided) {
            return false;
        }
        
        // Decodificar payload
        $decodedPayload = json_decode($this->base64UrlDecode($payload), true);
        
        // Verificar expiración
        if (isset($decodedPayload['exp']) && $decodedPayload['exp'] < time()) {
            return false;
        }
        
        return $decodedPayload;
    }
    
    /**
     * Codificar en base64Url
     * @param string $data Datos a codificar
     * @return string Datos codificados
     */
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    /**
     * Decodificar de base64Url
     * @param string $data Datos a decodificar
     * @return string Datos decodificados
     */
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/') . str_repeat('=', 3 - (3 + strlen($data)) % 4));
    }
}