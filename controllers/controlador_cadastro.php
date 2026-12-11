<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once "../models/mCadastro.php";
include_once "../controllers/conexaoBanco.php";

// Conectando com o banco de dados
$conexao = new Conexao();
$mysqli = $conexao->getConnection();

// Instanciar a classe mCadastro
$cadastroModel = new mCadastro($mysqli); // Instancie o modelo aqui para usar os métodos de verificação

// Código para buscar gêneros do banco de dados
$generosCadastro = [];
$sqlGenero = "SELECT genero FROM genero";
$stmtGenero = $mysqli->prepare($sqlGenero);
// Caso dê erro na coleta de dados
if ($stmtGenero === false) {
    die("Erro na preparação da declaração de gênero: " . $mysqli->error);
}
$stmtGenero->execute();
$resultGenero = $stmtGenero->get_result();
while($rowGenero = $resultGenero->fetch_assoc()) {
    $generosCadastro[] = $rowGenero['genero'];
}

// Código para buscar tipos de usuários do banco de dados
$tiposUsuarioCadastro = [];
$sqlTiposUsuarios = "SELECT tipo FROM tipo_usuario";
$stmtTiposUsu = $mysqli->prepare($sqlTiposUsuarios);
// Caso dê erro na coleta de dados
if ($stmtTiposUsu === false) {
    die("Erro na preparação da declaração de gênero: " . $mysqli->error);
}
$stmtTiposUsu->execute();
$TiposdeUsuario = $stmtTiposUsu->get_result();
while($rowTiposdeUsuario = $TiposdeUsuario->fetch_assoc()) {
    $tiposUsuarioCadastro[] = $rowTiposdeUsuario['tipo'];
}

// Código para buscar tipos de usuários do banco de dados
$tipoServicos = [];
$sqlTipoServicos = "SELECT nome FROM tipo_servico";
$stmtTipoServicos = $mysqli->prepare($sqlTipoServicos);
// Caso dê erro na coleta de dados
if ($stmtTipoServicos === false) {
    die("Erro na preparação da declaração de tipos de serviço: " . $mysqli->error);
}
$stmtTipoServicos->execute();
$resultTipoServicos = $stmtTipoServicos->get_result();
while($rowTipoServicos = $resultTipoServicos->fetch_assoc()) {
    $tipoServicos[] = $rowTipoServicos['nome'];
}

if (isset($_POST['cadastrar'])) {
    
    $tipo = $_POST['tipoUsuario'] ?? null;
    $email = $_POST['email'] ?? null;
    $cpf = $_POST['cpf'] ?? null;
    $cnpj = $_POST['cnpj'] ?? null;
    $senha = $_POST['senha'] ?? null;
    $confirmaSenha = $_POST['confirmaSenha'] ?? null;
    // Coleta o array de serviços, se existir. Será um array associativo como: ['nome_servico' => ['descricao' => '...', 'preco' => '...', 'tempo' => '...']]
    $servicosPrestador = $_POST['servicos'] ?? [];
    $servicosParaCadastro = [];

    $erros = [];

    // Validar campos obrigatórios
    $camposObrigatorios = ['pNome', 'sNome', 'email', 'senha', 'confirmaSenha', 'telefone', 'cep', 'rua', 'numero', 'bairro', 'cidade', 'estado', 'dataNascimento', 'genero'];
    foreach ($camposObrigatorios as $campo) {
        if (empty($_POST[$campo])) {
            $erros[] = "O campo " . ucfirst($campo) . " é obrigatório!";
        }
    }


    // Validações específicas do tipo de usuário
    if ($tipo === 'cliente') {
        if (empty($cpf)) {
            $erros[] = "O campo CPF é obrigatório para clientes.";
        }
        // Validar veiculo apenas se for preenchido
        if (!empty($_POST['placaVeiculo'])) {
            if (empty($_POST['marcaVeiculo']) || empty($_POST['modeloVeiculo']) || empty($_POST['anoVeiculo'])) {
                $erros[] = "Para cadastrar um veículo, os campos Marca, Modelo, Ano e Placa são obrigatórios.";
            }
        }
    } elseif ($tipo === 'prestador') {
        if (empty($cnpj)) {
            $erros[] = "O campo CNPJ é obrigatório para prestadores.";
        }

        $servicosValidos = false;
        
        // Iterar sobre todos os serviços do POST
        foreach ($servicosPrestador as $nomeServico => $dadosServico) {
            
            $descricao = $dadosServico['descricao'] ?? '';
            $preco = $dadosServico['preco'] ?? '';
            $tempo = $dadosServico['tempo'] ?? '';

            // Verifica se o usuário tentou preencher o serviço (pelo menos a descrição)
            if (!empty($descricao) || !empty($preco) || !empty($tempo)) {
                
                // Agora, valida se todos os campos obrigatórios para este serviço foram preenchidos
                if (empty($descricao)) {
                    $erros[] = "A Descrição do serviço **{$nomeServico}** é obrigatória.";
                }
                if (empty($preco)) {
                    $erros[] = "O Preço do serviço **{$nomeServico}** é obrigatório.";
                }
                if (empty($tempo) || !is_numeric($tempo)) {
                    $erros[] = "O Tempo Estimado (em minutos) do serviço **{$nomeServico}** é obrigatório e deve ser um número.";
                }

                // Se passou na validação individual, adiciona ao array de cadastro
                if (empty($erros) || !in_array("A Descrição do serviço **{$nomeServico}** é obrigatória.", $erros)) {
                    $servicosParaCadastro[$nomeServico] = $dadosServico;
                }
                
                $servicosValidos = true; // Marca que pelo menos uma tentativa de preenchimento foi feita
            }
        }
        
        // Se houve tentativas de preenchimento mas o array de cadastro está vazio por causa de erros
        if ($servicosValidos && empty($servicosParaCadastro) && empty($erros)) {
            $erros[] = "Preencha corretamente a descrição, o preço e o tempo estimado para pelo menos um serviço.";
        }
        
        // Se não houve NENHUM serviço preenchido
        if (!$servicosValidos && empty($servicosParaCadastro)) {
            $erros[] = "Selecione e preencha pelo menos um serviço para prestadores.";
        }
    }

    if ($senha !== $confirmaSenha) {
        $erros[] = "A senha e a confirmação de senha não coincidem.";
    }

    // Verificar se já existe um usuário com o mesmo e-mail, CPF ou CNPJ
    if ($cadastroModel->verificarEmailExistente($email)) {
        $erros[] = "Este e-mail já está cadastrado!";
    }
    // Remova a limpeza de formatação do CPF/CNPJ aqui, faça isso no Model.
    $cpfLimpo = str_replace(['.', '-'], '', $cpf);
    $cnpjLimpo = str_replace(['.', '.', '/', '-'], '', $cnpj);

    if ($tipo === 'cliente' && $cadastroModel->verificarCpfExistente($cpfLimpo)) {
        $erros[] = "Este CPF já está cadastrado!";
    }
    if ($tipo === 'prestador' && $cadastroModel->verificarCnpjExistente($cnpjLimpo)) {
        $erros[] = "Este CNPJ já está cadastrado!";
    }

    // Se houver erros, armazene na sessão e redirecione
    if (!empty($erros)) {
        $_SESSION['erroCadastro'] = $erros;
        header("Location: ../public/pagina_cadastro.php");
        exit;
    }

    // Se não houver erros, prossiga com o cadastro
    $dados = [];
    $dados['pNome'] = $_POST['pNome'] ?? null;
    $dados['sNome'] = $_POST['sNome'] ?? null;
    $dados['email'] = $email;
    $dados['senha'] = password_hash($senha, PASSWORD_BCRYPT);
    $dados['telefone'] = $_POST['telefone'] ?? null;
    $dados['cep'] = $_POST['cep'] ?? null;
    $dados['rua'] = $_POST['rua'] ?? null;
    $dados['numero'] = $_POST['numero'] ?? null;
    $dados['complemento'] = $_POST['complemento'] ?? null;
    $dados['bairro'] = $_POST['bairro'] ?? null;
    $dados['cidade'] = $_POST['cidade'] ?? null;
    $dados['dataNascimento'] = $_POST['dataNascimento'] ?? null;
    $dados['genero'] = $_POST['genero'] ?? null;
    $dados['tipo'] = $tipo;
    $dados['cpf'] = $cpfLimpo;
    $dados['cnpj'] = $cnpjLimpo;
    // Dados do Veículo Cliente
    $dados['marcaVeiculo'] = $_POST['marcaVeiculo'] ?? null;
    $dados['modeloVeiculo'] = $_POST['modeloVeiculo'] ?? null;
    $dados['anoVeiculo'] = $_POST['anoVeiculo'] ?? null;
    $dados['placaVeiculo'] = $_POST['placaVeiculo'] ?? null;

    // Passar a estrutura de serviços
    $dados['servicosPrestador'] = $servicosParaCadastro;;

    // A função cadastrarUsuario no Model agora recebe apenas $dados
    $resultado = $cadastroModel->cadastrarUsuario($dados);

    if ($resultado['sucesso']) {
        $_SESSION['cadastro'] = $resultado['mensagem']; // Mudei para 'cadastro' para usar na sua lógica do front-end
        header("Location: ../public/pagina_login.php"); // Altere para a página de login que você deseja
    } else {
        $_SESSION['erroCadastro'] = $resultado['mensagem'];
        header("Location: ../public/pagina_cadastro.php");
    }
    exit;
}
?>