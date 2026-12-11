<?php
include("./conexaoBanco.php"); 

// Função de login
function login($email, $senha){
session_start();  
$conexao = new Conexao();
$mysqli = $conexao->getConnection();


$stmt = $mysqli->prepare("SELECT * FROM usuario WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultemail = $stmt->get_result();

    if($resultemail->num_rows > 0)
    {
        $usuario = $resultemail->fetch_assoc(); // pega o usuário por email

        // Verifica a senha com password_verify
        if (!password_verify($senha, $usuario['senha'])) {
            $_SESSION['erroLogin'] = "Senha incorreta! Por favor verifique a sua senha!";
            header("Location: ../public/pagina_login.php");
            exit();
        }   

            if ($usuario['status'] === 'inativo') {
                $_SESSION['erroLogin'] = "Sua conta está bloqueada. Entre em contato com o administrador."; 
                var_dump($_SESSION);
                header("Location: ../public/pagina_login.php"); 
                exit();
            }
            else{

                if($usuario['id_tipo_usuario'] === 1){
                    $_SESSION['usuario'] = 'cliente';
                    $_SESSION['nome'] = $usuario['nome_completo'];
                    var_dump($_SESSION);
                    header("Location: ../public/pagina_login.php");
                    header("Location: ../public/pagina_cliente.php");
                    exit();
                }
                
                if($usuario['id_tipo_usuario'] === 2){
                    $_SESSION['usuario'] = 'prestador';
                    $_SESSION['nome'] = $usuario['nome'];
                    header("Location: ../public/pagina_prestador.php"); 
                    exit();
                }
                
                if($usuario['id_tipo_usuario'] === 3){
                    $_SESSION['usuario'] = 'empresa';
                    $_SESSION['nome'] = $usuario['nome'];
                    header("Location: ../public/pagina_empresa.php"); 
                    exit();
                }
                
                if ($usuario['id_tipo_usuario'] === 4) {
                    $_SESSION['usuario'] = 'administrador';
                    $_SESSION['nome'] = $usuario['nome'];
                    var_dump($_SESSION);
                    header("Location: ../public/pagina_adm.php");
                    exit();
                }
            }
    } 
    else {
        $_SESSION['erroLogin'] = "E-mail inválido! Por favor, verifique seu email!";
        header("Location: ../public/pagina_login.php");
        exit();
    }
}

// Verifica se há uma ação especificada no formulário (via POST)
if (isset($_POST['menu'])) {
    $menu = $_POST['menu'];
} else {
    // Caso não exista uma ação, define um valor padrão (opcional)
    $menu = null;
}

switch ($menu) {
    case 'login': 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            login($_POST['email'], $_POST['senha']);
        }
        break;

    case 'cadastro': 
        header("Location: ../public/pagina_cadastro.php");
        exit();

    case 'voltar': 
        header("Location: ../index.html");
        exit();

    default: 
        echo "Ação não reconhecida!";
        break;
}

?>
