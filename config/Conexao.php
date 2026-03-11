<?php
class Conexao {
    private static $instance;
    private $conn;

    private function __construct() {
        $this->conn = new PDO("mysql:host=localhost;dbname=tarefas", "root", "");
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Conexao();
        }
        return self::$instance->conn;
    }
}