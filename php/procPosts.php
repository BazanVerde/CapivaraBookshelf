<?php
session_start();    // Inicia a sessão
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['user_cpf'])) {
    header("Location: ../login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verifica se a imagem foi enviada corretamente
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $nomeArquivo = $_FILES['imagem']['name'];
        $caminhoTemp = $_FILES['imagem']['tmp_name'];
        $pastaImg = 'uploads/'; // Pasta onde os arquivos serão salvos

        // Verifica se a pasta uploads existe, senão cria
        if (!is_dir($pastaImg)) {
            mkdir($pastaImg, 0755, true);
        }

        // Gera um nome único para evitar conflitos
        $novoNomeArquivo = uniqid() . '-' . $nomeArquivo;

        // Move o arquivo para pasta de uploads
        if (move_uploaded_file($caminhoTemp, $pastaImg . $novoNomeArquivo)) {

            // O caminho relativo para o arquivo (para salvar no banco de dados)
            $caminhoArquivo = 'uploads/' . $novoNomeArquivo;

            // Recebe dados do formulário
            $usuario_id = $_SESSION['user_cpf'];
            $titulo = mysqli_real_escape_string($conexao, $_POST['titulo']);
            $autor = mysqli_real_escape_string($conexao, $_POST['autor']);
            $genero = mysqli_real_escape_string($conexao, $_POST['genero']);
            $descricao = mysqli_real_escape_string($conexao, $_POST['descricao']);
            $objetivo = mysqli_real_escape_string($conexao, $_POST['objetivo']);

            // Inserção no banco de dados
            $sql = "INSERT INTO livros (usuario_id, imagem, titulo, autor, genero, objetivo, descricao) VALUES ('$usuario_id', '$caminhoArquivo', '$titulo', '$autor', '$genero', '$objetivo', '$descricao')";

            if (mysqli_query($conexao, $sql)) {

                // Redireciona após publicar
                header("Location: ../trocas.php");
                exit();
            } else {
                echo "Erro ao postar o livro: " . mysqli_error($conexao);
            }
        } else {
            echo "Erro ao salvar a imagem no servidor.";
        }
    } else {
        echo "Erro no upload do arquivo.";
    }
}

// Fecha a conexão com o banco de dados
mysqli_close($conexao);
?>
