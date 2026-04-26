<?php
// Configurações do banco de dados
$host = "localhost";      // ou o IP do servidor MySQL
$dbname = "destravei";    // nome do banco que você criou
$user = "root";           // usuário do MySQL
$password = "";           // senha do MySQL (se tiver)

// Conexão com PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    // Configura o modo de erro para exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}