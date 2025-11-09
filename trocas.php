<!-- Trocas - PHP -->

<?php
include('php/conexao.php');
session_start();    // Inicia a sessão do usuário

// Verifica se o usuário está logado
if (!isset($_SESSION['user_cpf'])) {
  header('Location: login.html');  // Redireciona para a página de login se não estiver logado
  exit();
}

$sql = "SELECT l.imagem, l.titulo, l.autor, l.genero, l.objetivo, l.descricao, l.usuario_id, l.id, u.nome, u.endereco FROM livros l JOIN usuarios u ON l.usuario_id = u.cpf ORDER BY l.data_postagem DESC";
$result = mysqli_query($conexao, $sql);    // Seleciona os livros do banco de dados para serem exibidos cada critério
?>

<!-- Trocas - HTML -->

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Trocas - Capivara Bookshelf</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!-- Favicons -->
  <link href="assets/img/capifavicon.png" rel="icon">
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Mentor
  * Template URL: https://bootstrapmade.com/mentor-free-education-bootstrap-theme/
  * Updated: Jun 02 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="courses-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <img src="assets/img/capilogo.png" alt="">
        <h1 class="sitename">Capivara bookshelf</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.html">Home<br></a></li>
          <li><a href="sobre.html">Sobre</a></li>
          <li><a href="membros.html">Membros</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="postar.php">Publique seu livro!</a>
      <a class="btn-getstarted" href="php/logout.php">Fazer logout</a>

    </div>
  </header>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Trocas</h1>
              <p class="mb-0">Bem vindo à página de trocas! Seja consciente e gentil com os outros usuários :)</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Trocas</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Posts Section -->
    <section id="courses" class="courses section">
      <div class="container">

        <!-- Barra de Busca -->
        <div class="search-bar d-flex justify-content-between align-items-center mb-4">
          <h1>Todos os livros</h1>

          <form action="busca.php" class="search-form d-flex" method="POST">
            <input type="text" name="busca" placeholder="Título, autor, gênero, objetivo, cidade" class="form-control me-2">
            <button type="submit" class="btn btn-primary">Buscar</button>
          </form>
        </div>
        <hr><br>

        <!-- DIV do loop para que cada novo livro publicado apareça no site -->
        <div class="row g-3">
          <?php while ($row = mysqli_fetch_assoc($result)) { ?> <!-- Enquanto receber os dados do banco de dados, ele monta os posts -->
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" style="max-height: 55%;" data-aos="zoom-in" data-aos-delay="200">

              <div class="course-item">
                <div class="course-tipo">
                  <!-- Faixa superior contendo a categoria e o botão de excluir -->
                  <div class="faixa-superior">
                    <p class="categoria"><strong><?php echo $row['objetivo']; ?></strong></p>

                    <!-- Botão de excluir aparece apenas para o usuário que fez o post -->
                    <?php if ($_SESSION['user_cpf'] == $row['usuario_id']) { ?>
                      <form method="POST" action="php/procExcluir.php" class="delete-post-form">
                        <input type="hidden" name="id_livro" value="<?php echo $row['id']; ?>">
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(this.form)">
                          <i class="bi bi-trash-fill"></i>
                        </button>
                      </form>
                    <?php } ?>

                    <!-- Botão de denunciar aparece para todos os usuários, menos o que fez o post -->
                    <?php if ($_SESSION['user_cpf'] != $row['usuario_id']) { ?>
                      <form method="POST" action="denuncia.php" class="delete-post-form">
                        <input type="hidden" name="usuario_denunciado" value="<?php echo $row['usuario_id']; ?>">
                        <input type="hidden" name="id_livro" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger">
                          <i class="bi bi-exclamation-triangle-fill"></i>
                        </button>
                      </form>
                    <?php } ?>

                  </div>
                </div>

                <img src="php/<?php echo $row['imagem'] ?>" style="display: block; margin-left: auto; margin-right: auto; width: 100%; height: auto;">

                <div class="course-content">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="category"><?php echo $row['genero']; ?></p>
                    <p class="category"><?php echo $row['autor']; ?></p>
                  </div>

                  <h3><a href="https://chat-y46o.onrender.com" target="_blank"><?php echo $row['titulo']; ?></a></h3>
                  <p class="description"><?php echo $row['descricao']; ?></p>
                  <h3><a href="https://chat-y46o.onrender.com" target="_blank">Chat!</a></h3>

                  <hr>

                  <div class="d-flex justify-content-between align-items-center ">
                    <form action="avaliacoes.php" method="POST">
                      <input type="hidden" name="usuario_id" value="<?php echo $row['usuario_id']; ?>">
                      <button type="submit" class="btn btn-perfil">
                        <?php echo $row['nome']; ?>
                      </button>
                    </form>

                    <!-- Exibe o botão de avaliação apenas se o usuário for diferente do sendo avaliado -->
                    <?php if ($row['usuario_id'] != $_SESSION['user_cpf']) { ?>
                      <div class="trainer-rank d-flex align-items-center">
                        <form method="POST" action="avaliar.php">
                          <input type="hidden" name="usuario" value="<?php echo $row['usuario_id']; ?>">
                          <button type="submit" class="btn btn-perfil">
                            <i class="bi bi-star"></i>
                          </button>
                        </form>
                      </div>
                    <?php } ?>
                  </div>
                  <div class="d-flex align-items-center cidade">
                    <i class="bi category"><?php echo $row['endereco'] ?></i>
                  </div>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
        <hr><br>
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
          <p>Entre em contato diretamente conosco! <a href="">capivarabookshelf@gmail.com</a></p>
        </div>
      </div>
      <!-- Fim do loop -->
      </div>
    </section><!-- End Post Section -->

  </main>

  <!--<footer id="footer" class="footer position-relative">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Mentor</span>
          </a>
          <div class="footer-contact pt-3">
            <p>A108 Adam Street</p>
            <p>New York, NY 535022</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
            <p><strong>Email:</strong> <span>info@example.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Our Newsletter</h4>
          <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Mentor</strong> <span>All Rights Reserved</span></p>
      <div class="credits">-->

  <!-- All the links in the footer should remain intact. -->
  <!-- You can delete the links only if you've purchased the pro version. -->
  <!-- Licensing information: https://bootstrapmade.com/license/ -->
  <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->

  <!--Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>-->

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Função de confirmação de exclusão do post -->
  <script>
    function confirmDelete(form) {
      if (confirm('Tem certeza que deseja excluir este post? Esta ação não pode ser desfeita.')) {
        form.submit(); //Envia o formulário após confirmação
      }
    }
  </script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>