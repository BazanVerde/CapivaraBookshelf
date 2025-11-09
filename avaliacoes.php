<?php
include('php/conexao.php');
session_start();

// Verifica se o ID do usuário a ser avaliado foi passado via POST
if (isset($_POST['usuario_id'])) {
  $avaliado_id = $_POST['usuario_id'];
} else {
  echo "Usuário não encontrado.";
  exit(); // Encerra o script caso o ID do usuário não tenha sido enviado
}

// Consulta para pegar as informações do usuário avaliado
$sql_usuario = "SELECT nome FROM usuarios WHERE cpf = '$avaliado_id'";
$result_usuario = mysqli_query($conexao, $sql_usuario);

if (mysqli_num_rows($result_usuario) > 0) {
  $usuario = mysqli_fetch_assoc($result_usuario);
  $nome_usuario = $usuario['nome'];
} else {
  echo "Usuário não encontrado.";
  exit();
}

// Consulta para pegar as avaliações feitas para o usuário avaliado
$sql_avaliacoes = "SELECT a.estrelas, a.comentario, u.nome AS avaliador_nome FROM avaliacoes a JOIN usuarios u ON a.avaliador_id = u.cpf WHERE a.avaliado_id = '$avaliado_id' ORDER BY a.data_avaliacao DESC";
$result_avaliacoes = mysqli_query($conexao, $sql_avaliacoes);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Avaliações</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Ícones de estrelas -->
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

      <a class="btn-getstarted" href="trocas.php">Volte a trocar!</a>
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
              <h1>Avaliações</h1>
              <p class="mb-0">Nesta página você pode ver as avaliações sobre o usuário <?php echo $nome_usuario ?></p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li><a href="trocas.php">Trocas</a></li>
            <li class="current"><?php echo $nome_usuario ?></li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Avaliações Section -->
    <section id="courses" class="courses section">


      <div class="container">
        <h1>Avaliações de <?php echo $nome_usuario; ?></h1>

        <?php if (mysqli_num_rows($result_avaliacoes) > 0) { ?> <!-- Se tiverem avaliações feitas, elas serão listadas por ordem de postagem -->
          <div class="avaliacoes-list">

            <!-- Loop para as avaliações aparecerem -->
            <?php while ($avaliacao = mysqli_fetch_assoc($result_avaliacoes)) { ?>
              <div class="avaliacao-item">
                <hr>
                <p><strong>Avaliador:</strong> <?php echo $avaliacao['avaliador_nome']; ?></p>
                <p>
                  <?php
                  for ($i = 1; $i <= 5; $i++) {
                    if ($i <= $avaliacao['estrelas']) {
                      echo '<i class="fas fa-star" style="color: gold;"></i>'; // Aparecem as estrelas preenchidas
                    } else {
                      echo '<i class="far fa-star" style="color: gold;"></i>'; // Aparecem as estrelas vazias
                    }
                  }
                  ?>
                </p>
                <p><?php echo $avaliacao['comentario']; ?></p>
              </div>
            <?php } ?>
          </div>
        <?php } else { ?>
          <p>Nenhuma avaliação encontrada para este usuário.</p> <!-- Se não tiverem avaliações... nenhuma aparece :D -->
        <?php } ?>
        <hr>
        <p>Entre em contato diretamente conosco! <a href="">capivarabookshelf@gmail.com</a></p>
      </div>
    </section><!-- End Avaliações Section -->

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

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>