<?php

include_once "../controllers/conexaoBanco.php";

class mCadastro {
    private $mysqli;

    public function __construct($mysqli) {
        $this->mysqli = $mysqli;
    }

    public function cadastrarUsuario($dados) {
        // Iniciar Transação
        $this->mysqli->begin_transaction();

        try {
            // Prepara os dados para inserção
            $nome = $dados['pNome'] . " " . $dados['sNome'];
            $email = $dados['email'];
            $senhaHash = password_hash($dados['senha'], PASSWORD_BCRYPT); // Mantido BCRYPT
            $telefone = $dados['telefone'];
            $dataNascimento = $dados['dataNascimento'];
            $genero = $dados['genero'];
            $tipo = $dados['tipo'];
            $cpf = $dados['cpf'];
            $cnpj = $dados['cnpj'];
        
            // 1. Obter id_genero
            $sqlGenero = "SELECT id_genero FROM genero WHERE genero = ?";
            $stmtGenero = $this->mysqli->prepare($sqlGenero);
            $stmtGenero->bind_param("s", $genero);
            $stmtGenero->execute();
            $resultGenero = $stmtGenero->get_result();
            $rowGenero = $resultGenero->fetch_assoc();
            $idGenero = $rowGenero['id_genero'] ?? null;
            if (!$idGenero) { throw new Exception("Gênero não encontrado."); }
        
            // 2. Obter id_tipo_usuario
            $sqlTipo = "SELECT id_tipo_usuario FROM tipo_usuario WHERE tipo = ?";
            $stmtTipo = $this->mysqli->prepare($sqlTipo);
            $stmtTipo->bind_param("s", $tipo);
            $stmtTipo->execute();
            $resultTipo = $stmtTipo->get_result();
            $rowTipo = $resultTipo->fetch_assoc();
            $idTipoUsuario = $rowTipo['id_tipo_usuario'] ?? null;
            if (!$idTipoUsuario) { throw new Exception("Tipo de usuário não encontrado."); }
        
            // 3. Inserir na tabela 'usuario'
            $sqlUsuario = "INSERT INTO usuario (nome_completo, email, senha, telefone, data_nasc, id_genero, id_tipo_usuario) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->mysqli->prepare($sqlUsuario);
            $stmt->bind_param("sssssii", $nome, $email, $senhaHash, $telefone, $dataNascimento, $idGenero, $idTipoUsuario);
            if (!$stmt->execute()) { throw new Exception("Erro ao inserir usuário: " . $stmt->error); }
            $idUsuario = $this->mysqli->insert_id;
        
            // 4. Inserir endereço
            // Adicionado $dados['estado'] que faltava no seu SQL de Endereço original
            $sqlEndereco = "INSERT INTO endereco (id_usuario, rua, numero, complemento, bairro, cidade, estado, cep) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmtEndereco = $this->mysqli->prepare($sqlEndereco);
            $stmtEndereco->bind_param("isssssss", $idUsuario, $dados['rua'], $dados['numero'], $dados['complemento'], $dados['bairro'], $dados['cidade'], $dados['estado'], $dados['cep']);
            if (!$stmtEndereco->execute()) { throw new Exception("Erro ao inserir endereço: " . $stmtEndereco->error); }

            // 5. Inserir dados específicos com base no tipo de usuário
            if ($tipo === 'cliente') {
                $sqlCliente = "INSERT INTO cliente (id_usuario, cpf) VALUES (?, ?)";
                $stmtCliente = $this->mysqli->prepare($sqlCliente);
                $stmtCliente->bind_param("is", $idUsuario, $cpf);
                if (!$stmtCliente->execute()) { throw new Exception("Erro ao inserir cliente: " . $stmtCliente->error); }
                $idCliente = $this->mysqli->insert_id;
        
                // Inserir Veículo (Opcional)
                if (!empty($dados['placaVeiculo'])) {
                    $sqlVeiculo = "INSERT INTO veiculo (id_cliente, marca, modelo, ano, placa) VALUES (?, ?, ?, ?, ?)";
                    $stmtVeiculo = $this->mysqli->prepare($sqlVeiculo);
                    $stmtVeiculo->bind_param("issss", $idCliente, $dados['marcaVeiculo'], $dados['modeloVeiculo'], $dados['anoVeiculo'], $dados['placaVeiculo']);
                    if (!$stmtVeiculo->execute()) { throw new Exception("Erro ao inserir veículo: " . $stmtVeiculo->error); }
                }

            } elseif ($tipo === 'prestador') {
                // AQUI É A PRINCIPAL MUDANÇA: Usaremos a tabela prestador_servico para múltiplos serviços.
                // A tabela `prestador` (CNPJ, id_usuario) não tem mais as colunas de serviço
                // (descricao_servico, valor_servico, tempo_estimado) - REMOVIDAS DA INSERÇÃO AQUI.
                // **NOTA:** Se você precisar dessas colunas na tabela prestador, adicione um serviço 'principal' aqui.

                // Inserção na tabela `prestador`
                // Se você não removeu as colunas de serviço da tabela prestador, a instrução SQL abaixo falhará.
                // Vou inserir usando NULL para os campos de serviço na tabela `prestador` para evitar a remoção das colunas.
                $sqlPrestador = "INSERT INTO prestador (id_usuario, cnpj) VALUES (?, ?)";
                $stmtPrestador = $this->mysqli->prepare($sqlPrestador);
                $stmtPrestador->bind_param("is", $idUsuario, $cnpj);
                if (!$stmtPrestador->execute()) { throw new Exception("Erro ao inserir prestador: " . $stmtPrestador->error); }
            
                $idPrestador = $this->mysqli->insert_id;
                
                $servicosParaCadastro = $dados['servicosPrestador'] ?? [];

                // Inserir os detalhes dos serviços na tabela de relacionamento e possivelmente na tabela `prestador`
                if (!empty($servicosParaCadastro) && is_array($servicosParaCadastro)) {
                    
                    // Prepara o statement para `prestador_servico`
                    $sqlPrestadorServico = "INSERT INTO prestador_servico (id_prestador, id_tipo, descricao_servico, valor_servico, tempo_estimado) VALUES (?, ?, ?, ?, ?)";
                    $stmtPrestadorServico = $this->mysqli->prepare($sqlPrestadorServico);

                   // Para cada serviço preenchido e validado no formulário
                    foreach ($servicosParaCadastro as $nomeServico => $detalhes) {
                         
                        // Obter id_tipo (do tipo_servico)
                        $sqlIdTipoServico = "SELECT id_tipo FROM tipo_servico WHERE nome = ?";
                        $stmtIdTipoServico = $this->mysqli->prepare($sqlIdTipoServico);
                        $stmtIdTipoServico->bind_param("s", $nomeServico);
                        $stmtIdTipoServico->execute();
                        $resultIdTipoServico = $stmtIdTipoServico->get_result();
                        $rowIdTipoServico = $resultIdTipoServico->fetch_assoc();
                        $idTipoServico = $rowIdTipoServico['id_tipo'] ?? null;
                        
                        if (!$idTipoServico) {
                             // Isso só deve acontecer se o nome do serviço no POST não existir no banco
                            throw new Exception("Tipo de serviço '{$nomeServico}' não encontrado no banco de dados.");
                        }

                        // Inserir na tabela de relacionamento com os detalhes
                        $descricao = $detalhes['descricao'];
                        $preco = $detalhes['preco'];
                        $tempo = (int)$detalhes['tempo']; // Garante que o tempo é um inteiro

                        $stmtPrestadorServico->bind_param("iisdi", $idPrestador, $idTipoServico, $descricao, $preco, $tempo);
                        if (!$stmtPrestadorServico->execute()) {
                            throw new Exception("Erro ao inserir serviço **{$nomeServico}**: " . $stmtPrestadorServico->error);
                        }
                    }
                } else {
                    throw new Exception("Nenhum serviço de prestador válido encontrado nos dados.");
                }

            } elseif ($tipo === 'administrador') {
                // Inserir na tabela `administrador`
                $sqlAdmin = "INSERT INTO administrador (id_usuario) VALUES (?)";
                $stmtAdmin = $this->mysqli->prepare($sqlAdmin);
                $stmtAdmin->bind_param("i", $idUsuario);
                if (!$stmtAdmin->execute()) { throw new Exception("Erro ao inserir administrador: " . $stmtAdmin->error); }
            }

            // Commit da Transação
            $this->mysqli->commit();
            return ['sucesso' => true, 'mensagem' => 'Cadastro realizado com sucesso!'];

        } catch (Exception $e) {
            // Rollback da Transação em caso de erro
            $this->mysqli->rollback();
            // Para debug, você pode retornar $e->getMessage(), mas para o usuário final, use uma mensagem genérica
           return ['sucesso' => false, 'mensagem' => 'Erro ao realizar o cadastro: ' . $e->getMessage()];
         }
    }

    // Métodos de verificação de existência (adicionados para contexto, presumindo que existam)
    public function verificarEmailExistente($email) {
        $stmt = $this->mysqli->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function verificarCpfExistente($cpf) {
        $stmt = $this->mysqli->prepare("SELECT id_cliente FROM cliente WHERE cpf = ?");
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function verificarCnpjExistente($cnpj) {
        $stmt = $this->mysqli->prepare("SELECT id_prestador FROM prestador WHERE cnpj = ?");
        $stmt->bind_param("s", $cnpj);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}

?>