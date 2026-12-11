<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troca de Pneu - Serviço 24h</title>
    <link rel="icon" type="image/x-icon" href="../../imagens/guincho.png">
    <button class="back-button" onclick="history.back()">Voltar</button>
    
    <style>
        body {
            height: 1000px;
            background-image: url('../../imagens/pneu.png');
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
        <h1>Troca de Pneu</h1>
        <h2>Serviço 24 horas</h2>
        <p>Em caso de pneu furado, você pode solicitar ajuda através do Birla Car.</p>
        <p>O serviço de troca de pneu é destinado apenas às pessoas que possuem o estepe em boas condições, pois o profissional somente monta o pneu reserva para que o veículo possa se locomover até a borracharia mais próxima. Isso porque a manutenção do pneu furado não pode ser realizada no local de atendimento.</p>
        <p><strong>Importante:</strong> Caso você não tenha um pneu reserva em boas condições para substituir o pneu furado, será necessário solicitar um serviço de guincho para o transporte do veículo até uma borracharia ou centro automotivo.</p>
        <a href="../pagina_cadastro.php" class="btn" style= >Criar Cadastro</a>
        <a href="../pagina_login.php" class="btn">Solicitar Serviço</a>
    </div>
</body>
</html>
