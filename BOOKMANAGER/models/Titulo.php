<?php
class Titulo {
    private PDO $db;
    private string $table = "titulos";

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(string $id): ?array {
        $sql = "SELECT t.*, p.nombre_pub
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                WHERE t.id_titulo = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function getPublicadores(): array {
        $stmt = $this->db->prepare(
            "SELECT id_pub, nombre_pub
             FROM publicadores
             ORDER BY nombre_pub ASC"
        );

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$this->table}"
        );

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public function create(array $datos): bool {
        $id_titulo = strtoupper(trim($datos['id_titulo'] ?? ''));
        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? 'general');
        $id_pub = !empty($datos['id_pub']) ? trim($datos['id_pub']) : null;

        $precio = ($datos['precio'] ?? '') !== ''
            ? (float)$datos['precio'] : null;

        $avance = ($datos['avance'] ?? '') !== ''
            ? (float)$datos['avance'] : 0.00;

        $total_ventas = ($datos['total_ventas'] ?? '') !== ''
            ? (int)$datos['total_ventas'] : 0;

        $notas = trim($datos['notas'] ?? '');
        $fecha_pub = !empty($datos['fecha_pub'])
            ? $datos['fecha_pub'] : date('Y-m-d');

        $portada = !empty($datos['portada'])
            ? $datos['portada'] : null;

        $sql = "INSERT INTO {$this->table} (
                    id_titulo,
                    titulo,
                    tipo,
                    id_pub,
                    precio,
                    avance,
                    total_ventas,
                    notas,
                    fecha_pub,
                    portada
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
                    :portada
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_titulo' => $id_titulo,
            ':titulo' => $titulo,
            ':tipo' => $tipo,
            ':id_pub' => $id_pub,
            ':precio' => $precio,
            ':avance' => $avance,
            ':total_ventas' => $total_ventas,
            ':notas' => $notas ?: null,
            ':fecha_pub' => $fecha_pub,
            ':portada' => $portada
        ]);
    }

    public function update(string $id, array $datos): bool {
        $titulo = trim($datos['titulo'] ?? '');
        $tipo = trim($datos['tipo'] ?? 'general');

        $id_pub = !empty($datos['id_pub'])
            ? trim($datos['id_pub'])
            : null;

        $precio = ($datos['precio'] ?? '') !== ''
            ? (float)$datos['precio']
            : null;

        $avance = ($datos['avance'] ?? '') !== ''
            ? (float)$datos['avance']
            : 0.00;

        $total_ventas = ($datos['total_ventas'] ?? '') !== ''
            ? (int)$datos['total_ventas']
            : 0;

        $notas = trim($datos['notas'] ?? '');

        $fecha_pub = !empty($datos['fecha_pub'])
            ? $datos['fecha_pub']
            : date('Y-m-d');

        // Si no se sube otra imagen, se conserva la portada anterior.
        $portada = $datos['portada'] ?? null;

        $sql = "UPDATE {$this->table}
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    portada = COALESCE(:portada, portada)
                WHERE id_titulo = :id_titulo";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo' => $titulo,
            ':tipo' => $tipo,
            ':id_pub' => $id_pub,
            ':precio' => $precio,
            ':avance' => $avance,
            ':total_ventas' => $total_ventas,
            ':notas' => $notas ?: null,
            ':fecha_pub' => $fecha_pub,
            ':portada' => $portada,
            ':id_titulo' => $id
        ]);
    }

    public function delete(string $id): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table}
             WHERE id_titulo = :id"
        );

        return $stmt->execute([':id' => $id]);
    }
}