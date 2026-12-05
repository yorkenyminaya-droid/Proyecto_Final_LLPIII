<?php
// esata clase utiliza POD para gestionar la conexion con MYSql
class Database {
    // Credenciales (actualizar al desplegar en InfinityFree)
    private string $host = "localhost";
    private string $dbname = "dblibreria";
    private string $user = "root";
    private string $password = "";
    private string $charset = "utf8mb4";
    private ?PDO $conn = null;

    public function getConnection(): ?PDO {
        // reutiliza la conexion abierta
        if ($this->conn !== null) {
            return $this->conn;
        }

        // esta es una cadena de conexion de errores 
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // envia ecepciones si se encuentran errores
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve resultados como array asociativo
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa consultas preparadas reales (más seguro
        ];

        // intenta reconectar y muestra un error si se detiene o falla el Script
        try {
            $this->conn = new PDO($dsn, $this->user, $this->password, $options);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()));
        }

        return $this->conn; // devuelve la conexion para consultar
    }
}
