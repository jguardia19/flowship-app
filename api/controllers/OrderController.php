<?php
/**
 * Controlador para gestionar las órdenes/entregas
 */

class OrderController {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    
    /**
     * Obtener todas las órdenes
     * @return array
     */
    public function getAll() {
        try {
            $query = "SELECT * FROM entregas ORDER BY fecha DESC, hora ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return [
                'status' => 'success',
                'message' => 'Órdenes obtenidas correctamente',
                'data' => $orders
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al obtener las órdenes: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Obtener una orden por ID
     * @param int $id
     * @return array
     */
    public function getById($id) {
        try {
            $query = "SELECT * FROM entregas WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $order = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$order) {
                return [
                    'status' => 'error',
                    'message' => 'Orden no encontrada',
                    'data' => null
                ];
            }
            
            return [
                'status' => 'success',
                'message' => 'Orden obtenida correctamente',
                'data' => $order
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al obtener la orden: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Crear una nueva orden
     * @return array
     */
    public function create() {
        try {
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data || !isset($data->cliente) || !isset($data->direccion)) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            $query = "INSERT INTO entregas 
                      (cliente, telefono, direccion, orden, fecha, hora, cajas, cantidad, status, notas) 
                      VALUES 
                      (:cliente, :telefono, :direccion, :orden, :fecha, :hora, :cajas, :cantidad, :status, :notas)";
            
            $stmt = $this->db->prepare($query);
            
            // Sanitizar y vincular parámetros
            $cliente = htmlspecialchars(strip_tags($data->cliente));
            $telefono = isset($data->telefono) ? htmlspecialchars(strip_tags($data->telefono)) : '';
            $direccion = htmlspecialchars(strip_tags($data->direccion));
            $orden = isset($data->orden) ? htmlspecialchars(strip_tags($data->orden)) : '';
            $fecha = isset($data->fecha) ? htmlspecialchars(strip_tags($data->fecha)) : date('Y-m-d');
            $hora = isset($data->hora) ? htmlspecialchars(strip_tags($data->hora)) : date('H:i:s');
            $cajas = isset($data->cajas) ? intval($data->cajas) : 0;
            $cantidad = isset($data->cantidad) ? intval($data->cantidad) : 0;
            $status = isset($data->status) ? htmlspecialchars(strip_tags($data->status)) : 'pending';
            $notas = isset($data->notas) ? htmlspecialchars(strip_tags($data->notas)) : '';
            
            $stmt->bindParam(':cliente', $cliente);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':direccion', $direccion);
            $stmt->bindParam(':orden', $orden);
            $stmt->bindParam(':fecha', $fecha);
            $stmt->bindParam(':hora', $hora);
            $stmt->bindParam(':cajas', $cajas);
            $stmt->bindParam(':cantidad', $cantidad);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':notas', $notas);
            
            if ($stmt->execute()) {
                $lastId = $this->db->lastInsertId();
                
                return [
                    'status' => 'success',
                    'message' => 'Orden creada correctamente',
                    'data' => [
                        'id' => $lastId
                    ]
                ];
            }
            
            return [
                'status' => 'error',
                'message' => 'No se pudo crear la orden',
                'data' => null
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al crear la orden: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Actualizar una orden existente
     * @param int $id
     * @return array
     */
    public function update($id) {
        try {
            // Obtener datos del cuerpo de la solicitud
            $data = json_decode(file_get_contents("php://input"));
            
            if (!$data) {
                return [
                    'status' => 'error',
                    'message' => 'Datos incompletos',
                    'data' => null
                ];
            }
            
            // Construir la consulta dinámicamente basada en los campos proporcionados
            $query = "UPDATE entregas SET ";
            $params = [];
            
            if (isset($data->cliente)) {
                $params[] = "cliente = :cliente";
            }
            if (isset($data->telefono)) {
                $params[] = "telefono = :telefono";
            }
            if (isset($data->direccion)) {
                $params[] = "direccion = :direccion";
            }
            if (isset($data->orden)) {
                $params[] = "orden = :orden";
            }
            if (isset($data->fecha)) {
                $params[] = "fecha = :fecha";
            }
            if (isset($data->hora)) {
                $params[] = "hora = :hora";
            }
            if (isset($data->cajas)) {
                $params[] = "cajas = :cajas";
            }
            if (isset($data->cantidad)) {
                $params[] = "cantidad = :cantidad";
            }
            if (isset($data->status)) {
                $params[] = "status = :status";
            }
            if (isset($data->notas)) {
                $params[] = "notas = :notas";
            }
            if (isset($data->foto_url)) {
                $params[] = "foto_url = :foto_url";
            }
            
            $query .= implode(", ", $params);
            $query .= " WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            
            // Vincular parámetros
            $stmt->bindParam(':id', $id);
            
            if (isset($data->cliente)) {
                $cliente = htmlspecialchars(strip_tags($data->cliente));
                $stmt->bindParam(':cliente', $cliente);
            }
            if (isset($data->telefono)) {
                $telefono = htmlspecialchars(strip_tags($data->telefono));
                $stmt->bindParam(':telefono', $telefono);
            }
            if (isset($data->direccion)) {
                $direccion = htmlspecialchars(strip_tags($data->direccion));
                $stmt->bindParam(':direccion', $direccion);
            }
            if (isset($data->orden)) {
                $orden = htmlspecialchars(strip_tags($data->orden));
                $stmt->bindParam(':orden', $orden);
            }
            if (isset($data->fecha)) {
                $fecha = htmlspecialchars(strip_tags($data->fecha));
                $stmt->bindParam(':fecha', $fecha);
            }
            if (isset($data->hora)) {
                $hora = htmlspecialchars(strip_tags($data->hora));
                $stmt->bindParam(':hora', $hora);
            }
            if (isset($data->cajas)) {
                $cajas = intval($data->cajas);
                $stmt->bindParam(':cajas', $cajas);
            }
            if (isset($data->cantidad)) {
                $cantidad = intval($data->cantidad);
                $stmt->bindParam(':cantidad', $cantidad);
            }
            if (isset($data->status)) {
                $status = htmlspecialchars(strip_tags($data->status));
                $stmt->bindParam(':status', $status);
            }
            if (isset($data->notas)) {
                $notas = htmlspecialchars(strip_tags($data->notas));
                $stmt->bindParam(':notas', $notas);
            }
            if (isset($data->foto_url)) {
                $foto_url = htmlspecialchars(strip_tags($data->foto_url));
                $stmt->bindParam(':foto_url', $foto_url);
            }
            
            if ($stmt->execute()) {
                return [
                    'status' => 'success',
                    'message' => 'Orden actualizada correctamente',
                    'data' => [
                        'id' => $id
                    ]
                ];
            }
            
            return [
                'status' => 'error',
                'message' => 'No se pudo actualizar la orden',
                'data' => null
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al actualizar la orden: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Eliminar una orden
     * @param int $id
     * @return array
     */
    public function delete($id) {
        try {
            $query = "DELETE FROM entregas WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            
            if ($stmt->execute()) {
                return [
                    'status' => 'success',
                    'message' => 'Orden eliminada correctamente',
                    'data' => null
                ];
            }
            
            return [
                'status' => 'error',
                'message' => 'No se pudo eliminar la orden',
                'data' => null
            ];
        } catch (PDOException $e) {
            return [
                'status' => 'error',
                'message' => 'Error al eliminar la orden: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    
    /**
     * Subir una foto para una orden
     * @return array
     */
    public function uploadPhoto() {
        try {
            // Verificar si se recibió un archivo
            if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                return [
                    'status' => 'error',
                    'message' => 'No se recibió ninguna imagen o hubo un error en la carga',
                    'data' => null
                ];
            }
            
            // Verificar si se recibió el ID de la orden
            if (!isset($_POST['orderId'])) {
                return [
                    'status' => 'error',
                    'message' => 'No se especificó el ID de la orden',
                    'data' => null
                ];
            }
            
            $orderId = htmlspecialchars(strip_tags($_POST['orderId']));
            
            // Verificar que la orden exista
            $query = "SELECT id FROM entregas WHERE orden = :orden";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':orden', $orderId);
            $stmt->execute();
            
            if ($stmt->rowCount() === 0) {
                return [
                    'status' => 'error',
                    'message' => 'La orden especificada no existe',
                    'data' => null
                ];
            }
            
            // Crear directorio para fotos si no existe
            $uploadDir = UPLOAD_DIR . 'orders/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Obtener información del archivo
            $file = $_FILES['photo'];
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileError = $file['error'];
            
            // Obtener extensión del archivo
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Extensiones permitidas
            $allowedExts = ['jpg', 'jpeg', 'png'];
            
            // Validar extensión
            if (!in_array($fileExt, $allowedExts)) {
                return [
                    'status' => 'error',
                    'message' => 'Formato de archivo no permitido. Use JPG, JPEG o PNG',
                    'data' => null
                ];
            }
            
            // Validar tamaño (máximo 5MB)
            if ($fileSize > 5000000) {
                return [
                    'status' => 'error',
                    'message' => 'El archivo es demasiado grande. Máximo 5MB',
                    'data' => null
                ];
            }
            
            // Generar nombre único para el archivo
            $newFileName = 'order_' . $orderId . '_' . time() . '.' . $fileExt;
            $destination = $uploadDir . $newFileName;
            
            // Mover el archivo
            if (move_uploaded_file($fileTmpName, $destination)) {
                // Crear URL relativa para la base de datos
                $relativeUrl = 'uploads/orders/' . $newFileName;
                
                // Actualizar la orden con la URL de la foto
                $query = "UPDATE entregas SET foto_url = :foto_url WHERE orden = :orden";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':foto_url', $relativeUrl);
                $stmt->bindParam(':orden', $orderId);
                
                if ($stmt->execute()) {
                    return [
                        'status' => 'success',
                        'message' => 'Foto subida correctamente',
                        'data' => [
                            'photoUrl' => $relativeUrl
                        ]
                    ];
                } else {
                    // Si no se pudo actualizar la base de datos, eliminar el archivo
                    unlink($destination);
                    
                    return [
                        'status' => 'error',
                        'message' => 'Error al actualizar la información de la orden',
                        'data' => null
                    ];
                }
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Error al guardar el archivo',
                    'data' => null
                ];
            }
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Error al procesar la foto: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
}