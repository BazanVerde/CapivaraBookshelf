<!-- Trocas - PHP -->

<?php
session_start();    //Inicia a sessão

// Verifica se o usuário está logado
if (!isset($_SESSION['user_cpf'])) {
  header('Location: login.html');  // Redireciona para a página de login se não estiver logado
  exit();
}
?>

<!-- Trocas - HTML -->

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Publique - Capivara bookshelf</title>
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

<body class="contact-page">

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

      <a class="btn-getstarted" href="trocas.php">Volte a trocar!</a>
      <a class="btn-getstarted" href="php/logout.php">Fazer logout</a>

    </div>
  </header>

  <main class="main">

    <main class="main">

      <!-- Page Title -->
      <div class="page-title" data-aos="fade">
        <div class="heading">
          <div class="container">
            <div class="row d-flex justify-content-center text-center">
              <div class="col-lg-8">
                <h1>Publique seu livro!</h1>
                <p class="mb-0">Faça uma publicação para trocar ou emprestar seu livro!</p>
              </div>
            </div>
          </div>
        </div>
        <nav class="breadcrumbs">
          <div class="container">
            <ol>
              <li><a href="index.html">Home</a></li>
              <li><a href="trocas.php">Trocas</a></li>
              <li class="current">Publicar</li>
            </ol>
          </div>
        </nav>
      </div><!-- End Page Title -->

<!-- Post Form Section -->
<section id="contact" class="contact section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <br><br>
    <div class="row d-flex justify-content-center text-center">
      
      <div class="col-lg-8">
        <form action="php/procPosts.php" method="post" enctype="multipart/form-data">
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="100">
            <label for="imagem">Imagem do livro: *</label><br>
            <input type="file" id="imagem" name="imagem" accept="image/*" required>
          </div>
          <br><br>
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="200">
            <label for="objetivo">Objetivo: *</label><br>
            <select name="objetivo">
              <option value="Troca">Troca</option>
              <option value="Emprestimo">Empréstimo</option>
            </select>
          </div>
          <br><br>
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="300">
            <label for="titulo">Título: *</label><br>
            <input type="text" id="titulo" name="titulo" required placeholder="Informe o título...">
          </div>
          <br><br>
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="400">
            <label for="autor">Autor: *</label><br>
            <input type="text" id="autor" name="autor" placeholder="Informe o autor...">
          </div>
          <br><br>
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="500">
            <label for="genero">Gênero (max. 3): *</label><br>
            <input type="text" id="genero" name="genero" required placeholder="Informe o gênero...">
          </div>
          <br><br>
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="600">
            <label for="descricao">Descrição (breve sinopse, condições do livro): *</label><br>
            <textarea id="descricao" name="descricao" rows="4" cols="50" maxlength="420" placeholder="Diga um pouco sobre o livro...


(max. 420 caracteres)"></textarea><br><br>
          </div>
          <div class="php-email-form" data-aos="fade-up" data-aos-delay="700">
            <input type="hidden" name="tabela" value="livros">
            <button type="submit">Publicar</button>
          </div>
          <br><br>
        </form><!-- Fim Post Form -->
      </div>
      
      <div class="col-lg-4">
        <img src="assets/img/capilivro.png" alt="" data-aos="fade-up" data-aos-delay="300" class="img-fluid">
        <hr><br>
        <p>Entre em contato diretamente conosco! <a href="">capivarabookshelf@gmail.com</a></p>
      </div>
      
    </div>
  </div>
</section>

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
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

</body>

</html>