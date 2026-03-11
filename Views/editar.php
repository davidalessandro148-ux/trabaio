<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar tarefa</title>

<link href="../public/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(135deg,#4facfe,#00f2fe);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family: Arial, Helvetica, sans-serif;
}

.card{
width:450px;
padding:30px;
background:white;
border:none;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h3{
text-align:center;
margin-bottom:25px;
color:#333;
font-weight:bold;
}

label{
font-weight:600;
margin-bottom:5px;
color:#444;
}

input, textarea, select{
border:1px solid #ddd;
border-radius:6px;
padding:8px;
width:100%;
margin-bottom:15px;
transition:0.3s;
}

input:focus, textarea:focus, select:focus{
border-color:#4facfe;
box-shadow:0 0 5px rgba(79,172,254,0.5);
outline:none;
}

textarea{
resize:none;
height:90px;
}

.btn-area{
display:flex;
justify-content:space-between;
align-items:center;
margin-top:10px;
}

button{
background:#28a745;
color:white;
border:none;
padding:10px 18px;
border-radius:6px;
font-weight:bold;
transition:0.3s;
}

button:hover{
background:#218838;
}

a{
text-decoration:none;
color:#dc3545;
font-weight:bold;
}

a:hover{
text-decoration:underline;
}

</style>
</head>

<body>

<div class="card">

<h3>✏️ Editar tarefa</h3>

<form method="POST" action="../controllers/tarefacontroller.php">

<input type="hidden" name="acao" value="editar">
<input type="hidden" name="id" value="<?= $tarefa['id'] ?>">

<label>Título</label>
<input name="titulo" value="<?= $tarefa['titulo'] ?>">

<label>Descrição</label>
<textarea name="descricao"><?= $tarefa['descricao'] ?></textarea>

<label>Data</label>
<input type="datetime-local" name="data_vencimento" value="<?= $tarefa['data_vencimento'] ?>">

<label>Prioridade</label>
<select name="prioridade">
<option <?= $tarefa['prioridade']=="Baixa"?"selected":"" ?>>Baixa</option>
<option <?= $tarefa['prioridade']=="Media"?"selected":"" ?>>Média</option>
<option <?= $tarefa['prioridade']=="Alta"?"selected":"" ?>>Alta</option>
</select>

<div class="btn-area">
<button>Salvar</button>
<a href="dashboard.php">Cancelar</a>
</div>

</form>

</div>

</body>
</html>