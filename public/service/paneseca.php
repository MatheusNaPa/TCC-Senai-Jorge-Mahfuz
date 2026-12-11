<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auxílio de Pane Seca - Falta de Combustível</title>
    <link rel="icon" type="image/x-icon" href="../../imagens/guincho.png">
    <button class="back-button" onclick="history.back()">Voltar</button>
    
    <style>
        body {
            height: 1000px;
            background-image: url('../../imagens/PANE-SECA.png');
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
    <div class="container">
        <h1>Auxílio de Pane Seca</h1>
        <h2>Falta de Combustível</h2>
        <p>Em caso de pane seca no seu veículo, o serviço <strong>Birla Car</strong> está à disposição para ajudar você a encontrar os socorristas mais próximos e garantir o atendimento rápido.</p>
        <p>O auxílio de pane seca consiste na entrega de até 5 (cinco) litros de combustível diretamente no local onde o seu veículo parou, permitindo que você se desloque até o posto de combustível mais próximo para resolver o problema.</p>
        <p>O <strong>Birla Car</strong> facilita a busca por profissionais disponíveis, oferecendo opções filtráveis por preço, prazo de atendimento e avaliações de outros usuários. Verifique a forma de pagamento aceita e, ao contratar o serviço, acompanhe o trajeto do socorrista em tempo real, garantindo mais praticidade e segurança.</p>
        <a href="../pagina_cadastro.php" class="btn" style= >Criar Cadastro</a>
        <a href="../pagina_login.php" class="btn">Solicitar Serviço</a>
    </div>
</body>
</html>
