<?php
session_start();
require_once '../config/db.php';
require_once '../models/Usuario.php';

$usuario = new Usuario($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $resultado = $usuario->cadastrar($nome, $email, $senha);

    if ($resultado === true) {
        header("Location: ../models/login.php?sucesso=1");
        exit;
    } else {
        $erro = $resultado; // mensagem de erro
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Destravei</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Cadastro de Aluno</h2>

    <?php if (isset($erro)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $erro; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="cadastro.php">
        <div class="mb-3">
            <input type="text" name="nome" placeholder="Nome" required class="form-control">
        </div>
        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" required class="form-control">
        </div>
        <div class="mb-3">
            <input type="password" name="senha" placeholder="Senha" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Cadastrar</button>
    </form>

    <p class="mt-3">Já tem conta? <a href="../models/login.php">Faça login aqui</a></p>
</body>
</html>
