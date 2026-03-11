<?php
require_once "../config/Conexao.php";

class Usuario {

   public static function cadastrar($nome, $email, $senha) {

    $conn = Conexao::getInstance();

    $sql = "INSERT INTO usuarios (nome, email, senha)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    return $stmt->execute([$nome, $email, $senha]);
}

    public static function buscarPorEmail($email) {
        $conn = Conexao::getInstance();
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
   
}