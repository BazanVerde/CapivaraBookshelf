<?php
session_start();  // Inicia a sessão
include('conexao.php');  // Inclui a conexão com o banco de dados

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Recebe os dados do usuário
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = mysqli_real_escape_string($conexao, $_POST['senha']);

    // Busca o usuário no banco de dados
    $query = "SELECT * FROM usuarios WHERE email = '$email'";
    $result = mysqli_query($conexao, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifica a senha
        if (password_verify($senha, $user['senha'])) {
            
            // Autenticação bem-sucedida, salva os dados do usuário na sessão
            $_SESSION['user_cpf'] = $user['cpf'];
            $_SESSION['user_email'] = $user['email'];
            
            // Redireciona para uma página protegida
            header('Location: ../trocas.php');
            exit();
        } else {
            echo "Senha incorreta!";
        }
    } else {
        echo "Usuário não encontrado!";
    }
}
?>
