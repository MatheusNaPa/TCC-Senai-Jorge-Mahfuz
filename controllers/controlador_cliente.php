<?php
session_start();

include_once "../models/mCliente.php";
include_once "../controllers/conexaoBanco.php";

if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'cliente') {
    $_SESSION['erroLogin'] = "Acesso Negado !";
    header("Location: ../public/pagina_login.php");
    exit();
}

$nomeCliente = isset($_SESSION['nome']) ? $_SESSION['nome'] : null;

$conexao = new Conexao();
$mysqli = $conexao->getConnection();

$clienteModel = new mCliente($mysqli); // Instancie o modelo aqui para usar os métodos de verificação

$stmt = $mysqli->prepare("SELECT * FROM usuario WHERE nome_completo = ?");
$stmt->bind_param("s", $nomeCliente);
$stmt->execute();
$resultCliente = $stmt->get_result();
$usuario = $resultCliente->fetch_assoc();


$enderecoId = $usuario['endereco_id'];
$stmt = $mysqli->prepare("
        SELECT rua, numero, bairro, cidade 
        FROM enderecos 
        WHERE id = ?");
$stmt->bind_param("i", $enderecoId);
$stmt->execute();
$resultEndereco = $stmt->get_result();
$endereco = $resultEndereco->fetch_assoc();

$endereco_Cliente = $endereco['rua'] . ', ' . $endereco['numero'] . ' - ' . $endereco['cidade'];
    
$generoF = '2';
$generoM = '1';
    
    if($usuario['id_genero'] == $generoF){     // Verifica se o usuário é feminino
        $boasVindas = 'Bem-vinda '.$nomeCliente. ', à Birla Car!';
    }
    elseif($usuario['id_genero'] == $generoM){ // Verifica se o usuário é masculino
        $boasVindas = 'Bem-vindo '.$nomeCliente. ', à Birla Car!';
    }
    else{                                   // Verifica se o usuário é outro
        $boasVindas = 'Olá '.$nomeCliente. ', somos à Birla Car!';    
    }

    if (isset($_POST['confirmar_solicitacao'])) {
    $stmt = $mysqli->prepare("INSERT INTO solicitacoes_servico (prestador_id, cliente_id, servico_id, valor_estimado, valor_total) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiii", $prestadorId, $clienteId, $servicoId, $valorEstimado, $valorTotal);
    $stmt->execute();
    $stmt->close();
}

if (isset($_POST['mostrar'])) {

    $conexao = new Conexao();
    $mysqli = $conexao->getConnection();
    $menuCliente = $_POST['mostrar'] ?? null;
    echo $menuCliente;

    switch ($menuCliente) {

        case 'pneu':
            $cCliente = new mCliente($mysqli);
            $listaPeE = $cCliente->buscarPrestadoreseEmpresas('pneu');
            $html = $cCliente->gerarConteudoHTML($listaPeE);
            $_SESSION['dados_busca'] = $html;
            header('Location: ../public/pagina_cliente.php');
            exit();

        case 'guincho':
            $cCliente = new mCliente($mysqli);
            $listaPeE = $cCliente->buscarPrestadoreseEmpresas('guincho');
            $html = $cCliente->gerarConteudoHTML($listaPeE);
            $_SESSION['dados_busca'] = $html;
            header('Location: ../public/pagina_cliente.php');
            exit();

        case 'pane':
            $cCliente = new mCliente($mysqli);
            $listaPeE = $cCliente->buscarPrestadoreseEmpresas('pane');
            $html = $cCliente->gerarConteudoHTML($listaPeE);
            $_SESSION['dados_busca'] = $html;
            header('Location: ../public/pagina_cliente.php');
            exit();

        case 'bateria':
            $cCliente = new mCliente($mysqli);
            $listaPeE = $cCliente->buscarPrestadoreseEmpresas('bateria');
            $html = $cCliente->gerarConteudoHTML($listaPeE);
            $_SESSION['dados_busca'] = $html;
            header('Location: ../public/pagina_cliente.php');
            exit();

        case 'chaveiro':
            $cCliente = new mCliente($mysqli);
            $listaPeE = $cCliente->buscarPrestadoreseEmpresas('chaveiro');
            $html = $cCliente->gerarConteudoHTML($listaPeE);
            $_SESSION['dados_busca'] = $html;
            header('Location: ../public/pagina_cliente.php');
            exit();

        case 'lavagem':
            $cCliente = new mCliente($mysqli);
            $listaPeE = $cCliente->buscarPrestadoreseEmpresas('lavagem');
            $html = $cCliente->gerarConteudoHTML($listaPeE);
            $_SESSION['dados_busca'] = $html;
            header('Location: ../public/pagina_cliente.php');
            exit();

        default:
            unset($_SESSION['dados_busca']);
            break;
    }
}

$conexao->closeConnection();

?>