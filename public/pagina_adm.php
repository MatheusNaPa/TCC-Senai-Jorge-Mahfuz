<?php
require_once '../controllers/controlador_administrador.php'; // Chama o controlador

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Estilos retirados temporariamente
    <link rel="stylesheet" href="../css/style_pagina_adm2.css">
    <link rel="icon" href="../imagens/guincho.png" type="image/x-icon"> -->
    <title>Área Administrativa</title>
</head>

<body>
    <header>
        <nav class="navbar">
            <button type="button" class="index" onclick="window.location.href='../index.php';">Index</button>
            <p><?= htmlspecialchars($boasVindas) ?></p>
            <?php if (isset($_SESSION['mensagem'])): ?>
                <p><?= htmlspecialchars($_SESSION['mensagem']) ?></p>
                <?php unset($_SESSION['mensagem']); ?>
            <?php endif; ?>
            <button type="button" class="logout" onclick="window.location.href='../public/logout.php';">Logout</button>
        </nav>
    </header>
    <h1>Área Administrativa</h1>
    <form method="get" class="filter-form">
        <div class="filter-group-row">
            <!-- Filtros de nomes desativados temporariamente
    <div class="filter-group">
        <label for="nome">Lista de Nomes:</label>
        <select id="nome" name="nome">
            <option value="">-- Nomes --</option>
            <?php foreach ($listaNomes as $nome): ?>
                <option value="<?= htmlspecialchars($nome) ?>" <?= $nomeFiltro === $nome ? 'selected' : '' ?>>
                    <?= htmlspecialchars($nome) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
            -->

            <!-- Filtros de email desativado temporariamente
    <div class="filter-group">
        <label for="email">Lista de Email's:</label>
        <select id="email" name="email">
            <option value="">-- Emails --</option>
            <?php foreach ($listaEmails as $email): ?>
                <option value="<?= htmlspecialchars($email) ?>" <?= $emailFiltro === $email ? 'selected' : '' ?>>
                    <?= htmlspecialchars($email) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
            -->
            <div class="filter-buttons">
                <button type="button" id="limpar-filtros">Limpar Filtros</button>
            </div>
    </form>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Email</th>
                <th>CPF / CNPJ</th>
                <th>Telefone</th>
                <th>Data de Nascimento</th>
                <th>Gênero</th>
                <th>Endereço</th>
                <th>Status</th>
                <th>Bloquear</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['nome']) ?></td>
                    <td><?= htmlspecialchars($usuario['tipo']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td><?php
                        if (!empty($usuario['cpf'])) {
                            echo htmlspecialchars($usuario['cpf']);
                        } elseif (!empty($usuario['cnpj'])) {
                            echo htmlspecialchars($usuario['cnpj']);
                        } else {
                            echo '-';
                        } ?>
                    </td>
                    <td><?= htmlspecialchars($usuario['telefone']) ?></td>
                    <td><?= htmlspecialchars($usuario['data_nasc']) ?></td>
                    <td><?= htmlspecialchars($usuario['genero']) ?></td>
                    <td>
                        <?= htmlspecialchars($usuario['rua'] . ', ' . $usuario['numero'] . ' - ' . $usuario['bairro'] . ', ' . $usuario['cidade'] . '/' . ' - ' . $usuario['cep']) ?>
                    </td>
                    <td><?= htmlspecialchars($usuario['status']) ?></td>
                    <td>
                        <a href="pagina_adm.php?bloquear=<?= $usuario['id'] ?>"
                            onclick="return confirm('Tem certeza que deseja <?= $usuario['status'] === 'ativo' ? 'bloquear' : 'desbloquear' ?> este usuário?')">
                            <?= $usuario['status'] === 'ativo' ? 'Bloquear' : 'Desbloquear' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br><br>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nomeSelect = document.getElementById('nome');
            const emailSelect = document.getElementById('email');
            const limparBtn = document.getElementById('limpar-filtros');

            // Aplica filtros automaticamente ao selecionar
            nomeSelect.addEventListener('change', aplicarFiltros);
            emailSelect.addEventListener('change', aplicarFiltros);

            // Limpar filtros (redireciona para a página sem parâmetros)
            limparBtn.addEventListener('click', function() {
                window.location.href = 'pagina_adm.php';
            });

            function aplicarFiltros() {
                const nome = nomeSelect.value;
                const email = emailSelect.value;
                let url = 'pagina_adm.php';

                if (nome || email) {
                    url += '?';
                    if (nome) url += `nome=${encodeURIComponent(nome)}`;
                    if (nome && email) url += '&';
                    if (email) url += `email=${encodeURIComponent(email)}`;
                }
                window.location.href = url;
            }
        });
    </script>
</body>

</html>