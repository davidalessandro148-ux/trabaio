<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>

<title>Login - Gerenciador de Tarefas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row vh-100 justify-content-center align-items-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">Login</h3>

<form method="POST" action="../controllers/AuthController.php">

<input type="hidden" name="acao" value="login">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" placeholder="Digite seu email" required>
</div>

<div class="mb-3">
<label>Senha</label>
<input type="password" name="senha" class="form-control" placeholder="Digite sua senha" required>
</div>

<div class="d-grid">
<button class="btn btn-primary">Entrar</button>
</div>

</form>

<div class="text-center mt-3">
<a href="../Views/cadastro.php">Criar conta</a>
</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>