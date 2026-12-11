<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviço de Lava-Rápido - 24h</title>
    <link rel="icon" type="image/x-icon" href="../../imagens/guincho.png">
    <style>
        body {
            height: 1000px;
            background-image: url('../../imagens/lava-rapido.png');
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
        <h1>Serviço de Lava-Rápido</h1>
        <h2>Atendimento 24h</h2>
        <p>Seu carro precisa de uma limpeza completa? Com o <strong>Birla Car</strong>, você encontra os melhores serviços de lava-rápido perto de você!</p>
        <p>Nosso serviço de lava-rápido garante a limpeza interna e externa do seu veículo, proporcionando mais brilho, higiene e conservação. Oferecemos desde lavagens simples até serviços completos com polimento e higienização interna.</p>
        <p>Com o <strong>Birla Car</strong>, você pode comparar opções de lava-rápidos próximos, escolher entre preços, avaliações e formas de pagamento mais convenientes. Agende sua lavagem com facilidade e mantenha seu carro sempre limpo e bem cuidado.</p>
        <a href="../pagina_cadastro.php" class="btn" style= >Criar Cadastro</a>
        <a href="../pagina_login.php" class="btn">Solicitar Serviço</a>
    </div>
</body>
</html>
