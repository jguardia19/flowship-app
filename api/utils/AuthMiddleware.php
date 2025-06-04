<?php
/**
 * Middleware para autenticación JWT
 */

class AuthMiddleware {
    /**
     * Verificar si el usuario está autenticado
     * @return bool|array Datos del usuario si está autenticado, false si no lo está
     */
    public static function isAuthenticated() {
        // Obtener headers
        $headers = getallheaders();
        $authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
        
        // Verificar si existe el header de autorización
        if (empty($authHeader) || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            return false;
        }
        
        $token = $matches[1];
        
        // Validar token
        require_once __DIR__ . '/JwtHandler.php';
        $jwt = new JwtHandler();
        $payload = $jwt->validateToken($token);
        
        return $payload;
    }
    
    /**
     * Verificar si el usuario tiene el rol requerido
     * @param string $requiredRole Rol requerido
     * @return bool|array Datos del usuario si tiene el rol requerido, false si no lo tiene
     */
    public static function hasRole($requiredRole) {
        $user = self::isAuthenticated();
        
        if (!$user || !isset($user['rol'])) {
            return false;
        }
        
        if ($user['rol'] !== $requiredRole && $user['rol'] !== 'admin') {
            return false;
        }
        
        return $user;
    }
}