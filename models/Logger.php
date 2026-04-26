<?php
class Logger {
    private $arquivo;

    public function __construct($arquivo = "../logs/acoes.log") {
        $this->arquivo = $arquivo;
    }

    public function registrar($mensagem) {
        $data = date("Y-m-d H:i:s");
        file_put_contents($this->arquivo, "[$data] $mensagem\n", FILE_APPEND);
    }
}
?>
