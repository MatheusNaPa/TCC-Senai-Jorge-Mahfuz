<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guincho 24 Horas</title>
    <link rel="icon" type="image/x-icon" href="../../imagens/guincho.png">
    <button class="back-button" onclick="history.back()">Voltar</button>
    
    <style>
        body {
            height: 1000px;
            background-image: url('../../imagens/guinchoo.png');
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
        h1 {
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
        <h1>Guincho 24 Horas</h1>
        <p>Precisa de ajuda na estrada? Nosso serviço de guincho está disponível 24 horas por dia para garantir o transporte seguro do seu veículo. Utilizamos equipamentos modernos e equipe especializada para oferecer um atendimento rápido e eficiente.</p>
        <p>Com o <strong>Birla car</strong>, você encontra guincheiros e empresas próximas, com os melhores preços, avaliações de usuários e diversas formas de pagamento, incluindo dinheiro e cartão de crédito ou débito. Consulte a disponibilidade na hora do orçamento e garanta um serviço confiável.</p>
        <a href="../pagina_cadastro.php" class="btn" style= >Criar Cadastro</a>
        <a href="../pagina_login.php" class="btn">Solicitar Serviço</a>
    </div>
</body>
</html>
