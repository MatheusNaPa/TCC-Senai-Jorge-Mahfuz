<?php
include_once "./controllers/controlador_index.php";

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link rel="icon" type="image/x-icon" href="imagens/guincho.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/testiomonials.css">
    <link rel="stylesheet" href="css/styles.css"> 
    <link rel="stylesheet" href="comentarios.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <title>BIRLA CAR</title>
</head>

<body>
    <header>
        <nav id="navbar">
            <img src="./imagens/DDDD.png" style="width: 150px;">
            <i class="" id="nav_logo"> BIRLA CAR </i>
            <ul id="nav_list">
                <li class="nav-item active">
                    <a href="#home">INICIO</a>
                </li>
                <li class="nav-item">
                    <a href="#menu">SERVIÇOS</a>
                </li>
                <li class="nav-item">
                    <a href="#PROFISSIONAIS">PARA PROFISSIONAIS</a>
                </li>
                <li class="nav-item">
                    <a href="#serviço-funcionario">PARA EMPRESAS</a>
                </li>
                <li class="nav-item">
                    <a href="#comentarios">AVALIAÇÕES</a>
                </li>
            </ul>

            <button id="btn-default1" class="btn-default">
                <a href="./public/pagina_cadastro.php">CRIAR CONTA</a>
            </button>
            <button id="btn-default2" class="btn-default">
                <a href="./public/pagina_login.php">LOGIN</a>
            </button>

            <button id="mobile_btn">
                <i class="fa-solid fa-bars"></i>
            </button>

        </nav>
        <div id="mobile_menu">
            <ul id="mobile_nav_list">
                <li class="nav-item active">
                    <a href="#home">Início</a>
                </li>

                <li class="nav-item ">
                    <a href="#menu">Serviços</a>
                </li>

                <li class="nav-item">
                    <a href="#testimonials">Avaliações</a>
                </li>

                <li class="nav-item">
                    <a href="#PROFISSIONAIS">PARA PROFISSIONAIS</a>
                </li>

                <li class="nav-item">
                    <a href="#EMPRESAS">PARA EMPRESAS</a>
                </li>
            </ul>

            <button id="btn-default1" class="btn-default">
                <a href="public/pagina_cadastro.php">CRIAR CONTA</a>
            </button>

            <button id="btn-default2" class="btn-default">
                <a href="public/pagina_login.php">LOGIN</a>
            </button>
        </div>
    </header>

    <main id="content">
        <section id="home">
            <div class="shape"></div>
            <div id="cta">

                <h1 class="title">
                    Serviços a qualquer hora
                    <span>24 horas para você !</span>
                </h1>

                <p class="description">
                    Somos uma plataforma digital inovadora que facilita a conexão rápida e eficiente entre motoristas e motociclistas e prestadores de serviços
                    essenciais em momentos de emergência nas estradas.
                    Seja para um pneu furado, falta de combustível ou outros imprevistos, oferecemos assistência imediata,
                    garantindo que você continue sua viagem com segurança e tranquilidade.
                </p>
            </div>

            <div id="banner">
                <img src="./imagens/hero.png" alt="">
            </div>
        </section>

        <section id="menu">
            <h2 class="section-title">Serviços</h2>
            <h3 class="section-subtitle">24 horas por dia</h3>
            <div id="services">

                <div class="service">
                    <h3 class="service-title">
                        <a href="./public/service/trocapneu.php" class="service-link">Troca de Pneu</a><br><br>
                        <img src="./imagens/roda.png" class="service-image" alt="">
                    </h3>
                </div>

                <div class="service">
                    <h3 class="service-title">
                        <a href="./public/service/guincho.php" class="service-link">Guincho</a><br><br>
                        <img src="./imagens/gui.png" class="service-image" alt="">
                    </h3>
                </div>

                <div class="service">
                    <h3 class="service-title">
                        <a href="./public/service/paneseca.php" class="service-link">Pane Seca</a><br><br>
                        <img src="./imagens/paneseca.png" class="service-image" alt="">
                    </h3>
                </div>

                <div class="service">
                    <h3 class="service-title">
                        <a href="./public/service/bateria.php" class="service-link">Bateria</a><br><br>
                        <img src="./imagens/bate.png" class="service-image" alt="">
                    </h3>
                </div>

                <div class="service">
                    <h3 class="service-title">
                        <a href="./public/service/chaveiro.php" class="service-link">Chaveiro</a><br><br>
                        <img src="./imagens/chave.png" class="service-image" alt="">
                    </h3>
                </div>

                <div class="service">
                    <h3 class="service-title">
                        <a href="./public/service/lavarapido.php" class="service-link">Lava-Rapido</a><br><br>
                        <img src="./imagens/lavaa.png" class="service-image" alt="">
                    </h3>
                </div>
            </div>
        </section>

        <section id="PROFISSIONAIS">
            <div id="cta1">
                <div class="profissional">
                    <h1>PARA PROFISSIONAIS<br><span>Guincheiro e Socorrista </span> </h1>
                </div> <br></br> <br></br>


                <div class="container">
                    <div class="cifrao">
                        <img src="./imagens/cifrao.png" alt="">
                        <h6 class="title-profissional">Autonomia</h6>
                        <p>Você escolhe sua própria tabela de preços e quais serviços pode oferecer.</p>
                    </div>

                    <div class="dinheiro">
                        <img src="./imagens/dinheiro.png" alt="">
                        <h6 class="title-profissional">DINHEIRO</h6>
                        <p> Defina suas formas de pagamento e receba direto do usuário pelo serviço realizado</p>
                    </div>

                    <div class="tempo">
                        <img src="./imagens/tempo.png" alt="">
                        <h6 class="title-profissional">TEMPO</h6>
                        <p>Não perca tempo fazendo orçamentos. Seja acionado somente quando o serviço estiver fechado.</p>
                    </div>

                    <div class="mapa">
                        <img src="./imagens/mapa.png" alt="">
                        <h6 class="title-profissional">MAPA</h6>
                        <p>O Birla Car abre a rota sugerida no GPS de sua preferência.</p>
                    </div>

                    <div class="megafone">
                        <img src="./imagens/megafone.png" alt="">
                        <h6 class="title-profissional">MEGAFONE</h6>
                        <p>O Birla Car investe constantemente para aumentar a exposição do aplicativo.</p>
                    </div>

                    <div class="eficiencia">
                        <img src="./imagens/Eficiencia.png" alt="">
                        <h6 class="title-profissional">EFICIÊNCIA</h6>
                        <p>A melhor taxa de retorno para seus serviços. Economize tempo, combustível e telefone.</p>
                    </div>

                    <div class="liberdade">
                        <img src="./imagens/liberdade.png" alt="">
                        <h6 class="title-profissional">LIBERDADE</h6>
                        <p>Não é exigida exclusividade Faça seu próprio horário.</p>
                    </div>

                    <div class="seguranca">
                        <img src="./imagens/seguranca.png" alt="">
                        <h6 class="title-profissional">SEGURANÇA</h6>
                        <p>Os dados de todos profissionais ficam protegidos em nossa base.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="serviço-funcionario">
            <div>
                <img src="./imagens/24h.jpg" alt="">
                <img src="./imagens/DF.jpg" alt="">
                <img src="./imagens/li.jpg" alt="">
            </div>
        </section>

        <section id="PROFISSIONAIS">
            <div id="cta1">
                <div class="profissional">
                    <h1>
                        Associações e Empresas
                    </h1>
                </div>
        </section>

        <section id="comentarios">
            <div id="carouselComentarios" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
                <div class="carousel-inner">
                    <?php
                    $total = count($avaliacoesCliente);
                    $porSlide = 2;
                    for ($i = 0; $i < $total; $i += $porSlide):
                    ?>
                        <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                            <div class="container py-4">
                                <div class="row justify-content-center">
                                    <?php for ($j = $i; $j < $i + $porSlide && $j < $total; $j++): ?>
                                        <div class="col-md-6 mb-4">
                                            <div class="card bg-white shadow-sm h-100 p-4">
                                                <h5 class="card-title">Cliente: <?php echo $avaliacoesCliente[$j]['nome_avaliador']; ?></h5>
                                                <p><strong>Prestador:</strong> <?php echo $avaliacoesCliente[$j]['nome_avaliado']; ?></p>
                                                <p><strong>Tipo de Serviço:</strong> <?php echo $avaliacoesCliente[$j]['tipo_servico']; ?></p>
                                                <p><strong>Endereço:</strong> <?php echo $avaliacoesCliente[$j]['endereco']; ?></p>
                                                <p><strong>Valor:</strong> R$ <?php echo $avaliacoesCliente[$j]['valor_servico']; ?></p>
                                                <p><strong>Tempo Estimado:</strong> <?php echo $avaliacoesCliente[$j]['tempo_estimado']; ?></p>
                                                <p><strong>Avaliação:</strong>
                                                    <?php
                                                    $nota = intval($avaliacoesCliente[$j]['nota']);
                                                    for ($s = 0; $s < 5; $s++) {
                                                        echo '<i class="fa-solid fa-star" style="color:' . ($s < $nota ? '#ffc107' : '#e4e5e9') . ';"></i>';
                                                    }
                                                    ?>
                                                </p>
                                                <p><strong>Comentário:</strong> "<?php echo $avaliacoesCliente[$j]['comentario']; ?>"</p>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

                <!-- Botões de navegação 
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselComentarios" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselComentarios" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
            </div>
            -->

        </section>

    </main>

    <footer>

        <div id="footer_items">
            <span id="copyright">
                &copy 2025 BIRLA CAR
            </span>

            <div class="social-media-buttons">
                <a href="">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>

                <a href="">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="">
                    <i class="fa-brands fa-facebook"></i>
                </a>
            </div>
        </div>
    </footer>
    <!-- <script src="./app/script.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>