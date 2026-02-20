<?php
require_once __DIR__.'/../Database/Connection.php';
require_once __DIR__.'/../Repositories/VarianteRepository.php';
require_once __DIR__.'/../Repositories/ProductoRepository.php';

class PedidoService {

    private PDO $db;
    private VarianteRepository $varianteRepo;
    private ProductoRepository $productoRepo;

    public function __construct() {
        $this->db = Connection::get();
        $this->varianteRepo = new VarianteRepository();
        $this->productoRepo = new ProductoRepository();
    }

    public function confirmarPedido(int $usuarioId, array $carrito): void {
        $this->db->beginTransaction();

        try {
            // Crear pedido
            $stmt = $this->db->prepare("INSERT INTO pedidos (usuario_id, total) VALUES (?, 0)");
            $stmt->execute([$usuarioId]);
            $pedidoId = $this->db->lastInsertId();
            $total = 0;

            // Procesar cada variante del carrito
            foreach($carrito as $varianteId => $cantidad) {
                $variante = $this->varianteRepo->findById($varianteId);
                
                if(!$variante || $variante['stock'] < $cantidad) {
                    throw new Exception("Stock insuficiente para la variante seleccionada");
                }

                $producto = $this->productoRepo->findById($variante['producto_id']);
                $subtotal = $variante['precio'] * $cantidad;
                $total += $subtotal;

                // Insertar detalle del pedido
                $stmt = $this->db->prepare("
                    INSERT INTO pedido_detalle 
                    (pedido_id, producto_id, cantidad, precio_unitario, subtotal) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $pedidoId,
                    $producto['id'],
                    $cantidad,
                    $variante['precio'],
                    $subtotal
                ]);

                // Actualizar stock de la variante
                $this->varianteRepo->updateStock($varianteId, $variante['stock'] - $cantidad);
            }

            // Actualizar total del pedido
            $stmt = $this->db->prepare("UPDATE pedidos SET total = ? WHERE id = ?");
            $stmt->execute([$total, $pedidoId]);

            $this->db->commit();

        } catch(Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}