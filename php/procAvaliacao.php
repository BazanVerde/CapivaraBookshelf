<?php
include('conexao.php');
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_cpf'])) {
    echo "Você precisa estar logado para enviar uma avaliação.";
    exit(); // Encerra o script se o usuário não estiver logado
}

// Verifica se o ID do usuário a ser avaliado foi passado
if (!isset($_POST['avaliado_id'])) {
    echo "Usuário a ser avaliado não encontrado.";
    exit(); // Encerra o script se o ID do usuário avaliado não foi enviado
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Pegando os dados do formulário / mysqli_real_escape_srtring para evitar ataques por MySQL injection
    $avaliador_id = mysqli_real_escape_string($conexao, $_SESSION['user_cpf']); // ID (cpf) de quem está avaliando
    $avaliado_id = mysqli_real_escape_string($conexao, $_POST['avaliado_id']);  // ID (cpf) de quem será avaliado
    $estrelas = mysqli_real_escape_string($conexao, $_POST['estrelas']);
    $comentario = mysqli_real_escape_string($conexao, $_POST['comentario']);

    // Inserindo a avaliação no banco de dados
    $sql = "INSERT INTO avaliacoes (avaliador_id, avaliado_id, estrelas, comentario) VALUES ('$avaliador_id', '$avaliado_id', '$estrelas', '$comentario')";

    if (mysqli_query($conexao, $sql)) {
        
        // Manda a pessoa de volta para a página de trocas depois da avaliação
        header("Location: ../trocas.php");
    } else {
        echo "Erro ao enviar avaliação: " . mysqli_error($conexao);
    }
} else {
    echo "Método de requisição inválido.";
}
?>
