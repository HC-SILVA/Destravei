<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Busca logins e aulas assistidas
$sql = "SELECT data_login, ip, navegador, aula 
        FROM usuarios_logins 
        WHERE usuario_id = :usuario_id 
        ORDER BY data_login DESC";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":usuario_id", $_SESSION['usuario_id']);
$stmt->execute();
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Histórico de Acessos e Aulas Assistidas</h2>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Data/Hora</th>
            <th>IP</th>
            <th>Navegador</th>
            <th>Aula Assistida</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($registros as $registro): ?>
        <tr>
            <td><?php echo $registro['data_login']; ?></td>
            <td><?php echo $registro['ip']; ?></td>
            <td><?php echo $registro['navegador']; ?></td>
            <td><?php echo $registro['aula'] ? $registro['aula'] : '-'; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="aulas.php" class="btn btn-primary mt-3">Voltar para Aulas</a>
<a href="../models/logout.php" class="btn btn-danger mt-3">Sair</a>

</body>
</html>
