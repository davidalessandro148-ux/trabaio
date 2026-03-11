<?php
require_once __DIR__ . "/../config/Conexao.php";

class Tarefa{

/* CRIAR TAREFA */
public static function criar($usuario_id,$titulo,$descricao,$data,$prioridade){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
INSERT INTO tarefas (usuario_id,titulo,descricao,data_vencimento,prioridade,status)
VALUES (?,?,?,?,?,'pendente')
");

return $stmt->execute([
$usuario_id,
$titulo,
$descricao,
$data,
$prioridade
]);

}


/* LISTAR TAREFAS DO USUARIO */
public static function listar($usuario_id){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
SELECT * FROM tarefas
WHERE usuario_id = ?
ORDER BY data_vencimento ASC
");

$stmt->execute([$usuario_id]);

return $stmt->fetchAll(PDO::FETCH_ASSOC);

}


/* BUSCAR POR ID */
public static function buscarPorId($id,$usuario_id){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
SELECT * FROM tarefas
WHERE id = ? AND usuario_id = ?
");

$stmt->execute([$id,$usuario_id]);

return $stmt->fetch(PDO::FETCH_ASSOC);

}


/* ATUALIZAR TAREFA */
public static function atualizar($id,$usuario_id,$titulo,$descricao,$data,$prioridade){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
UPDATE tarefas
SET titulo=?, descricao=?, data_vencimento=?, prioridade=?
WHERE id=? AND usuario_id=?
");

return $stmt->execute([
$titulo,
$descricao,
$data,
$prioridade,
$id,
$usuario_id
]);

}


/* CONCLUIR */
public static function concluir($id,$usuario_id){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
UPDATE tarefas
SET status='concluida'
WHERE id=? AND usuario_id=?
");

return $stmt->execute([$id,$usuario_id]);

}


/* REABRIR */
public static function reabrir($id,$usuario_id){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
UPDATE tarefas
SET status='pendente'
WHERE id=? AND usuario_id=?
");

return $stmt->execute([$id,$usuario_id]);

}


/* EXCLUIR */
public static function excluir($id,$usuario_id){

$conn = Conexao::getInstance();

$stmt = $conn->prepare("
DELETE FROM tarefas
WHERE id=? AND usuario_id=?
");

return $stmt->execute([$id,$usuario_id]);

}

}