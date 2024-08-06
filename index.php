<?php
session_start();
 
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA=Compatible" content="IE-edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
       <link rel="stylesheet" href="css/style.css">
        <title>Sombras e Agulhas</title>

    </head>
    <body>
        <header style="background-image: url('img/background-home2.jpg');">
            <div class="container">
                <nav>
                    <a href="index.html">
                        <img src="img/logo.png" alt="Logo">
                    </a>
                    <ul class="ul">
                        <a  href="index.html">Home</a>
                        <a  href="sugestoes.html">Sugestões</a>
                        <a  href="tutoriais.html">Tutoriais</a>
                        <a  href="sobre.html">Sobre Nos</a>
                        <a  href="login.html">Login</a>
                        <a class="btn animate-btn" href="Contato.html">Entre em Contato</a>
                    </ul>
                </nav>
                <section class="banner">
                    <div class="banner-text">
                        <h1>Sombras e Agulhas</h1>
                        <p>Conheça um mundo novo, conquiste novas habilidades, o artesanato manual é para todos que querem aprender, 
                            entre conosco nesta aventura e adquira conhecimentos novos.</p>
                        <a href="tutoriais.html"  class="btn animate-btn">Veja nossas aulas</a>
                    </div>
                    
                </section>
            </div>

        </header>
        <p>
        <a href="reset-password.php" class="btn btn-warning">Redefina sua senha</a>
        <a href="logout.php" class="btn btn-danger ml-3">Sair da conta</a>
    </p>
        <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
        
           <section class="faca-mais">
            <div class="container">
                <div class="faca-mais-text">
                <h3>Descubra esse mundo com a gente.</h3>
                <p>
                    Temos aulas de trico,croche,macrame e entres outros. Com sugestões de lugares para comprar materiais e outros tipos de professores.
                </p>
            </div>
                <div class="faca-mais-img">
                <img src="img/back1.jpg" alt="">
            </div>
            </div>
            <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
           </section>
           <section class="faca-mais">
            <div class="container">
                <div class="faca-mais-img">
                    <img src="img/black2.jpg" alt="">
                </div>
                <div class="faca-mais-text">
                <h3>Arte em Fios.</h3>
                <p>
                    Artesanato é uma forma de expressão cultural que envolve habilidades manuais e criatividade. No mundo do artesanato,
                     o crochê e o tricô são técnicas populares que têm sido passadas de geração em geração. Neste site, 
                    vamos explorar algumas tecnicas e outos tipos de artesanato.
                </p>
            </div>
                
            </div>
           </section>
           <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
           <section class="depoimentos">
            <div class="container">
                <h3>Depoimentos de Alunos</h3>
                <p>Leia oque nossos alunos acharam e comente tambem.</p>
                <div class="cards">
                    <!-- card item 1-->
                    <div class="card-item">
                        <img src="img/menino.PNG" alt="Maria">
                        <p class="nome-user">Roberto</p>
                        <p class="depoimento-user">Lorem ipsum dolor sit,
                             amet consectetur adipisicing elit. 
                             Architecto sapiente natus alias reprehenderit esse,   necessitatibus placeat vitae tenetur, enim sit nostrum autem
                               numquam possimus adipisci repellat. 
                            Laudantium optio itaque quo!</p>
                            <div class="estrelas">
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                            </div>
                    </div>
                    <!--  end card item 1-->
                    <!-- card item 2-->
                    <div class="card-item">
                        <img src="img/me3.jpg" alt="Maria">
                        <p class="nome-user">Creuza</p>
                        <p class="depoimento-user">Lorem ipsum dolor sit,
                             amet consectetur adipisicing elit. 
                             Architecto sapiente natus alias reprehenderit esse, necessitatibus placeat vitae tenetur, enim sit nostrum autem
                               numquam possimus adipisci repellat. 
                            Laudantium optio itaque quo!</p>
                            <div class="estrelas">
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star-o" aria-hidden="true"></i>
                            </div>
                    </div>
                    <!--  end card item 2-->
                    <!-- card item 3-->
                    <div class="card-item">
                        <img src="img/menina.PNG" alt="Maria">
                        <p class="nome-user">Natalia</p>
                        <p class="depoimento-user">Lorem ipsum dolor sit,
                             amet consectetur adipisicing elit. 
                             Architecto sapiente natus alias reprehenderit esse,necessitatibus placeat vitae tenetur, enim sit nostrum autem
                               numquam possimus adipisci repellat. 
                            Laudantium optio itaque quo!</p>
                            <div class="estrelas">
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star" aria-hidden="true"></i>
                                <i class="fa fa-star-half-o" aria-hidden="true"></i>
                            </div>
                    </div>
                    <!--  end card item 3-->
                </div>
            </div>
           </section>
           <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>

           <section class="faca-mais">
            <div class="container">
                <div class="faca-mais-text">
                <h3>Descubra esse mundo com a gente.</h3>
                <p>
                    Temos aulas de trico,croche,macrame e entres outros. Com sugestões de lugares para comprar materiais e outros tipos de professores.
                </p>
            </div>
                <div class="faca-mais-img">
                <img src="img/black3.jpg" alt="">
            </div>
            </div>
           </section>
           <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
           <footer class="footer">
            <div class="container">
                <div class="links">
                    <a href="https://www.facebook.com/mariaclaudia.trentin/"><i class="fa fa-facebook"></i></a>
                    <a href="https://www.instagram.com/sombraseagulhastcc?igsh=YjlmanN5dW5kdWdn"><i class="fa fa-instagram"> </i></a>
                    <a href="https://youtube.com/@mary-cz8oq?si=uclhoc_LNH1TjLPF"><i class="fa fa-youtube"></i></a>
                    <a href="https://wa.me/qr/YJ72JB6DELIMP1"><i class="fa fa-whatsapp"></i></a>

                </div>
                <p>
                    Desenvolvido por Maria Claudia Trentin
                </p>
            </div>
           </footer>
    </body>
</html>