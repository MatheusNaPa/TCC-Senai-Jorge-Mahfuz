<?php
session_start();

require_once '../controllers/conexaoBanco.php';
require_once '../models/mPrestador.php';

// Verifica se o usuário é o prestador logado
if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'Prestador') {
    $_SESSION['erroLogin'] = "Acesso Negado !";
    header("Location: ../public/pagina_login.php");
    exit();
}

$nomePrestador = isset($_SESSION['nome']) ? $_SESSION['nome'] : null;
$idUsuario = isset($_SESSION['id']) ? $_SESSION['id'] : null;
$conexao = new Conexao();
$mysqli = $conexao->getConnection();

$stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE nome = ?");
$stmt->bind_param("s", $nomePrestador);
$stmt->execute();
$resultPrestador = $stmt->get_result();
$prestador = $resultPrestador->fetch_assoc();

$generoF = '2';
$generoM = '1';

if ($prestador['genero'] == $generoF) {     // Verifica se o usuário é feminino
    $boasVindas = 'Bem-vinda ' . $nomePrestador . ', à Birla Car!';
} elseif ($prestador['genero'] == $generoM) { // Verifica se o usuário é masculino
    $boasVindas = 'Bem-vindo ' . $nomePrestador . ', à Birla Car!';
} else {                                   // Verifica se o usuário é outro
    $boasVindas = 'Olá ' . $nomePrestador . ', somos à Birla Car!';
}


/*
$stmt = $mysqli->prepare("SELECT disponibilidade FROM prestadores WHERE id = ?");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
*/

if (isset($_GET['disponibilidade'])) {

    $stmt = $mysqli->prepare("SELECT disponibilidade FROM prestadores WHERE id = ?");
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $result = $stmt->get_result();
    $prestador = $result->fetch_assoc();

    if ($prestador) {
        $novaDisponibilidade = ($prestador['disponibilidade'] === 'disponivel') ? 'indisponivel' : 'disponivel';
        $stmt = $mysqli->prepare("UPDATE prestadores SET disponibilidade = ? WHERE id = ?");
        $stmt->bind_param("si", $novaDisponibilidade, $idUsuario);
        $stmt->execute();
    }

    header("Location: pagina_prestador.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT disponibilidade FROM prestadores WHERE id = ?");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (isset($idUsuario)) {
    $cPrestador = new cPrestador($mysqli);
    
    // Buscando as solicitações de cada status
$listaPendentes = $cPrestador->buscarSolicitacoesPendentes($idUsuario);
$listaAceitos = $cPrestador->buscarSolicitacoesAceitas($idUsuario);
$listaRecusados = $cPrestador->buscarSolicitacoesRecusadaseConcluidas($idUsuario);


// Contando o número de pendentes
$contadorAceitos = count($listaAceitos);

// Contando o número de pendentes
$contadorPendentes = count($listaPendentes);

// Gerando o conteúdo HTML para cada status
$htmlPendentes = $cPrestador->gerarConteudoHTML($listaPendentes, [], []);  // Passando apenas pendentes
$_SESSION['dados_busca_pendentes'] = $htmlPendentes;
$_SESSION['contador_pendentes'] = $contadorPendentes; // Armazenando o contador na sessão


$htmlAceitos = $cPrestador->gerarConteudoHTML([], [], $listaAceitos); // Passando apenas aceitos
$_SESSION['dados_busca_aceitos'] = $htmlAceitos;
$_SESSION['contador_aceitos'] = $contadorAceitos;

$htmlRecusados = $cPrestador->gerarConteudoHTML([], $listaRecusados, []);  // Passando apenas recusados
$_SESSION['dados_busca_recusados_e_concluidos'] = $htmlRecusados;

}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'], $_POST['id_solicitacao'])) {
    $acao = $_POST['acao'];
    $solicitacaoId = (int)$_POST['id_solicitacao'];

    // Define o novo status
    switch ($acao) {
        case 'aceitar':
            $novoStatus = 'aceito';
            break;
        case 'recusar':
            $novoStatus = 'recusado';
            break;
        case 'concluir':
            $novoStatus = 'concluido';
            break;
        default:
            $novoStatus = null;
    }

    // Atualiza no banco se tudo estiver ok
    if ($novoStatus && $solicitacaoId > 0) {
        $stmt = $mysqli->prepare("UPDATE solicitacoes_servico SET status = ? WHERE id = ? AND prestador_id = ?");
        $stmt->bind_param("sii", $novoStatus, $solicitacaoId, $idUsuario);
        $stmt->execute();
        $stmt->close();
    }

    // Recarrega a página
    header("Location: ../public/pagina_prestador.php");
    exit();
}


$conexao->closeConnection();
