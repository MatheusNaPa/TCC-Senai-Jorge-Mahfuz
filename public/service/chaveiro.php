<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviço de Chaveiro Automotivo - 24h</title>
    <link rel="icon" type="image/x-icon" href="../../imagens/guincho.png">
    <style>
        body {
            background-image: url('../../imagens/chaveiro.png');
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat;

            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            text-align: center;
        }
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background-color: #ff4500;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f8f9fa;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1, h2 {
            color: #ff4500;
        }
        p {
            color: #333;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ff4500;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <button class="back-button" onclick="history.back()">Voltar</button>
    <div class="container">
        <h1>Serviço de Chaveiro Automotivo</h1>
        <h2>Atendimento 24h</h2>
        <p>Perdeu a chave do carro, trancou dentro do veículo ou precisa de um novo chaveiro automotivo? O <strong>Birla Car</strong> está aqui para ajudar!</p>
        <p>Nosso serviço de chaveiro automotivo atende casos de perda de chaves, cópias de emergência, abertura de veículos e confecção de novas chaves codificadas para garantir que você tenha acesso ao seu carro com rapidez e segurança.</p>
        <p>Com o <strong>Birla Car</strong>, você encontra chaveiros especializados próximos ao local do atendimento. Compare preços, avaliações e formas de pagamento para escolher a melhor opção. Pague em dinheiro ou cartão diretamente ao profissional. Consulte a disponibilidade no momento da contratação.</p>
        <a href="../pagina_cadastro.php" class="btn" style= >Criar Cadastro</a>
        <a href="../pagina_login.php" class="btn">Solicitar Serviço</a>
    </div>
</body>
</html>
