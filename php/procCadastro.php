<?php

include('conexao.php');  // Inclui a conexão com o banco de dados

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recebe os dados do formulário
    $cpf = mysqli_real_escape_string($conexao, $_POST['cpf']);
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $endereco = mysqli_real_escape_string($conexao, $_POST['endereco']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

    // Criptografa a senha antes de salvar no banco
    $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

    // Insere os dados no banco de dados
    $query = "INSERT INTO usuarios (cpf, nome, endereco, email, senha) VALUES ('$cpf', '$nome', '$endereco', '$email', '$senha_criptografada')";
    
    // Faz o cadastro do usuário no banco de dados
    if (mysqli_query($conexao, $query)) {

        // Redireciona para a página de login após o cadastro
        header('Location: ../login.html'); 
        exit();
    } else {
        echo "Erro ao cadastrar: " . mysqli_error($conexao);  // Se tiver algo errado
    }
}

?>