
<?php

class Titulo
{
    private PDO $db;

    private $id_titulo;
    private $titulo;
    private $tipo;
    private $id_pub;
    private $precio;
    private $avance;
    private $total_ventas;
    private $notas;
    private $fecha_pub;
    private $contrato;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todos los títulos junto al nombre del publicador
    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Buscar un título por su ID
    public function getById($id)
    {
        $sql = "SELECT * FROM titulos WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Obtener publicadores para el formulario
    public function getPublicadores(): array
    {
        $sql = "SELECT id_pub, nombre_pub
                FROM publicadores
                ORDER BY nombre_pub ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Registrar un título
    public function create($datos): bool
    {
        $sql = "INSERT INTO titulos (
                    id_titulo,
                    titulo,
                    tipo,
                    id_pub,
                    precio,
                    avance,
                    total_ventas,
                    notas,
                    fecha_pub,
                    contrato
                ) VALUES (
                    :id_titulo,
                    :titulo,
                    :tipo,
                    :id_pub,
                    :precio,
                    :avance,
                    :total_ventas,
                    :notas,
                    :fecha_pub,
                    :contrato
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_titulo' => trim($datos['id_titulo']),
            ':titulo' => trim($datos['titulo']),
            ':tipo' => trim($datos['tipo']),
            ':id_pub' => trim($datos['id_pub']),
            ':precio' => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance' => $datos['avance'] !== '' ? $datos['avance'] : null,
            ':total_ventas' => $datos['total_ventas'] !== '' ? $datos['total_ventas'] : null,
            ':notas' => trim($datos['notas']),
            ':fecha_pub' => $datos['fecha_pub'] . ' 00:00:00',
            ':contrato' => trim($datos['contrato'])
        ]);
    }

    // Actualizar un título
    public function update($id, $datos): bool
    {
        $sql = "UPDATE titulos SET
                    titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo' => trim($datos['titulo']),
            ':tipo' => trim($datos['tipo']),
            ':id_pub' => trim($datos['id_pub']),
            ':precio' => $datos['precio'] !== '' ? $datos['precio'] : null,
            ':avance' => $datos['avance'] !== '' ? $datos['avance'] : null,
            ':total_ventas' => $datos['total_ventas'] !== '' ? $datos['total_ventas'] : null,
            ':notas' => trim($datos['notas']),
            ':fecha_pub' => $datos['fecha_pub'] . ' 00:00:00',
            ':contrato' => trim($datos['contrato']),
            ':id' => $id
        ]);
    }

    // Eliminar un título
    public function delete($id): bool
    {
        $sql = "DELETE FROM titulos WHERE id_titulo = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);

        return $stmt->execute();
    }
}
