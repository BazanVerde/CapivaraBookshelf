<?php
// Pega a biblioteca do PHPMailer
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Declarar os dados recebidos do formulário
    $motivo = htmlspecialchars($_POST['motivo']);
    $usuario_denunciado = htmlspecialchars($_POST['usuario_denunciado']);
    $nome_usuario = htmlspecialchars($_POST['nome']); // Nome do denunciante

    // E-mail de destino (o do capivara boolshelf) e assunto da denúncia
    $to = "capivarabookshelf@gmail.com";
    $subject = "Denuncia contra usuario de CPF: $usuario_denunciado";

    // Mensagem que será enviada
    $message = "Usuário denunciado (CPF): $usuario_denunciado\n";
    $message .= "Denunciante: $nome_usuario\n";
    $message .= "Motivo da denúncia: $motivo";

    // Configuração do PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Configurações do servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'capivarabookshelf@gmail.com';         // Seu e-mail (posso colocar um noreply email, mas ainda quero pegar o email da pessoa q enviou a denúncia e colocar aq)
        $mail->Password   = 'mnenotjovlixbpxw';     // Senha de aplicativo do Gmail (pra mandar email no localhost)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Definir remetente e destinatário
        $mail->setFrom('nonreply@capibook.com', $nome_usuario);
        $mail->addAddress($to);                          // Endereço de e-mail do destinatário (capibook)

        // Configurações de e-mail
        $mail->isHTML(false);                             // Enviar em formato de texto simples
        $mail->Subject = $subject;
        $mail->Body    = $message;

        // Enviar o e-mail
        $mail->send();
        header("Location: ../trocas.php");               // Redireciona após o envio
        exit();
    } catch (Exception $e) {
        echo "Erro ao enviar denúncia. Detalhes do erro: {$mail->ErrorInfo}";
        header("Location: ../trocas.php");
    }
}
?>
