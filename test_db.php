
<?php

require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->connect();

    echo "¡CONEXION EXITOSA!";
    echo "<br>";
    echo "BookManager esta conectado a MySQL.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
