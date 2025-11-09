<?php
session_start();
include('conexao.php'); // Inclue o arquivo de conexão ao banco de dados

// Verifica se o formulário foi enviado e se o id do livro foi fornecido
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_livro'])) {
    $id_livro = $_POST['id_livro'];
    $id_usuario = $_SESSION['user_cpf']; // ID do usuário logado

    // Verifica se o post pertence ao usuário logado
    $query = "SELECT * FROM livros WHERE id = ? AND usuario_id = ?";
    $stmt = $conexao->prepare($query);
    $stmt->bind_param("ii", $id_livro, $id_usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // O post pertence ao usuário, então pode ser excluído
        $delete_query = "DELETE FROM livros WHERE id = ?";
        $delete_stmt = $conexao->prepare($delete_query);
        $delete_stmt->bind_param("i", $id_livro);
        $delete_stmt->execute();

        if ($delete_stmt->affected_rows > 0) {
            // Redireciona após a exclusão bem-sucedida
            header('Location: ../trocas.php?msg=Post excluído com sucesso');
        } else {
            echo "Erro ao excluir o post.";
        }
    } else {
        echo "Você não tem permissão para excluir este post.";
    }
} else {
    echo "Requisição inválida.";
}
?>
