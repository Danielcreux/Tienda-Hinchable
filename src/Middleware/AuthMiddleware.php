<?php
class AuthMiddleware {
    public static function check(){
        session_start();
        if(!isset($_SESSION['usuario_id'])){
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            header("Location: login.php");
            exit;
        }
    }
    
    public static function checkAdmin(){
        session_start();
        if(!isset($_SESSION['usuario_id']) || !isset($_SESSION['es_admin']) || $_SESSION['es_admin'] !== true){
            header("Location: index.php");
            exit;
        }
    }
}