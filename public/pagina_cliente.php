<?php
require_once '../controllers/controlador_cliente.php'; // Chama o controlador
require_once '../models/chavePix.php';

$distancia = null;
if (isset($_GET['distancia'])) {
  $distancia = floatval($_GET['distancia']);
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!--Estilos desativados temporariamente para testes
  <link rel="stylesheet" href="../css/style_pagina_cliente.css">
  <link rel="icon" type="image/x-icon" href="../imagens/guincho.png">
  -->
    <title>Página Pós-Login | Birla Car</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

</head>

<body>
    <div class="dashboard-container">

        <button type="button" class="logout-btn" onclick="window.location.href='../public/logout.php';">Logout</button>

        <div class="welcome-box">
            <h1><?= htmlspecialchars($boasVindas) ?></h1>
            <p>Estamos prontos para te ajudar com serviços automotivos 24 horas.</p>
        </div>

        <form class="content-grid" action="../controllers/controlador_cliente.php" method="post">

            <div class="card">
                <h3>Troca de Pneu</h3>
                <p>Solicite ajuda para substituição de pneus rapidamente.</p>
                <br>
                <button name="mostrar" value="pneu">Ver Serviços</button>
            </div>

            <div class="card">
                <h3>Solicitar Guincho</h3>
                <p>Chame um reboque para sua localização atual.</p>
                <br>
                <button name="mostrar" value="guincho">Ver Serviço</button>
            </div>

            <div class="card">
                <h3>Pane seca</h3>
                <p>Solicite ajuda para não sem combustível.</p>
                <br>
                <button name="mostrar" value="pane">Ver Serviços</button>
            </div>

            <div class="card">
                <h3>Bateria</h3>
                <p>Solicite ajuda para não ficar com a bateria velha.</p>
                <br>
                <button name="mostrar" value="bateria">Ver Serviços</button>
            </div>

            <div class="card">
                <h3>Chaveiro 24h</h3>
                <p>Perdeu a chave? A gente resolve!</p>
                <br>
                <button name="mostrar" value="chaveiro">Ver Serviços</button>
            </div>

            <div class="card">
                <h3>Lava Rápido</h3>
                <p>Solicite agora e não deixe o carro sujo.</p>
                <br>
                <button name="mostrar" value="lavagem">Ver Serviços</button>
            </div>
        </form>

        <div class="content-grid">
            <?php if (isset($_SESSION['dados_busca'])) {
                echo $_SESSION['dados_busca'];
            } else {
            }
            ?>
        </div>
        <br>
    </div>

    <!--
  <div class="card">
    <h3>José da Silva</h3>
    <p><strong>Serviço:</strong> Serviços de Lava carro </p>
    <p><strong>Preço:</strong> R$ 120,00</p>
    <p><strong>Tempo de Serviço:</strong> 30 minutos</p>
    <p class="enderecoDestino"><strong>Endereço:</strong> Rua João Amado Coutinho, 158</p>
    <br>
    <button type="button" class="btn-mostrar-mapa" endereco-prestador="Rua João Amado Coutinho, 158"> Solicitar </button>
  </div>
    -->

    <br>
    <div id="map" style="display: none;"></div>
    <br><br>
    <input id="enderecoDestino" placeholder="Digite o endereço de destino" disabled />
    <br><br>
    <button id="btnDestino" onclick="geocodificarDestino()" disabled>Definir Destino</button>
    <br><br>
    <button onclick="geocodificarEndereco()">Confirmar Endereço</button>
    <br><br>
    <div id="resultado"></div>
    <br><br>
    <button onclick="mostrarResultado()">Confirmar Serviço</button>

    <?php if ($distancia !== null): ?>
        <div class="distancia-info">
            <p><strong>Distância recebida:</strong> <?= $distancia ?> km</p>
            <p><strong>Valor estimado:</strong> R$ <?= number_format($distancia * 2.5, 2, ',', '.') ?></p>
        </div>
    <?php endif; ?>

    <script src="./app/script_chavePix.js"></script>
    <div class="pix-container">
        <h2>Pagamento via PIX</h2>
        <img src="data:image/png;base64, <?= base64_encode($image) ?>" alt="QR Code" />
        <br>
        <button id="copiar-btn" class="copy-btn" onclick="copiarPix()">Copiar código PIX</button>
        <div id="pix-text" style="display: none;">
            <?= $payloadQrCode ?>
        </div>
        <span id="copy-status" class="copy-status"></span>
    </div>

    <script src="./app/script_cliente.js"></script>
</body>

</html>