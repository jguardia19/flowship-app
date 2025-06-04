<?php
/**
 * Configuración de la base de datos
 */

class Database {
    // Credenciales de la base de datos
    private $host = 'localhost';
    private $db_name = 'u585681354_supernova';
    private $username = 'u585681354_supernova';
    private $password = 'Grupo123168*';
    private $conn;

    
    /**
     * Obtener la conexión a la base de datos
     * @return PDO
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}