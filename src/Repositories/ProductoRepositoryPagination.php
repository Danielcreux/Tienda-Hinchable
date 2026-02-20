<?php
require_once __DIR__.'/../Database/Connection.php';

class ProductoRepositoryPagination {
    private PDO $db;
    public function __construct(){
        $this->db = Connection::get();
    }
    public function paginate(int $limit,int $offset){
        $stmt = $this->db->prepare("SELECT * FROM productos LIMIT ? OFFSET ?");
        $stmt->bindValue(1,$limit,PDO::PARAM_INT);
        $stmt->bindValue(2,$offset,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function count(){
        return $this->db->query("SELECT COUNT(*) FROM productos")->fetchColumn();
    }
}