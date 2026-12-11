<?php

include ("conexaoBanco.php");

// Conectando com o banco de dados
$conexao = new Conexao();
$mysqli = $conexao->getConnection();

// Código para buscar os clientes que avaliaram os prestadores do banco de dados
$avaliacoesCliente = [];
$sqlAvalCli = "
SELECT
    tu_avaliador.tipo AS tipo_usuario_avaliador,
    u_avaliador.nome_completo AS nome_avaliador,

    tu_avaliado.tipo AS tipo_usuario_avaliado,
    u_avaliado.nome_completo AS nome_avaliado,

    ts.nome AS tipo_servico,
    CONCAT(e.rua, ', ', e.numero, ' - ', e.bairro, ', ', e.cidade, ' - ', e.estado) AS endereco,
    p.valor_servico,
    p.tempo_estimado,

    au.nota,
    au.comentario

FROM avaliacao_usuario au

-- Dados do avaliador
JOIN usuario u_avaliador ON u_avaliador.id_usuario = au.id_avaliador
JOIN tipo_usuario tu_avaliador ON tu_avaliador.id_tipo_usuario = u_avaliador.id_tipo_usuario

-- Dados do avaliado
JOIN usuario u_avaliado ON u_avaliado.id_usuario = au.id_avaliado
JOIN tipo_usuario tu_avaliado ON tu_avaliado.id_tipo_usuario = u_avaliado.id_tipo_usuario

-- Dados específicos se o avaliado for prestador
LEFT JOIN prestador p ON p.id_usuario = u_avaliado.id_usuario
LEFT JOIN tipo_servico ts ON ts.id_tipo = p.id_tipo
LEFT JOIN endereco e ON e.id_usuario = u_avaliado.id_usuario
WHERE tu_avaliador.tipo = 'cliente' AND tu_avaliado.tipo = 'prestador' LIMIT 10;
";
$stmtAvalCli = $mysqli->prepare($sqlAvalCli);
// Caso dê erro na coleta de dados
if ($stmtAvalCli === false) {
    die("Erro na preparação da declaração de gênero: " . $mysqli->error);
}

$stmtAvalCli->execute();

$resultAvalCli = $stmtAvalCli->get_result();

while($rowAvalCli = $resultAvalCli->fetch_assoc()) {
    $avaliacoesCliente[] = $rowAvalCli;
}


?>