<?php
class CarritoService {

    public function __construct(){
        if(session_status() === PHP_SESSION_NONE) session_start();
        if(!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];
    }

    public function add(int $varianteId, int $cantidad){
        if(isset($_SESSION['carrito'][$varianteId])){
            $_SESSION['carrito'][$varianteId] += $cantidad;
        } else {
            $_SESSION['carrito'][$varianteId] = $cantidad;
        }
    }

    public function remove(int $varianteId){
        unset($_SESSION['carrito'][$varianteId]);
    }

    public function update(int $varianteId, int $cantidad){
        if($cantidad <= 0) {
            unset($_SESSION['carrito'][$varianteId]);
        } else {
            $_SESSION['carrito'][$varianteId] = $cantidad;
        }
    }

    public function all(){
        return $_SESSION['carrito'];
    }

    public function clear(){
        $_SESSION['carrito'] = [];
    }
    
    public function contar(): int {
        return array_sum($_SESSION['carrito']);
    }
}