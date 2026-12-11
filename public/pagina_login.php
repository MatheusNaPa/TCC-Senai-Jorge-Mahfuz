<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$cadastroMensagem = isset($_SESSION['cadastro']) ? $_SESSION['cadastro'] : null;
unset($_SESSION['cadastro']);
$erroMensagem = isset($_SESSION['erroLogin']) ? $_SESSION['erroLogin'] : null;
unset($_SESSION['erroLogin']); // Limpa a mensagem após exibir
?>
 
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../css/style_login.css"> 
    <link rel="icon" href="../imagens/guincho.png" type="image/x-icon">
    <title>Login</title>
</head>
<body>
    <button class="back-button" onclick="history.back()">Voltar</button>

    <main id="form_container">
        <div id="form_header">
            <h1 id="form_title">Login</h1>  
        </div>
        <?php if (!empty($erroMensagem)): ?>
            <p style="color: red; text-align: center;"><?= $erroMensagem ?></p>
        <?php endif; ?>
        <?php if (!empty($cadastroMensagem)): ?>
            <p style="color: green; text-align: center;"><?= $cadastroMensagem ?></p>
        <?php endif; ?>
        <form action="../controllers/controlador_login.php" method="POST">
            <div id="input_container">
                <div class="input-box">
                    <label for="email" class="form-label">E-mail</label>
                    <div class="input-field">
                        <input type="email" name="email" id="email" class="form-control" placeholder="exemplo@gmail.com" required>
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="input-box">
                    <label for="password" class="form-label">Senha</label>
                    <div class="input-field">
                        <input type="password" name="senha" id="senha" class="form-control" placeholder="*******" required>
                        <i class="fa-regular fa-eye-slash password-icon"></i>
                    </div>
                    <span class="error"></span>
                </div>
            </div>
            <br>
            <button type="submit" class="btn-default" name="menu" value="login">
                <i class="fa-solid fa-check"></i>
                Entrar
            </button >
            <p>Não tem uma conta?</p>
            <a href="pagina_cadastro.php" class="btn-default" style="text-decoration: none; display: inline-block; text-align: center;">
            <i class="fa-solid fa-user-plus"></i> Criar conta
            </a>
            
            <?php if (!empty($cadastro)): ?>
                <p style="color: red; text-align: center;"><?= $erroMensagem ?></p>
            <?php endif; ?>
            
        </form>
    </main>

</body>
</html>