
<?php
require_once __DIR__ . '/../Database/Connection.php';

class VarianteRepository {

    private PDO $db;

    public function __construct(){
        $this->db = Connection::get();
    }

    public function findByProducto(int $productoId): array {
        $stmt = $this->db->prepare("SELECT * FROM producto_variantes WHERE producto_id=?");
        $stmt->execute([$productoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM producto_variantes WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function updateStock(int $id,int $stock): bool {
        $stmt = $this->db->prepare("UPDATE producto_variantes SET stock=? WHERE id=?");
        return $stmt->execute([$stock,$id]);
    }
}
