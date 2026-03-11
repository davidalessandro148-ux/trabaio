<?php
session_start();
require_once "../models/usuarios.php";

/* ===========================
   LOGIN
=========================== */
if (isset($_POST['acao']) && $_POST['acao'] == 'login') {

    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $usuario = Usuario::buscarPorEmail($email);

    

    if ($usuario && password_verify($senha, $usuario['senha'])) {

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];

        header("Location: http://localhost/tarefas-app/Views/dashboard.php");
        exit;

    } else {
        echo "Login inválido!";
    }
}


/* ===========================
   CADASTRO
=========================== */
if (isset($_POST['cadastrar'])) {

    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $resultado = Usuario::cadastrar($nome, $email, $senha);

    if ($resultado) {
        header("Location: ../Views/cadastro.php?sucesso=1");
        exit;
    } else {
        echo "Erro ao cadastrar!";
    }
}