<?php
session_start();
require_once __DIR__ . "/../models/Tarefas.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

/* CRIAR */
if (isset($_POST['acao']) && $_POST['acao'] == 'criar') {

    Tarefa::criar(
        $usuario_id,
        $_POST['titulo'],
        $_POST['descricao'],
        $_POST['data_vencimento'],
        $_POST['prioridade']
    );
}

/* EDITAR FORM */
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {

    $tarefa = Tarefa::buscarPorId($_GET['id'], $usuario_id);

    require "../Views/editar.php";
    exit;
}

/* ATUALIZAR */
if (isset($_POST['acao']) && $_POST['acao'] == "editar") {

    Tarefa::atualizar(
        $_POST['id'],
        $usuario_id,
        $_POST['titulo'],
        $_POST['descricao'],
        $_POST['data_vencimento'],
        $_POST['prioridade']
    );
}

/* CONCLUIR */
if (isset($_GET['acao']) && $_GET['acao'] == 'concluir') {
    Tarefa::concluir($_GET['id'], $usuario_id);
}

/* REABRIR */
if (isset($_GET['acao']) && $_GET['acao'] == 'reabrir') {
    Tarefa::reabrir($_GET['id'], $usuario_id);
}

/* EXCLUIR */
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    Tarefa::excluir($_GET['id'], $usuario_id);
}

header("Location: ../Views/dashboard.php");
exit;