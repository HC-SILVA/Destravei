<?php
session_start();
require_once '../config/db.php';

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT a.titulo, ua.assistido_em 
        FROM usuarios_aulas ua
        JOIN aulas a ON ua.aula_id = a.id
        WHERE ua.usuario_id = :usuario_id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(":usuario_id", $usuario_id);
$stmt->execute();
$historico = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Minhas Aulas</h2>";
foreach ($historico as $h) {
    echo "<p>{$h['titulo']} - Assistido em {$h['assistido_em']}</p>";
}
?>
