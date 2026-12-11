<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviço de Recarga de Bateria - 24h</title>
    <link rel="icon" type="image/x-icon" href="../../imagens/guincho.png">
    <style>
        body {
            height: 1000px;
            background-image: url('../../imagens/bateria.png');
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
        <h1>Serviço de Recarga de Bateria</h1>
        <h2>Auxiliar de Partida - 24h</h2>
        <p>Se esqueceu a lanterna acesa, o som do carro ligado ou se o veículo ficou vários dias sem dar partida e acabou ficando sem bateria? Não se preocupe! Com o <strong>Birla Car</strong> você pode solicitar um serviço de auxiliar de partida.</p>
        <p>O serviço de recarga de bateria é destinado apenas para veículos cuja parte elétrica esteja em perfeitas condições. Ele atende casos em que a bateria descarregou devido ao longo tempo sem uso ou ao consumo excessivo de acessórios sem que o alternador recarregasse o sistema.</p>
        <p>Com o <strong>Birla Car</strong> você encontra socorristas próximos ao local do atendimento. O sistema apresenta várias opções e você pode escolher a mais adequada: menor valor, melhor avaliação ou melhor forma de pagamento. Pague em dinheiro ou cartão diretamente ao profissional. Consulte a disponibilidade no momento da contratação.</p>
        <!-- Links atualizados com PHP -->
        <a href="../pagina_cadastro.php" class="btn">Criar Cadastro</a> <!-- Link para a página PHP de cadastro -->
        <a href="../pagina_login.php" class="btn">Solicitar Serviço</a> <!-- Link para a página PHP de solicitação de serviço -->
    </div>
</body>
</html>
>
