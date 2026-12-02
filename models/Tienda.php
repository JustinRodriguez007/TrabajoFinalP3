
<?php

class Tienda
{
    private $id_tienda;
    private $nombre_tienda;
    private $direcc_tienda;
    private $ciudad;
    private $estado;
    private $pais;
    private $cod_postal;
    private $terminos;

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todas las tiendas
    public function getAll(): array
    {
        $sql = "SELECT * FROM tiendas ORDER BY nombre_tienda ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Obtener una tienda por su ID
    public function getById($id)
    {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Crear una tienda
    public function create($datos): bool
    {
        $sql = "INSERT INTO tiendas (
            id_tienda,
            nombre_tienda,
            direcc_tienda,
            ciudad,
            estado,
            pais,
            cod_postal,
            terminos
        ) VALUES (
            :id_tienda,
            :nombre_tienda,
            :direcc_tienda,
            :ciudad,
            :estado,
            :pais,
            :cod_postal,
            :terminos
        )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_tienda' => trim($datos['id_tienda']),
            ':nombre_tienda' => trim($datos['nombre_tienda']),
            ':direcc_tienda' => trim($datos['direcc_tienda']),
            ':ciudad' => trim($datos['ciudad']),
            ':estado' => trim($datos['estado']),
            ':pais' => trim($datos['pais']),
            ':cod_postal' => trim($datos['cod_postal']),
            ':terminos' => trim($datos['terminos'])
        ]);
    }

    // Actualizar una tienda
    public function update($id, $datos): bool
    {
        $sql = "UPDATE tiendas SET
            nombre_tienda = :nombre_tienda,
            direcc_tienda = :direcc_tienda,
            ciudad = :ciudad,
            estado = :estado,
            pais = :pais,
            cod_postal = :cod_postal,
            terminos = :terminos
            WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => trim($datos['nombre_tienda']),
            ':direcc_tienda' => trim($datos['direcc_tienda']),
            ':ciudad' => trim($datos['ciudad']),
            ':estado' => trim($datos['estado']),
            ':pais' => trim($datos['pais']),
            ':cod_postal' => trim($datos['cod_postal']),
            ':terminos' => trim($datos['terminos']),
            ':id' => $id
        ]);
    }

    // Eliminar una tienda
    public function delete($id): bool
    {
        $sql = "DELETE FROM tiendas WHERE id_tienda = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }
}
