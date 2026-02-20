<?php

require_once __DIR__ . '/../Database/Connection.php';

class ProductoRepository {

    private PDO $db;

    public function __construct() {
        $this->db = Connection::get();
    }

    /*
    |--------------------------------------------------------------------------
    | Obtener todos los productos con su categoría
    |--------------------------------------------------------------------------
    */
    public function findAll(): array {

        $sql = "
            SELECT p.*, c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id
            ORDER BY p.id DESC
        ";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Buscar producto por ID
    |--------------------------------------------------------------------------
    */
    public function findById(int $id): ?array {

        $stmt = $this->db->prepare("
            SELECT p.*, c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id
            WHERE p.id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Buscar por categoría
    |--------------------------------------------------------------------------
    */
    public function findByCategoria(string $categoria): array {

        $stmt = $this->db->prepare("
            SELECT p.*, c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id
            WHERE c.nombre = ?
        ");

        $stmt->execute([$categoria]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Buscar por nombre (buscador)
    |--------------------------------------------------------------------------
    */
    public function buscar(string $texto): array {

        $stmt = $this->db->prepare("
            SELECT p.*, c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id
            WHERE p.nombre LIKE ?
        ");

        $stmt->execute(['%' . $texto . '%']);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Crear producto
    |--------------------------------------------------------------------------
    */
    public function create(array $data): bool {

        $stmt = $this->db->prepare("
            INSERT INTO productos
            (nombre, descripcion, precio, stock, categoria_id, imagen)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['stock'],
            $data['categoria_id'],
            $data['imagen']
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Actualizar producto
    |--------------------------------------------------------------------------
    */
    public function update(int $id, array $data): bool {

        $stmt = $this->db->prepare("
            UPDATE productos
            SET nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria_id = ?, imagen = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['stock'],
            $data['categoria_id'],
            $data['imagen'],
            $id
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Actualizar solo stock (usado por PedidoService)
    |--------------------------------------------------------------------------
    */
    public function updateStock(int $id, int $nuevoStock): bool {

        $stmt = $this->db->prepare("
            UPDATE productos
            SET stock = ?
            WHERE id = ?
        ");

        return $stmt->execute([$nuevoStock, $id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Eliminar producto
    |--------------------------------------------------------------------------
    */
    public function delete(int $id): bool {

        $stmt = $this->db->prepare("
            DELETE FROM productos WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

}
