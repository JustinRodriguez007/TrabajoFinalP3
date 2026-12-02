
<?php

class Database
{
    private $host = "localhost";
    private $dbname = "dblibreria";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";

    public function connect()
    {
        try {
            $dsn = "mysql:host=" . $this->host .
                   ";dbname=" . $this->dbname .
                   ";charset=" . $this->charset;

            $conexion = new PDO(
                $dsn,
                $this->username,
                $this->password
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conexion->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $conexion->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

            return $conexion;

        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
