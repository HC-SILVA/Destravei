<?php
class Aula {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function registrarAcesso($usuarioId, $nomeAula) {
        $sql = "INSERT INTO usuarios_logins (usuario_id, data_login, ip, navegador) 
                VALUES (:usuario_id, NOW(), :ip, :navegador)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ":usuario_id" => $usuarioId,
            ":ip" => $_SERVER['REMOTE_ADDR'],
            ":navegador" => $_SERVER['HTTP_USER_AGENT']
        ]);
    }
}
?>