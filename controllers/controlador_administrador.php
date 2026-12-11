<?php
session_start();

require_once './conexaoBanco.php'; // Arquivo de conexão

// Verifica se o usuário é o administrador logado
if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'Administrador') {
    $_SESSION['erroLogin'] = "Acesso Negado !";
    header("Location: ../public/pagina_login.php");
    exit();
}

$nomeADM = isset($_SESSION['nome']) ? $_SESSION['nome'] : null;
$boasVindas = 'Bem-vindo, '.$nomeADM;

// Criando a instância da classe Conexao
$conexao = new Conexao();
$mysqli = $conexao->getConnection();

$nomeFiltro = $_GET['nome'] ?? '';  // Se não vier na URL, fica vazio
$emailFiltro = $_GET['email'] ?? ''; 

// Obter nomes únicos para o filtro
$sqlNomes = "SELECT DISTINCT nome FROM usuarios ORDER BY nome";
$resultNomes = $mysqli->query($sqlNomes);
$listaNomes = [];
while ($row = $resultNomes->fetch_assoc()) {
    $listaNomes[] = $row['nome'];
}
//FILTRO NOMES
$sqlNomes = "SELECT DISTINCT nome FROM usuarios ORDER BY nome";
$resultNomes = $mysqli->query($sqlNomes);
$listaNomes = [];
while ($row = $resultNomes->fetch_assoc()) {
    $listaNomes[] = $row['nome'];

}

$sqlSelect = "SELECT u.id, u.nome, u.tipo, u.email, u.data_nasc, u.telefone, u.genero, u.cpf, u.cnpj, u.status,
                     e.rua, e.numero, e.bairro, e.cidade, e.cep
              FROM usuarios u
              LEFT JOIN enderecos e ON u.endereco_id = e.id
              WHERE 1=1";

if (!empty($nomeFiltro)) {
    $sqlSelect .= " AND u.nome = ?";
}
if (!empty($emailFiltro)) {
    $sqlSelect .= " AND u.email LIKE ?";
}

$sqlSelect .= " ORDER BY u.id";

$stmt = $mysqli->prepare($sqlSelect);
$parametros = [];
if (!empty($nomeFiltro)) {
    $parametros[] = $nomeFiltro;
}
if (!empty($emailFiltro)) {
    $parametros[] = '%' . $emailFiltro . '%';
}

if (!empty($parametros)) {
    $tipos = str_repeat('s', count($parametros));
    mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$usuarios = [];
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = $row;
}
mysqli_stmt_close($stmt);

//FILTRO DE EMAILS

// Obter emails únicos para o filtro
$sqlEmails = "SELECT DISTINCT email FROM usuarios ORDER BY email";
$resultEmails = $mysqli->query($sqlEmails);
$listaEmails = [];
while ($row = $resultEmails->fetch_assoc()) {
    $listaEmails[] = $row['email'];
}

// Ajuste na consulta principal para filtrar por email
$sqlSelect = "SELECT u.id, u.nome, u.tipo, u.email, u.data_nasc, u.telefone, u.genero, u.cpf, u.cnpj, u.status,
                     e.rua, e.numero, e.bairro, e.cidade, e.cep
              FROM usuarios u
              LEFT JOIN enderecos e ON u.endereco_id = e.id
              WHERE 1=1";

if (!empty($emailFiltro)) {
    $sqlSelect .= " AND u.email = ?";
}

$sqlSelect .= " ORDER BY u.id";

$stmt = $mysqli->prepare($sqlSelect);
$parametros = [];
if (!empty($emailFiltro)) {
    $parametros[] = $emailFiltro;
}

if (!empty($parametros)) {
    $tipos = str_repeat('s', count($parametros));
    mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
}

// Lógica para bloquear ou desbloquear usuário
if (isset($_GET['bloquear'])) {
    $id = $_GET['bloquear'];

    $stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $resultId = $stmt->get_result();
    $usuario = $resultId->fetch_assoc();

    if ($usuario['tipo'] === 'administrador') {
        $_SESSION['mensagem'] = 'Você não pode bloquear o administrador da página!';
        header("Location: pagina_adm.php");
        exit();
    }
    else{
        $stmt = $mysqli->prepare("UPDATE usuarios SET status = IF(status= 'ativo', 'inativo', 'ativo') WHERE id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $_SESSION['mensagem'] = 'Usuário bloqueado com sucesso!';
        header("Location: pagina_adm.php");
        exit();
    }
 
}


$conexao->closeConnection();

?>