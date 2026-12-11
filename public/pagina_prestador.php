<?php
require_once '../controllers/controlador_prestador.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="shortcut icon" href="../imagens/guincho.png" type="image/x-icon">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Painel do Prestador</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style_pagina_prestador.css" />
</head>

<body>
    <div class="container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <h2 class="logo">🚗 BirlaCar</h2>
            <h3 class="logo"><?= htmlspecialchars($boasVindas) ?></h3>

            <div class="tabs">
                <button class="tab active">
                    Aceitos <span class="badge"><?= isset($_SESSION['contador_aceitos']) ? $_SESSION['contador_aceitos'] : 0 ?></span>
                </button>
                </button>
            </div>

            <div class="tabs">

                <button class="tab active">
                    Pendentes <span class="badge"><?= isset($_SESSION['contador_pendentes']) ? $_SESSION['contador_pendentes'] : 0 ?></span>

            </div>

            <div class="tabs">
                <button class="tab active" onclick="window.location.href='../public/logout.php';">Logout </button>
            </div>

            <div class="filter" style="max-height: 600px; overflow-y: auto;">
                <?php
                if (isset($_SESSION['dados_busca_recusados_e_concluidos'])) {
                    echo $_SESSION['dados_busca_recusados_e_concluidos']; // Mostrar pedidos recusados e concluídos
                }
                ?>
            </div>
        </aside>

        <!-- Coluna do meio -->
        <main class="detalhes">
            <form action="../controllers/controlador_prestador.php" method="post" id="formulario-pedido">
                <!-- Botão de status online/offline -->
                <div class="status-prestador" id="botao-status">
                    <!--<span id="icone-status"></span>-->
                    <a href="pagina_prestador.php?disponibilidade=<?= $idUsuario ?>">
                        <span id="texto-status"><?= $usuario['disponibilidade'] === 'disponivel' ? 'Online' : 'Offline' ?></span>
                    </a>
                </div>

                <!-- Mostrar os pedidos aceitos -->
                <div class="pedido-detalhado">
                    <div class="linha">
                        <?php
                        // Exibir os pedidos aceitos
                        if (isset($_SESSION['dados_busca_aceitos'])) {
                            echo $_SESSION['dados_busca_aceitos'];
                        }
                        ?>
                    </div>

                    <!-- Mostrar os pedidos pendentes -->
                    <div class="pedido-detalhado">
                        <div class="linha">
                            <?php
                            // Exibir os pedidos pendentes
                            if (isset($_SESSION['dados_busca_pendentes'])) {
                                echo $_SESSION['dados_busca_pendentes'];
                            }
                            ?>
                        </div>
                    </div>

            </form>
        </main>
    </div>
</body>

</html>