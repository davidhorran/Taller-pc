<?php
// php/conexion.php

class Database {
    private $host = 'localhost';
    private $db_name = 'taller_pc';
    private $username = 'root';
    private $password = '';
    private $conn;

    // Conexión a la base de datos
    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("SET NAMES 'utf8'");
        } catch(PDOException $e) {
            error_log('Error de conexión: ' . $e->getMessage());
            die('Error al conectar con la base de datos. Por favor, intente más tarde.');
        }

        return $this->conn;
    }

    // Método para ejecutar consultas con parámetros
    public function executeQuery($sql, $params = []) {
        try {
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            error_log('Error en consulta: ' . $e->getMessage() . ' SQL: ' . $sql);
            return false;
        }
    }
}

// Función helper para obtener la conexión
function getDBConnection() {
    $database = new Database();
    return $database->connect();
}
?>