<?php
session_start();
require_once '../config/db.php'; // corrigido para voltar uma pasta
require_once '../models/Logger.php';
require_once '../models/Aula.php';
require_once '../models/Config.php';


// Se o aluno estiver logado, registra log e acesso
if (isset($_SESSION['usuario_id'])) {
    $logger = new Logger();
    $aula   = new Aula($pdo);

    // Log simples de acesso à página
    $logger->registrar("Usuário {$_SESSION['usuario_id']} acessou a página de aulas.");

    // Exemplo: registrar acesso à listagem de aulas
    $aula->registrarAcesso($_SESSION['usuario_id'], "Listagem de Aulas");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Config::getSiteName(); ?> - Aulas</title>
    <base href="http://localhost/destravei2.0/">
    <link rel="shortcut icon" href="audiovisual/logo.png">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

<?php
// Barra superior se logado
if (isset($_SESSION['usuario_id'])) {
    echo '
    <div class="bg-light p-2 text-end border-bottom">
        <span class="me-3">
            ✅ Logado como <strong>' . $_SESSION['nome'] . '</strong>
        </span>
        <a href="paginas/historico.php" class="btn btn-sm btn-info">Histórico</a>
        <a href="models/logout.php" class="btn btn-sm btn-danger">Sair</a>
    </div>
    ';
}
?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img class="cabecalho-imagem" src="audiovisual/logo.png" alt="Destravei"> 
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="paginas/sobre.php">Sobre</a></li>
        <li class="nav-item"><a class="nav-link" href="paginas/aulas.php">Aulas</a></li>
        <li class="nav-item"><a class="nav-link" href="paginas/sugestoes.php">Sugestões</a></li>
        <li class="nav-item"><a class="nav-link" href="paginas/cadastro.php">Cadastro</a></li>
      </ul>
    </div>
  </div>
</nav>

<br><br>
<h1 class="conteudo-principal-escrito-titulo"> Aulas</h1>
<br>
<p class="conteudo-principal-escrito-subtitulo">
  Pronto para aprender de verdade? Aqui você encontra todas as aulas que vão impulsionar seu conhecimento 
  e abrir novas oportunidades no mundo digital. Escolha uma, dê o primeiro passo e avance no seu ritmo.
</p>
<br>

<div class="grid-2">
  <section class="coluna-1">
    <a href="conteudo/mundo-digital.php" title="Mundo digital" data-aos="zoom-in-right">
      <img class="coluna-1" width="40%" src="audiovisual/mundodigital1.jpeg" alt="Mundo digital">
    </a>
    <p>Aperte nesta imagem e embarque nesta jornada o "Mundo digital" te espera!</p>
  </section>
</div>
<br>

<div class="grid-2">
  <aside class="coluna-2">
    <a href="conteudo/analfabyte.php" title="Analfabyte" data-aos="zoom-in-right">
      <img class="coluna-2" width="40%" src="audiovisual/analfabyte1.jpeg" alt="Analfabyte">
    </a>
    <p>Aperte nesta imagem e embarque nesta jornada!</p>
  </aside>
</div>
<br>

<div class="grid-2">
  <section class="coluna-1">
    <a href="conteudo/computador.php" title="Computador" data-aos="zoom-in-right">
      <img class="coluna-1" width="40%" src="audiovisual/computador1.jpeg" alt="Computador">
    </a>
    <p>Aperte nesta imagem e embarque nesta jornada a "História do computador" te espera!</p>
  </section>
</div>
<br>

<div class="grid-2">
  <aside class="coluna-2">
    <a href="conteudo/novo-mundo.php" title="Novo mundo" data-aos="zoom-in-right">
      <img class="coluna-2" width="40%" src="audiovisual/novomundo1.jpeg" alt="Novo mundo">
    </a>
    <p>Aperte nesta imagem e embarque nesta jornada o "Novo mundo" te espera!</p>
  </aside>
</div>
<br>

<footer class="rodape pagina">
  <p>Curso de Tecnologia em Análise e Desenvolvimento de Sistemas
    <br>Desenvolvido por Hellen Cristina</p>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/fslightbox.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>

</body>
</html>
