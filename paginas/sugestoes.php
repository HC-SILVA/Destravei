<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$dbname = "destravei";
$username = "root";
$password = "";
require_once "../includes/DBConnection.php";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nome = $_POST['nome'] ?? null;
        $email = $_POST['email'] ?? null;
        $idade = $_POST['idade'] ?? null;
        $genero = $_POST['genero'] ?? null;
        $conteudos = $_POST['conteudos'] ?? null;
        $mensagem = $_POST['mensagem'] ?? null;

        if (!$nome || !$email || !$idade || !$genero || !$conteudos || !$mensagem) {
            echo "<p style='color:red'>Erro: todos os campos são obrigatórios.</p>";
        } else {
            $sql = "INSERT INTO experiencia 
                    (nome, email, idade, genero, conteudos, mensagem) 
                    VALUES (:nome, :email, :idade, :genero, :conteudos, :mensagem)";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':idade', $idade);
            $stmt->bindParam(':genero', $genero);
            $stmt->bindParam(':conteudos', $conteudos);
            $stmt->bindParam(':mensagem', $mensagem);

            if ($stmt->execute()) {
                header("Location: index.php"); 
                exit;
            } else {
                $errorInfo = $stmt->errorInfo();
                echo "<p style='color:red'>Erro ao enviar os dados: " . $errorInfo[2] . "</p>";
            }
        }
    }
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sua experiência</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #1e30a0;
            margin-top: 30px;
        }

        form {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            color: #1e30a0;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: border-color 0.3s ease;
        }

        input:focus, textarea:focus {
            border-color: #0d91c9;
            box-shadow: 0 0 6px rgba(13,145,201,0.4);
            outline: none;
        }

        input[type="radio"] {
            margin-right: 8px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        button[type="submit"] {
            background: #0d91c9;
            color: #fff;
        }

        button[type="submit"]:hover {
            background: #1e30a0;
        }

        button[type="reset"] {
            background: #ccc;
            color: #333;
            margin-left: 10px;
        }

        button[type="reset"]:hover {
            background: #999;
        }

        @media (max-width: 768px) {
            form {
                width: 90%;
                padding: 20px;
            }

            h1 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
    <h1>Sua experiência</h1>
    <form method="POST" action="sugestoes.php">
        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Idade:</label>
        <input type="number" name="idade" min="1" max="120" required>

        <label>Gênero:</label><br>
        <input type="radio" name="genero" value="Masculino" required> Masculino <br>
        <input type="radio" name="genero" value="Feminino"> Feminino <br>
        <input type="radio" name="genero" value="Não informado"> Não informado <br><br>

        <label>Conteúdos:</label><br>
        <input type="radio" name="conteudos" value="Ruim" required> Ruim <br>
        <input type="radio" name="conteudos" value="Intermediário"> Intermediário <br>
        <input type="radio" name="conteudos" value="Bom"> Bom <br><br>

        <label>Mensagem:</label><br>
        <textarea name="mensagem" rows="5" required></textarea><br><br>

        <button type="submit">Enviar</button>
        <button type="reset">Redefinir</button>
    </form>
</body>
</html>
