<?php
class Tienda {
    private PDO $db;
    private string $table = "tiendas";

    private ?string $id_tienda = null;
    private ?string $nombre_tienda = null;
    private ?string $direcc_tienda = null;
    private ?string $ciudad = null;
    private ?string $estado = null;
    private ?string $cod_postal = null;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY nombre_tienda ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id_tienda = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function countAll(): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function create(array $datos): bool {
        $this->id_tienda     = trim($datos['id_tienda'] ?? '');
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad        = trim($datos['ciudad'] ?? '');
        $this->estado        = strtoupper(trim($datos['estado'] ?? ''));
        $this->cod_postal    = trim($datos['cod_postal'] ?? '');

        $sql = "INSERT INTO {$this->table} (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, cod_postal)
                VALUES (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :cod_postal)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda ?: null,
            ':ciudad'        => $this->ciudad ?: null,
            ':estado'        => $this->estado ?: null,
            ':cod_postal'    => $this->cod_postal ?: null,
        ]);
    }

    public function update(string $id, array $datos): bool {
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad        = trim($datos['ciudad'] ?? '');
        $this->estado        = strtoupper(trim($datos['estado'] ?? ''));
        $this->cod_postal    = trim($datos['cod_postal'] ?? '');

        $sql = "UPDATE {$this->table}
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    cod_postal = :cod_postal
                WHERE id_tienda = :id_tienda";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda ?: null,
            ':ciudad'        => $this->ciudad ?: null,
            ':estado'        => $this->estado ?: null,
            ':cod_postal'    => $this->cod_postal ?: null,
            ':id_tienda'     => $id,
        ]);
    }

    public function delete(string $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id_tienda = :id");
        return $stmt->execute([':id' => $id]);
    }
}
