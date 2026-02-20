<?php
require_once __DIR__.'/../Database/Connection.php';

class UsuarioRepository {
    private PDO $db;
    
    public function __construct(){
        $this->db = Connection::get();
    }
    
    public function findByEmail(string $email){
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create(string $nombre, string $email): bool {
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, email) VALUES (?, ?)");
        return $stmt->execute([$nombre, $email]);
    }
    
    public function findAll(): array {
        return $this->db->query("SELECT * FROM usuarios ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
}