<?php
require_once __DIR__ . '/../Database/Connection.php';

class PedidoRepository {

    private PDO $db;

    public function __construct() {
        $this->db = Connection::get();
    }

    public function findByUsuario(int $usuarioId): array {
        $stmt = $this->db->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // NUEVO: Método para obtener todos los pedidos (para admin)
    public function findAll(int $limit = null): array {
        $sql = "SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email 
                FROM pedidos p
                LEFT JOIN usuarios u ON p.usuario_id = u.id
                ORDER BY p.fecha DESC";
        
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
        }
        
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // NUEVO: Método para obtener pedido por ID con detalles
    public function findByIdWithDetalles(int $pedidoId): ?array {
        $stmt = $this->db->prepare("
            SELECT p.*, u.nombre as usuario_nombre, u.email 
            FROM pedidos p
            LEFT JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.id = ?
        ");
        $stmt->execute([$pedidoId]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($pedido) {
            // Obtener detalles del pedido
            $stmt = $this->db->prepare("
                SELECT pd.*, pr.nombre as producto_nombre, pr.imagen
                FROM pedido_detalle pd
                LEFT JOIN productos pr ON pd.producto_id = pr.id
                WHERE pd.pedido_id = ?
            ");
            $stmt->execute([$pedidoId]);
            $pedido['detalles'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return $pedido;
    }
    
    // NUEVO: Método para actualizar estado del pedido
    public function updateEstado(int $pedidoId, string $estado): bool {
        $stmt = $this->db->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        return $stmt->execute([$estado, $pedidoId]);
    }
    
    // NUEVO: Método para obtener estadísticas de pedidos
    public function getEstadisticas(): array {
        $hoy = date('Y-m-d');
        
        // Pedidos hoy
        $stmt = $this->db->prepare("SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as ventas FROM pedidos WHERE DATE(fecha) = ?");
        $stmt->execute([$hoy]);
        $hoy = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Pedidos pendientes
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'");
        $stmt->execute();
        $pendientes = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Total ventas
        $stmt = $this->db->query("SELECT COALESCE(SUM(total), 0) as total FROM pedidos");
        $totalVentas = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return [
            'pedidos_hoy' => $hoy['total'] ?? 0,
            'ventas_hoy' => $hoy['ventas'] ?? 0,
            'pedidos_pendientes' => $pendientes['total'] ?? 0,
            'ventas_totales' => $totalVentas['total'] ?? 0
        ];
    }
}