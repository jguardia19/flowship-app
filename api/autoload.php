<?php
/**
 * Autoloader simple para cargar clases
 */

spl_autoload_register(function ($class_name) {
    // Convertir el nombre de la clase a un nombre de archivo
    $class_file = str_replace('\\', '/', $class_name) . '.php';
    
    // Buscar en directorios comunes
    $directories = [
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
        __DIR__ . '/utils/'
    ];
    
    foreach ($directories as $directory) {
        if (file_exists($directory . $class_file)) {
            require_once $directory . $class_file;
            return true;
        }
    }
    
    return false;
});