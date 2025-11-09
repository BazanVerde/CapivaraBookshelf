<?php
// Configurações de conexão
$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "capivara";

// Faz a onexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $dbname);

// Verifica se a conexão foi bem-sucedida
if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>
