<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id'])) {
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8"><title>Acesso restrito</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css"></head><body class="container mt-5">
    <div class="alert alert-warning">Você não possui acesso a esta aula.<br>É necessário ter cadastro para continuar.</div>
    <a href="../paginas/cadastro.php" class="btn btn-success">Criar Cadastro</a>
    <a href="../index.php" class="btn btn-secondary">Voltar para Início</a></body></html>'; exit;
}

$sql = "INSERT INTO usuarios_logins (usuario_id, data_login, ip, navegador, aula) 
        VALUES (:usuario_id, NOW(), :ip, :navegador, :aula)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":usuario_id" => $_SESSION['usuario_id'],
    ":ip" => $_SERVER['REMOTE_ADDR'],
    ":navegador" => $_SERVER['HTTP_USER_AGENT'],
    ":aula" => "História do Computador"
]);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>História do Computador</title>
<link rel="stylesheet" href="../css/bootstrap.min.css"></head>
<body class="container mt-4">
<h2>História do Computador</h2>
<video width="60%" controls>
  <source src="../audiovisual/computador.mp4" type="video/mp4">
  Seu navegador não suporta vídeo HTML5.
</video>
<p>Conheça a evolução dos computadores, dos primeiros dispositivos mecânicos às máquinas modernas.</p>
<a href="../paginas/aulas.php" class="btn btn-primary mt-3">Voltar para Aulas</a>
<a href="../models/logout.php" class="btn btn-danger mt-3">Sair</a>
</body></html>
