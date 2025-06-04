<?php
/**
 * Configuración general de la API
 */

// Zona horaria
date_default_timezone_set('America/Panama');

// Configuración de errores
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Constantes de la aplicación
define('API_VERSION', '1.0.0');
define('APP_NAME', 'Nova Entregas API');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');

// Asegurarse de que el directorio de uploads exista
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Configuración de JWT
define('JWT_SECRET', 'tu_clave_secreta_muy_segura_para_nova_entregas');
define('JWT_EXPIRATION', 3600); // 1 hora en segundos