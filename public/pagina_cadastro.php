<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../controllers/controlador_cadastro.php'; // Chama o controlador

$erroMensagem = isset($_SESSION['erroCadastro']) ? $_SESSION['erroCadastro'] : null;
unset($_SESSION['erroCadastro']);
$cadastroMensagem = isset($_SESSION['cadastro']) ? $_SESSION['cadastro'] : null;
unset($_SESSION['cadastro']);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"> 
    <link rel="icon" href="../imagens/guincho.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/cadastro.css">
    <title>Criar conta</title>
</head>

<body>
    <button class="back-button" onclick="history.back()">Voltar</button>

    <main id="form_container">
        <div id="form_header">
            <h1 id="form_title">
                CRIAR CONTA
            </h1>
            <a href="pagina_login.php" style="display: flex; align-items: center; gap: 8px; text-decoration: none; color: black;">
                <span style="font-size: 18px;">Login</span>
                <button class="btn-default">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </button>
            </a>
        </div>

        <form action="../controllers/controlador_cadastro.php" method="post" id="form">
            <div id="input_container">

                <div class="usuario">
                    <label for="tipo" class="form-label">Tipo de Usuario</label>
                    <div class="input-field">
                        <select name="tipoUsuario" id="tipoUsuarioId" class="form-control">
                            <?php foreach ($tiposUsuarioCadastro as $Usuarios): ?>
                                <option value="<?php echo $Usuarios; ?>"><?php echo $Usuarios; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="name" class="form-label">Primeiro nome</label>
                    <div class="input-field">
                        <input type="text" name="pNome" id="pNome" class="form-control" placeholder="Fulano">
                        <i class="fa-regular fa-user"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="last_name" class="form-label">Último nome</label>
                    <div class="input-field">
                        <input type="text" name="sNome" id="sNome" class="form-control" placeholder="De Tal">
                        <i class="fa-regular fa-user"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="birthdate" class="form-label">Nascimento</label>
                    <div class="input-field">
                        <input type="date" name="dataNascimento" id="datanascimento" class="form-control">
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="email" class="form-label">E-mail</label>
                    <div class="input-field">
                        <input type="email" name="email" id="email" class="form-control" placeholder="exemplo@gmail.com">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="password" class="form-label">Senha</label>
                    <div class="input-field">
                        <input type="password" name="senha" id="senha" class="form-control" placeholder="*******">
                        <i class="fa-regular fa-eye-slash password-icon"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="confirm_password" class="form-label">Confirmar senha</label>
                    <div class="input-field">
                        <input type="password" name="confirmaSenha" id="confirmaSenha" class="form-control" placeholder="*******">
                        <i class="fa-regular fa-eye-slash password-icon"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario_cliente">
                    <label for="cpf" class="form-label">CPF</label>
                    <div class="input-field">
                        <input type="text" name="cpf" id="cpf" class="form-control" placeholder="123.456.789-00">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario_prestador">
                    <label for="cnpj" class="form-label">CNPJ</label>
                    <div class="input-field">
                        <input type="text" name="cnpj" id="cnpj" class="form-control" placeholder="12.345.678/0001-90">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label for="phone" class="form-label">Telefone</label>
                    <div class="input-field">
                        <input type="tel" name="telefone" id="telefone" class="form-control" placeholder="(11) 91234-5678">
                        <i class="fa-regular fa-phone"></i>
                    </div>
                    <span class="error"></span>
                </div>

                <div class="usuario">
                    <label class="form-label">GÊNERO</label>
                    <div class="radio-group">
                        <?php foreach ($generosCadastro as $genero):
                        ?>
                            <div class="radio-box">
                                <input type="radio" name="genero" value="<?php echo $genero; ?>">
                                <label for="genero" class="form-label"><?php echo $genero; ?></label>
                            </div>
                        <?php endforeach;
                        ?>
                        <span class="error"></span>
                    </div>
                </div>

                <div class="usuario">
                    <label for="cep" class="form-label">CEP</label>
                    <div class="input-field">
                        <input type="text" name="cep" id="cep" class="form-control" placeholder="00000-000">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="endereco_usuario">
                    <label for="address" class="form-label">ENDEREÇO</label>
                    <div class="input-field">
                        <input type="text" name="rua" id="rua" class="form-control" placeholder="Rua Jorge Mahfuz n°43">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="endereco_usuario">
                    <label for="number" class="form-label">NUMERO</label>
                    <div class="input-field">
                        <input type="text" name="numero" id="numero" class="form-control" placeholder="Ex: 123">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="endereco_usuario">
                    <label for="complemento" class="form-label">COMPLEMENTO</label>
                    <div class="input-field">
                        <input type="text" name="complemento" id="complemento" class="form-control" placeholder="APTO 114 TORRE 14">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="endereco_usuario">
                    <label for="bairro" class="form-label">BAIRRO</label>
                    <div class="input-field">
                        <input type="text" name="bairro" id="bairro" class="form-control" placeholder="Ex: Lobato">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="endereco_usuario">
                    <label for="cidade" class="form-label">CIDADE</label>
                    <div class="input-field">
                        <input type="text" name="cidade" id="cidade" class="form-control" placeholder="EX: LIMEIRA">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="endereco_usuario">
                    <label for="estado" class="form-label">ESTADO</label>
                    <div class="input-field">
                        <input type="text" name="estado" id="estado" class="form-control" placeholder="EX: LIMEIRA">
                        <i class="fa-regular fa-id-card"></i>
                    </div>
                    <span id="message"></span>
                </div>

                <div class="usuario_cliente">
                    <label for="cadastroVeicular">Cadastre seu Veículo (Opcional)</label>
                    <div class="veiculo-grid">
                        <div class="input-box">
                            <label for="marcaVeiculo" class="form-label">MARCA</label>
                            <div class="input-field">
                                <input type="text" name="marcaVeiculo" id="marcaVeiculo" class="form-control" placeholder="EX: BYD">
                                <i class="fa-regular fa-id-card"></i>
                            </div>
                            <span class="error"></span>
                        </div>

                        <div class="input-box">
                            <label for="modeloVeiculo" class="form-label">MODELO</label>
                            <div class="input-field">
                                <input type="text" name="modeloVeiculo" id="modeloVeiculo" class="form-control" placeholder="EX: Honda">
                                <i class="fa-regular fa-id-card"></i>
                            </div>
                            <span class="error"></span>
                        </div>

                        <div class="input-box">
                            <label for="anoVeiculo" class="form-label">ANO</label>
                            <div class="input-field">
                                <input type="text" name="anoVeiculo" id="anoVeiculo" class="form-control" placeholder="EX: 2020">
                                <i class="fa-regular fa-id-card"></i>
                            </div>
                            <span class="error"></span>
                        </div>

                        <div class="input-box">
                            <label for="placaVeiculo" class="form-label">PLACA</label>
                            <div class="input-field">
                                <input type="text" name="placaVeiculo" id="placaVeiculo" class="form-control" placeholder="EX: ABC-1234">
                                <i class="fa-regular fa-id-card"></i>
                            </div>
                            <span class="error"></span>
                        </div>
                    </div>
                </div>

                <div class="usuario_prestador">
                    <label class="form-label">SERVIÇOS OFERECIDOS</label>
                        <!-- Modificado pelo chat  -->
                    <div class="checkbox-group">
                        <?php foreach ($tipoServicos as $servico): ?>
                            <?php
                            $id = $servico; // Usar o nome do serviço como ID
                            ?>

                            <div class="checkbox-box">
                                <input type="checkbox" id="check_<?php echo $id; ?>"
                                    onchange="toggleServicoInputs('<?php echo $id; ?>')">
                                <label for="check_<?php echo $id; ?>"><?php echo $servico; ?></label>
                            </div>

                            <div class="servico-detalhes" id="detalhes_<?php echo $id; ?>" style="display: none; margin-left: 20px;">

                                <div class="input-box">
                                    <label>Descrição do serviço - <?php echo $servico; ?></label>
                                    <textarea
                                        name="servicos[<?php echo $servico; ?>][descricao]"
                                        placeholder="Descreva o serviço de <?php echo $servico; ?>"></textarea>
                                </div>

                                <div class="input-box">
                                    <label>Preço do serviço - <?php echo $servico; ?></label>
                                    <input
                                        type="text"
                                        name="servicos[<?php echo $servico; ?>][preco]"
                                        placeholder="R$ 300,00">
                                </div>

                                <div class="input-box">
                                    <label>Tempo estimado - <?php echo $servico; ?></label>
                                    <input
                                        type="text"
                                        name="servicos[<?php echo $servico; ?>][tempo]"
                                        placeholder="Ex: 120 minutos">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>


                <button type="submit" name="cadastrar" id="cadastrar" class="btn-submit">CADASTRAR</button>

                <div id="mensagem_erro">
                    <?php if ($erroMensagem): ?>
                        <?php if (is_array($erroMensagem)): ?>
                            <?php foreach ($erroMensagem as $erro): ?>
                                <p class="error-message"><?php echo $erro; ?></p>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="error-message"><?php echo $erroMensagem; ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if ($cadastroMensagem): ?>
                        <p class="error-message"><?php echo $cadastroMensagem ?></p>
                    <?php endif; ?>
                </div>

            </div>
        </form>
    </main>
    <script src="./app/script_cadastro.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
</body>

</html>