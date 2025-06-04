<?php
/**
 * Controlador para gestionar la autenticación
 */

class AuthController {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * Iniciar sesión
     * @return array
     */
    public function login() {
        try {
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data || !isset($data->username) || !isset($data->password)) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            $username = htmlspecialchars(strip_tags($data->username));
            
            // Buscar usuario en la base de datos
            $query = "SELECT id, username, password, nombre, rol FROM usuarios WHERE username = :username";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                return [
                    'status' => 'error',
                    'message' => 'Usuario no encontrado',
                    'data' => null
                ];
            }
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verificar contraseña
            if (!password_verify($data->password, $user['password'])) {
                return [
                    'status' => 'error',
                    'message' => 'Contraseña incorrecta',
                    'data' => null
                ];
            }
            
            // Generar token JWT
            require_once __DIR__ . '/../utils/JwtHandler.php';
            $jwt = new JwtHandler();
            
            $token = $jwt->generateToken([
                'id' => $user['id'],
                'username' => $user['username'],
                'nombre' => $user['nombre'],
                'rol' => $user['rol']
            ]);
            
            return [
                'status' => 'success',
                'message' => 'Inicio de sesión exitoso',
                'data' => [
                    'token' => $token,
                    'user' => [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'nombre' => $user['nombre'],
                        'rol' => $user['rol']
                    ]
                ]
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al iniciar sesión: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Registrar un nuevo usuario
     * @return array
     */
    public function register() {
        try {
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data || !isset($data->username) || !isset($data->password) || !isset($data->nombre)) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            // Verificar si el usuario ya existe
            $username = htmlspecialchars(strip_tags($data->username));
            
            $query = "SELECT id FROM usuarios WHERE username = :username";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                return [
                    'status' => 'error',
                    'message' => 'El nombre de usuario ya está en uso',
                    'data' => null
                ];
            }
            
            // Crear nuevo usuario
            $query = "INSERT INTO usuarios (username, password, nombre, rol) VALUES (:username, :password, :nombre, :rol)";
            $stmt = $this->db->prepare($query);
            
            // Sanitizar y vincular parámetros
            $password = password_hash($data->password, PASSWORD_DEFAULT);
            $nombre = htmlspecialchars(strip_tags($data->nombre));
            $rol = isset($data->rol) ? htmlspecialchars(strip_tags($data->rol)) : 'user';
            
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':rol', $rol);
            
            if ($stmt->execute()) {
                $lastId = $this->db->lastInsertId();
                
                return [
                    'status' => 'success',
                    'message' => 'Usuario registrado correctamente',
                    'data' => [
                        'id' => $lastId
                    ]
                ];
            }
            
            return [
                'status' => 'error',
                'message' => 'No se pudo registrar el usuario',
                'data' => null
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al registrar el usuario: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Cerrar sesión
     * @return array
     */
    public function logout() {
        // En una API RESTful, el cierre de sesión generalmente se maneja en el cliente
        // eliminando el token JWT almacenado
        return [
            'status' => 'success',
            'message' => 'Sesión cerrada correctamente',
            'data' => null
        ];
    }
    
    /**
     * Verificar token
     * @return array
     */
    public function verify() {
        try {
            require_once __DIR__ . '/../utils/AuthMiddleware.php';
            $user = AuthMiddleware::isAuthenticated();
            
            if (!$user) {
                return [
                    'status' => 'error',
                    'message' => 'Token inválido o expirado',
                    'data' => null
                ];
            }
            
            return [
                'status' => 'success',
                'message' => 'Token válido',
                'data' => [
                    'user' => [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'nombre' => $user['nombre'],
                        'rol' => $user['rol']
                    ]
                ]
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Error al verificar token: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Cambiar contraseña
     * @return array
     */
    public function changePassword() {
        try {
            // Verificar autenticación
            require_once __DIR__ . '/../utils/AuthMiddleware.php';
            $user = AuthMiddleware::isAuthenticated();
            
            if (!$user) {
                return [
                    'status' => 'error',
                    'message' => 'No autorizado',
                    'data' => null
                ];
            }
            
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data || !isset($data->currentPassword) || !isset($data->newPassword)) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            // Verificar contraseña actual
            $query = "SELECT password FROM usuarios WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $user['id']);
            $stmt->execute();
            
            $userData = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!password_verify($data->currentPassword, $userData['password'])) {
                return [
                    'status' => 'error',
                    'message' => 'La contraseña actual es incorrecta',
                    'data' => null
                ];
            }
            
            // Actualizar contraseña
            $newPassword = password_hash($data->newPassword, PASSWORD_DEFAULT);
            
            $query = "UPDATE usuarios SET password = :password WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':password', $newPassword);
            $stmt->bindParam(':id', $user['id']);
            
            if ($stmt->execute()) {
                return [
                    'status' => 'success',
                    'message' => 'Contraseña actualizada correctamente',
                    'data' => null
                ];
            }
            
            return [
                'status' => 'error',
                'message' => 'No se pudo actualizar la contraseña',
                'data' => null
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al cambiar la contraseña: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Recuperar contraseña (solicitar reset)
     * @return array
     */
    public function forgotPassword() {
        try {
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data || !isset($data->username)) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            $username = htmlspecialchars(strip_tags($data->username));
            
            // Verificar si el usuario existe
            $query = "SELECT id, nombre FROM usuarios WHERE username = :username";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                // Por seguridad, no revelar si el usuario existe o no
                return [
                    'status' => 'success',
                    'message' => 'Si el usuario existe, se enviará un correo con instrucciones para restablecer la contraseña',
                    'data' => null
                ];
            }
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Generar token de reset
            $resetToken = bin2hex(random_bytes(32));
            $resetExpires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Guardar token en la base de datos
            $query = "UPDATE usuarios SET reset_token = :reset_token, reset_expires = :reset_expires WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':reset_token', $resetToken);
            $stmt->bindParam(':reset_expires', $resetExpires);
            $stmt->bindParam(':id', $user['id']);
            $stmt->execute();
            
            // En una aplicación real, aquí enviarías un correo con el enlace para restablecer la contraseña
            // Por ahora, solo devolvemos el token (esto no se haría en producción)
            return [
                'status' => 'success',
                'message' => 'Si el usuario existe, se enviará un correo con instrucciones para restablecer la contraseña',
                'data' => [
                    'resetToken' => $resetToken // Solo para desarrollo
                ]
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al procesar la solicitud: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Restablecer contraseña con token
     * @return array
     */
    public function resetPassword() {
        try {
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data || !isset($data->token) || !isset($data->newPassword)) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            $token = htmlspecialchars(strip_tags($data->token));
            
            // Verificar si el token es válido y no ha expirado
            $query = "SELECT id FROM usuarios WHERE reset_token = :token AND reset_expires > NOW()";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                return [
                    'status' => 'error',
                    'message' => 'Token inválido o expirado',
                    'data' => null
                ];
            }
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Actualizar contraseña
            $newPassword = password_hash($data->newPassword, PASSWORD_DEFAULT);
            
            $query = "UPDATE usuarios SET password = :password, reset_token = NULL, reset_expires = NULL WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':password', $newPassword);
            $stmt->bindParam(':id', $user['id']);
            
            if ($stmt->execute()) {
                return [
                    'status' => 'success',
                    'message' => 'Contraseña restablecida correctamente',
                    'data' => null
                ];
            }
            
            return [
                'status' => 'error',
                'message' => 'No se pudo restablecer la contraseña',
                'data' => null
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al restablecer la contraseña: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
}