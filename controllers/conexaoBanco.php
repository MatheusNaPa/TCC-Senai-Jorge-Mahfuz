<?php
class Conexao {
    private $conexao;

    public function __construct() {
        $servidor = getenv('DB_HOST') ?: 'localhost';
        $baseDados = getenv('DB_NAME') ?: 'birlaCar';
        $usuario = getenv('DB_USER') ?: 'root';
        $senha = getenv('DB_PASSWORD') ?: '';

        $this->conexao = new mysqli($servidor, $usuario, $senha, $baseDados);

        if ($this->conexao->connect_error) {
            die('Erro de conexao: ' . $this->conexao->connect_error);
        }
        $this->conexao->set_charset('utf8mb4');
    }

    public function getConnection() {
        return $this->conexao;
    }

    public function closeConnection() {
        $this->conexao->close();
    }
}
?>
