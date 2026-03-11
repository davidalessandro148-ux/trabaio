<?php
session_start();
require_once "../models/Tarefas.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/index.php");
    exit;
}

$tarefas = Tarefa::listar($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title>Minhas Tarefas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .card{
border:none;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.badge{
font-size:13px;
padding:6px 10px;
}

.btn-sm{
border-radius:6px;
}
body{
background:#f4f6f9;
}
.card{
border:none;
border-radius:12px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
<i class="bi bi-list-check"></i>
Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome']); ?>
</h2>

<a href="../public/logout.php" class="btn btn-danger">
<i class="bi bi-box-arrow-right"></i> Sair
</a>

</div>


<div class="row">

<!-- FORM TAREFA -->

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h5 class="mb-3">
<i class="bi bi-plus-circle"></i> Nova tarefa
</h5>

<form method="POST" action="../controllers/tarefacontroller.php">

<input type="hidden" name="acao" value="criar">

<input class="form-control mb-2" name="titulo" placeholder="Título" required>

<textarea class="form-control mb-2" name="descricao" placeholder="Descrição"></textarea>

<input class="form-control mb-2" type="datetime-local" name="data_vencimento">

<select class="form-control mb-3" name="prioridade">
<option value="baixa">Baixa</option>
<option value="media">Média</option>
<option value="alta">Alta</option>
</select>

<button class="btn btn-success w-100">
<i class="bi bi-check"></i> Adicionar
</button>

</form>

</div>
</div>

</div>


<!-- LISTA DE TAREFAS -->

<div class="col-md-8">

<div class="card shadow">

<div class="card-body">

<h5 class="mb-4">
<i class="bi bi-card-checklist"></i> Minhas tarefas
</h5>


<!-- PENDENTES -->

<h6 class="text-muted">Pendentes</h6>

<?php
$temPendentes = false;

foreach($tarefas as $tarefa):

if($tarefa['status'] == 'pendente'):

$temPendentes = true;
?>

<div class="border rounded p-3 mb-3 bg-light">

<strong><?php echo htmlspecialchars($tarefa['titulo']); ?></strong>

<p class="mb-1 text-muted">
<?php echo htmlspecialchars($tarefa['descricao']); ?>
</p>

<small class="text-muted">
<?php 
echo date('d/m/Y H:i', strtotime($tarefa['data_vencimento']));
?>
</small>

<br><br>

<span class="badge bg-warning">
<?php echo $tarefa['prioridade']; ?>
</span>

<div class="mt-2">

<a href="../controllers/tarefacontroller.php?acao=editar&id=<?= $tarefa['id'] ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="../controllers/tarefacontroller.php?acao=concluir&id=<?= $tarefa['id'] ?>" class="btn btn-success btn-sm">
✔
</a>

<a href="../controllers/tarefacontroller.php?acao=excluir&id=<?= $tarefa['id'] ?>" class="btn btn-danger btn-sm">
🗑
</a>

</div>

</div>

<?php
endif;
endforeach;

if(!$temPendentes){
echo "<p class='text-muted'>Nenhuma tarefa pendente.</p>";
}
?>


<!-- CONCLUÍDAS -->

<h6 class="text-muted mt-4">Concluídas</h6>

<?php
$temConcluidas = false;

foreach($tarefas as $tarefa):

if($tarefa['status'] == 'concluida'):

$temConcluidas = true;
?>

<div class="border rounded p-3 mb-3 bg-light">

<strong><?php echo htmlspecialchars($tarefa['titulo']); ?></strong>

<p class="mb-1 text-muted">
<?php echo htmlspecialchars($tarefa['descricao']); ?>
</p>

<small class="text-muted">
<?php echo $tarefa['data_vencimento']; ?>
</small>

<br><br>

<span class="badge bg-success">
Concluída
</span>

<div class="mt-2">

<a href="../controllers/tarefacontroller.php?acao=excluir&id=<?php echo $tarefa['id']; ?>"
class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i>
</a>

</div>

</div>

<?php
endif;
endforeach;

if(!$temConcluidas){
echo "<p class='text-muted'>Nenhuma tarefa concluída.</p>";
}
?>

</div>
</div>

</div>

</div>

</div>

</body>
</html>
