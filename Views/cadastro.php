<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-body p-4">

<h3 class="text-center mb-4">
<i class="bi bi-person-plus-fill text-success"></i> Cadastro
</h3>

<form method="POST" action="../controllers/AuthController.php">

<div class="mb-3">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control rounded-3" placeholder="Digite seu nome" required>
</div>

<div class="mb-3">
<label class="form-label">E-mail</label>
<input type="email" name="email" class="form-control rounded-3" placeholder="Digite seu email" required>
</div>

<div class="mb-3">
<label class="form-label">Senha</label>
<input type="password" name="senha" class="form-control rounded-3" placeholder="Digite sua senha" required>
</div>

<div class="d-grid mt-3">
<button type="submit" name="cadastrar" class="btn btn-success rounded-3">
<i class="bi bi-check-circle"></i> Cadastrar
</button>
</div>

<div class="text-center mt-4">
<a href="../public/index.php" class="text-decoration-none">
<i class="bi bi-arrow-left"></i> Voltar para login
</a>
</div>

</form>

</div>
</div>

</div>

</div>

</div>

</body>
</html>