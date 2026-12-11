<?php

include_once "../controllers/conexaoBanco.php";

class mCliente
{
    private $mysqli;

    public function __construct($mysqli)
    {
        $this->mysqli = $mysqli;
    }

    // FUNÇÃO DE EXEMPLO DE COMO USAR A CONEXÃO
    public function verificarEmailExistente($email)
    {
        $stmt = $this->mysqli->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function buscarPrestadoreseEmpresas($tipoServico)
    {

        $sqlPrestadoreseEmpresas = " 
        SELECT 
            u.nome AS nome_prestador,
            p.id AS prestador_id, 
            s.descricao AS servico_descricao,
            s.preco, 
            s.tempo_estimado, 
            e.rua, 
            e.numero, 
            e.bairro, 
            e.cidade,
            e.cep
        FROM prestadores p
        JOIN usuarios u ON p.id = u.id
        JOIN servicos s ON p.id = s.prestador_id
        JOIN enderecos e ON u.endereco_id = e.id
        WHERE s.tipo = ? AND u.status = 'ativo' AND s.disponibilidade = TRUE
        ORDER BY servico_descricao;
        ";
        /*
        UNION

        SELECT 
            u.nome AS nome_empresa,
            em.id AS empresa_id, 
            s.descricao AS servico_descricao,
            s.preco, 
            s.tempo_estimado, 
            e.rua, 
            e.numero, 
            e.bairro, 
            e.cidade,
            e.cep
        FROM empresas em
        JOIN usuarios u ON em.id = u.id
        JOIN servicos s ON em.id = s.empresa_id
        JOIN enderecos e ON u.endereco_id = e.id
        WHERE s.tipo = ? AND u.status = 'ativo' AND s.disponibilidade = TRUE
        ORDER BY servico_descricao;
        "; */

        $stmt = $this->mysqli->prepare($sqlPrestadoreseEmpresas);
        $stmt->bind_param("s", $tipoServico); // adicionar outro s no bind param para preparar a string e adicionar outra variável para buscar as empresas cadastradas ou seja adicionar outro $tipoServico 
        $stmt->execute();
        $resultPrestadoreseEmpresas = $stmt->get_result();
        $listaPeE = [];

        while ($row = $resultPrestadoreseEmpresas->fetch_assoc()) {

            $listaPeE[] = [
                'nome' => $row['nome_prestador'] ?? $row['nome_empresa'],
                'servico_descricao' => $row['servico_descricao'],
                'preco' => $row['preco'],
                'tempo_estimado' => $row['tempo_estimado'],
                'rua' => $row['rua'],
                'numero' => $row['numero'],
                'bairro' => $row['bairro'],
                'cidade' => $row['cidade'],
                'prestador_id' => $row['prestador_id'] ?? $row['empresa_id']
            ];
        }

        $stmt->close();

        return $listaPeE;
    }

    public function gerarConteudoHTML($listaPeE)
    {

        $html = "";

        foreach ($listaPeE as $item) {
            $html .= "<div class= \"card\">";
            $html .= "<h3>" . htmlspecialchars($item['nome']) . "</h3>";
            $html .= "<p><strong>Serviço:</strong> " .
                htmlspecialchars($item['servico_descricao']) . "</p>";
            $precoFormatado = number_format((float)$item['preco'], 2, ',', '');
            $html .= "<p><strong>Preço:</strong> R$ " . $precoFormatado . "</p>";
            $html .= "<p><strong>Tempo de Serviço:</strong> " .
                htmlspecialchars($item['tempo_estimado']) . " minutos</p>";
            $html .= "<p class=\"enderecoDestino\"><strong>Endereço:</strong> " .
                htmlspecialchars($item['rua']) . ", " .
                htmlspecialchars($item['numero']) . " - " .
                htmlspecialchars($item['bairro']) . ", " .
                htmlspecialchars($item['cidade']) . "</p>";
            $html .= "<br>";
            $html .= "<button class=\"btn-mostrar-mapa\"  
                            endereco-prestador=\"" . 
                                htmlspecialchars($item['rua']) . ", " .
                                htmlspecialchars($item['numero']) . " - " .
                                htmlspecialchars($item['cidade']) . "\">
                            Solicitar Serviço
                        </button>";
            $html .= "</div>";
        }

        return $html;
    }
}

?>