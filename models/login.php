<?php
session_start();
require_once '../config/db.php'; // conexão com o banco

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Busca usuário pelo email
    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":email", $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica senha
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        // Cria sessão
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome']       = $usuario['nome'];
        $_SESSION['email']      = $usuario['email'];

        // ✅ Salva histórico de login
        $sql = "INSERT INTO usuarios_logins (usuario_id, ip, navegador) 
                VALUES (:usuario_id, :ip, :navegador)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":usuario_id", $usuario['id']);
        $stmt->bindValue(":ip", $_SERVER['REMOTE_ADDR']);        // IP do cliente
        $stmt->bindValue(":navegador", $_SERVER['HTTP_USER_AGENT']); // Navegador
        $stmt->execute();

        // Redireciona para dashboard (aulas)
        header("Location: ../paginas/aulas.php");
        exit;
    } else {
        $erro = "Email ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Destravei</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h2>Login do Aluno</h2>

    <!-- Mensagem de sucesso após cadastro -->
    <?php if (isset($_GET['sucesso']) && $_GET['sucesso'] == 1): ?>
        <div class="alert alert-success" role="alert">
            Cadastro realizado com sucesso! Faça login abaixo.
        </div>
    <?php endif; ?>

    <!-- Mensagem de erro -->
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $erro; ?>
        </div>
    <?php endif; ?>

    <!-- Formulário de login -->
    <form method="POST" action="login.php">
        <div class="mb-3">
            <input type="email" name="email" placeholder="Email" required class="form-control">
        </div>
        <div class="mb-3">
            <input type="password" name="senha" placeholder="Senha" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Entrar</button>
    </form>

</body>
</html>
