    <?php

    class cPrestador
    {
        private $mysqli;
        public function __construct($mysqli)
        {
            $this->mysqli = $mysqli;
        }

        // Função para gerar o HTML com base no status das solicitações
        public function gerarConteudoHTML($listaClientesPendentes, $listaClientesRecusados, $listaClientesAceitos)
        {
            $html = "";

            // Gerando o HTML para os clientes aceitos
            if (!empty($listaClientesAceitos)) {
                $html .= "<div class=\"pedido-lista\">";
                $html .= "<h3>Pedidos Aceitos</h3>";
                foreach ($listaClientesAceitos as $item) {
                    $id = htmlspecialchars($item['id_solicitacao']);
                    $html .= "<div class=\"pedido resumo ativo\">";
                    $html .= "<h3>" . htmlspecialchars($item['nome_cliente']) . "</h3>";
                    $html .= "<span><strong>Endereco:</strong> " . htmlspecialchars($item['endereco_solicitacao']);
                    $precoFormatado = number_format((float)$item['valor_estimado'], 2, ',', '');
                    $html .= "<span><strong>Preço:</strong> R$ " . $precoFormatado . "</span><br>";
                    $html .= "<small><strong>Status:</strong> " . htmlspecialchars($item['status_solicitacao']) . "</small><br>";
                    $html .= "<small><strong>Data de Solicitação:</strong> " . htmlspecialchars($item['data_solicitacao']) . "</small>";
                    $html .= "
                        <form method='post' action='../controllers/controlador_prestador.php'>
                            <input type='hidden' name='id_solicitacao' value='{$id}'>
                            <input type='hidden' name='acao' value='concluir'>
                            <button type='submit' class='btn-pronto'>✔ CONCLUIR</button>
                        </form>";
                    $html .= "</div>";
                    $html .= "<br>";
                }
                $html .= "</div>";
            }

            // Gerando o HTML para os clientes recusados
            if (!empty($listaClientesRecusados)) {
                $html .= "<div class=\"pedido-lista\">";
                $html .= "<h3>Pedidos Finalizados</h3>";
                foreach ($listaClientesRecusados as $item) {
                    $html .= "<div class=\"pedido resumo ativo\">";
                    $html .= "<h3>" . htmlspecialchars($item['nome_cliente']) . "</h3>";
                    $html .= "<span><strong>Endereco:</strong> " . htmlspecialchars($item['endereco_solicitacao']);
                    $precoFormatado = number_format((float)$item['valor_estimado'], 2, ',', '');
                    $html .= "<span><strong>Preço:</strong> R$ " . $precoFormatado . "</span><br>";
                    $html .= "<small><strong>Status:</strong> " . htmlspecialchars($item['status_solicitacao']) . "</small><br>";
                    $html .= "<small><strong>Data de Solicitação:</strong> " . htmlspecialchars($item['data_solicitacao']) . "</small>";
                    $html .= "</div>";
                }
                $html .= "</div>";
            }

            // Gerando o HTML para os clientes pendentes
            if (!empty($listaClientesPendentes)) {
                $html .= "<div class=\"pedido-lista\">";
                $html .= "<h3>Pedidos Pendentes</h3>";
                foreach ($listaClientesPendentes as $item) {
                    $id = htmlspecialchars($item['id_solicitacao']);
                    $html .= "<div class=\"pedido resumo ativo\">";
                    $html .= "<h3>" . htmlspecialchars($item['nome_cliente']) . "</h3>";
                    $html .= "<span><strong>Endereco:</strong> " . htmlspecialchars($item['endereco_solicitacao']);
                    $precoFormatado = number_format((float)$item['valor_estimado'], 2, ',', '');
                    $html .= "<span><strong>Preço:</strong> R$ " . $precoFormatado . "</span><br>";
                    $html .= "<small><strong>Status:</strong> " . htmlspecialchars($item['status_solicitacao']) . "</small><br>";
                    $html .= "<small><strong>Data de Solicitação:</strong> " . htmlspecialchars($item['data_solicitacao']) . "</small>";
                    $html .= "
                        <form method='post' action='../controllers/controlador_prestador.php'>
                            <input type='hidden' name='id_solicitacao' value='{$id}'>
                            <input type='hidden' name='acao' value='aceitar'>
                            <button type='submit' class='btn-pronto'>✔ ACEITAR</button>
                        </form>

                        <form method='post' action='../controllers/controlador_prestador.php'>
                            <input type='hidden' name='id_solicitacao' value='{$id}'>
                            <input type='hidden' name='acao' value='recusar'>
                            <button type='submit' class='btn-recusar'>X RECUSAR</button>
                        </form>";
                    $html .= "</div>";
                }
                $html .= "</div>";
            }

            return $html;
        }

        // Função para buscar as solicitações aceitas
        public function buscarSolicitacoesAceitas($prestadorID)
        {
            // SQL para pegar os serviços aceitos
            $sql = "
            SELECT 
                ss.id AS id_solicitacao,
                u.nome AS nome_cliente,
                ss.endereco_solicitacao,
                ss.valor_estimado,
                ss.status AS status_solicitacao,
                ss.data_solicitacao
            FROM 
                solicitacoes_servico ss
            JOIN 
                clientes c ON ss.cliente_id = c.id
            JOIN 
                usuarios u ON c.id = u.id
            JOIN 
                enderecos e ON u.endereco_id = e.id
            WHERE 
                ss.prestador_id = ? AND ss.status = 'aceito';
            ";

            // Preparando a query
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $prestadorID);
            $stmt->execute();

            // Pegando o resultado
            $result = $stmt->get_result();
            $listaClientes = [];

            // Processando o resultado
            while ($row = $result->fetch_assoc()) {
                $listaClientes[] = [
                    'id_solicitacao' => $row['id_solicitacao'],
                    'nome_cliente' => $row['nome_cliente'],
                    'endereco_solicitacao' => $row['endereco_solicitacao'],
                    'valor_estimado' => $row['valor_estimado'],
                    'status_solicitacao' => $row['status_solicitacao'],
                    'data_solicitacao' => $row['data_solicitacao'],
                ];
            }

            // Fechando a preparação da query
            $stmt->close();

            return $listaClientes;
        }

        // Função para buscar as solicitações recusadas
        public function buscarSolicitacoesRecusadaseConcluidas($prestadorID)
        {
            // SQL para pegar os serviços recusados
            $sql = "
            SELECT 
                ss.id AS id_solicitacao,
                u.nome AS nome_cliente,
                ss.endereco_solicitacao,
                ss.valor_estimado,
                ss.status AS status_solicitacao,
                ss.data_solicitacao
            FROM 
                solicitacoes_servico ss
            JOIN 
                clientes c ON ss.cliente_id = c.id
            JOIN 
                usuarios u ON c.id = u.id
            JOIN 
                enderecos e ON u.endereco_id = e.id
            WHERE 
                ss.prestador_id = ?  AND ss.status IN ('recusado', 'concluido');
            ";

            // Preparando a query
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $prestadorID);
            $stmt->execute();

            // Pegando o resultado
            $result = $stmt->get_result();
            $listaClientes = [];

            // Processando o resultado
            while ($row = $result->fetch_assoc()) {
                $listaClientes[] = [
                    'id_solicitacao' => $row['id_solicitacao'],
                    'nome_cliente' => $row['nome_cliente'],
                    'endereco_solicitacao' => $row['endereco_solicitacao'],
                    'valor_estimado' => $row['valor_estimado'],
                    'status_solicitacao' => $row['status_solicitacao'],
                    'data_solicitacao' => $row['data_solicitacao'],
                ];
            }

            // Fechando a preparação da query
            $stmt->close();

            return $listaClientes;
        }

        // Função para buscar as solicitações pendentes
        public function buscarSolicitacoesPendentes($prestadorID)
        {
            // SQL para pegar os serviços pendentes
            $sql = "
            SELECT 
                ss.id AS id_solicitacao,
                u.nome AS nome_cliente,
                ss.endereco_solicitacao,
                ss.valor_estimado,
                ss.status AS status_solicitacao,
                ss.data_solicitacao
            FROM 
                solicitacoes_servico ss
            JOIN 
                clientes c ON ss.cliente_id = c.id
            JOIN 
                usuarios u ON c.id = u.id
            JOIN 
                enderecos e ON u.endereco_id = e.id
            WHERE 
                ss.prestador_id = ? AND ss.status = 'pendente';
            ";

            // Preparando a query
            $stmt = $this->mysqli->prepare($sql);
            $stmt->bind_param("i", $prestadorID);
            $stmt->execute();

            // Pegando o resultado
            $result = $stmt->get_result();
            $listaClientes = [];

            // Processando o resultado
            while ($row = $result->fetch_assoc()) {
                $listaClientes[] = [
                    'id_solicitacao' => $row['id_solicitacao'],
                    'nome_cliente' => $row['nome_cliente'],
                    'endereco_solicitacao' => $row['endereco_solicitacao'],
                    'valor_estimado' => $row['valor_estimado'],
                    'status_solicitacao' => $row['status_solicitacao'],
                    'data_solicitacao' => $row['data_solicitacao'],
                ];
            }

            // Fechando a preparação da query
            $stmt->close();

            return $listaClientes;
        }
    }
    ?>
