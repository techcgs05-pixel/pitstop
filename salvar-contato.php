<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require 'con.php';



// RECEBER DADOS DO FORMULÁRIO
$nome_empresa = $_POST['nome-empresa'] ?? '';
$cnpj         = $_POST['cnpj'] ?? '';
$nome_contato = $_POST['nome-contato'] ?? '';
$email        = $_POST['email'] ?? '';
$telefone     = $_POST['telefone'] ?? '';
$mensagem     = $_POST['mensagem'] ?? '';

// INSERIR NO BANCO
$stmt = $conn->prepare("INSERT INTO contatos 
    (nome_empresa, cnpj, nome_contato, email, telefone, mensagem)
    VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $nome_empresa, $cnpj, $nome_contato, $email, $telefone, $mensagem);

if (!$stmt->execute()) {
    echo "Erro ao salvar: " . $stmt->error;
    exit;
}

// ✅ ENVIO DE EMAIL
$mail = new PHPMailer(true);

try {
    // CONFIG SMTP ZOHO
    $mail->isSMTP();
    $mail->Host       = 'smtppro.zoho.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'atendimento@pitstoprh.com.br';
    $mail->Password   = 'Gu1324576$'; // <<< ALTERE AQUI
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // CHARSET CORRETO
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    // REMETENTE
    $mail->setFrom('atendimento@pitstoprh.com.br', 'PitStop RH');

    // DESTINATÁRIOS
    $mail->addAddress('contato.pitstoprh@gmail.com'); 
    $mail->addReplyTo($email, $nome_contato);

    // CONTEÚDO DO EMAIL
    $mail->isHTML(true);
    $mail->Subject = 'Nova solicitação de contato - PitStop RH';
    $mail->Body = "
        <!DOCTYPE html>
        <html lang='pt-br'>
        <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <style>
            body {
                background: #f4f4f4;
                font-family: Arial, sans-serif;
                padding: 20px;
                color: #333;
            }
            .container {
                max-width: 600px;
                background: #ffffff;
                margin: auto;
                padding: 20px;
                border-radius: 8px;
                border: 1px solid #e8e8e8;
            }
            h2 {
                background:#005bbb;
                color:#fff;
                padding: 12px;
                border-radius: 6px;
            }
            .item {
                margin-bottom: 8px;
                font-size: 15px;
            }
            .item b {
                color:#005bbb;
            }
            .footer {
                text-align:center;
                margin-top:20px;
                font-size:14px;
                color:#666;
            }
        </style>
        </head>
        <body>

        <div class='container'>
            <h2>Nova solicitação recebida</h2>

            <div class='item'><b>Empresa:</b> $nome_empresa</div>
            <div class='item'><b>CNPJ:</b> $cnpj</div>
            <div class='item'><b>Nome do contato:</b> $nome_contato</div>
            <div class='item'><b>Email:</b> $email</div>
            <div class='item'><b>Telefone:</b> $telefone</div>
            <div class='item'><b>Mensagem:</b> $mensagem</div>

            <hr>

            <p style='font-size:14px;color:#444;'>
                Verifique este contato assim que possível.
            </p>

            <div class='footer'>
                <p>PitStop RH</p>
            </div>
        </div>

        </body>
        </html>
        ";

    $mail->send();

    // ✅*********************** EMAIL PARA O CLIENTE
    //************************************************* */
    $mail2 = new PHPMailer(true);
    $mail2->isSMTP();
    $mail2->Host       = 'smtppro.zoho.com';
    $mail2->SMTPAuth   = true;
    $mail2->Username   = 'atendimento@pitstoprh.com.br';
    $mail2->Password   = 'Gu1324576$'; // <<< ALTERE AQUI
    $mail2->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail2->Port       = 587;

    $mail2->CharSet  = 'UTF-8';
    $mail2->Encoding = 'base64';

    $mail2->setFrom('atendimento@pitstoprh.com.br', 'PitStop RH');
    $mail2->addAddress($email);

    $mail2->isHTML(true);
    $mail2->Subject = 'Recebemos sua solicitação - PitStop RH';
    $mail2->Body = "
        <!DOCTYPE html>
        <html lang='pt-br'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Obrigado pelo contato!</title> <style>
                body {
                    background: #f4f7f6; /* Tom de cinza um pouco mais suave */
                    font-family: Arial, 'Helvetica Neue', Helvetica, sans-serif;
                    padding: 20px;
                    color: #333;
                    line-height: 1.6; /* Melhora a legibilidade */
                    margin: 0;
                }
                .container {
                    max-width: 600px;
                    background: #141414;
                    margin: 20px auto; /* Margem no topo/base para flutuar */
                    border-radius: 8px;
                    border: 1px solid #e0e0e0;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.05); /* Sombra suave */
                }
                .header-image {
                    text-align: center;
                    margin-bottom: 25px; /* Espaço entre o logo e o título */
                }
                .header-image img {
                    width: 100%; /* Limita o tamanho do logo */
                    height: auto;
                }

            
                h2 {
                    
                    color: #ffffff;
                    
                    border-radius: 6px;
                    text-align: left; /* Centraliza o texto do título */
                    font-size: 22px;
                    margin-top: 0;
                    margin-bottom: 25px;
                }
                p {
                    font-size: 16px; /* Tamanho de fonte base confortável */
                    margin-bottom: 15px;
                    color: #ffffff;
                }
                
                /* Esta é a nova caixa de resumo */
                .summary-box {
                    background: #f9f9f9; /* Fundo levemente destacado */
                    border: 1px solid #eee;
                    border-radius: 6px;
                    padding: 20px;
                    margin: 25px 0; /* Espaçamento antes e depois */
                }
                .item {
                    margin-bottom: 10px;
                    font-size: 16px;
                }
                .item:last-child {
                    margin-bottom: 0;
                }
                .item b {
                    color: #141414; /* Mantém a cor da marca */
                    display: inline-block;
                    min-width: 90px; /* Alinha os valores */
                }
                
                /* Melhorias no rodapé */
                .footer {
                    text-align: center;
                    margin-top: 25px;
                    font-size: 13px;
                    color: #888; /* Cor mais suave para o rodapé */
                }
                .footer p {
                    font-size: 13px; /* Garante que o <p> do rodapé seja pequeno */
                    margin: 5px 0;
                }
                .separator {
                    border: 0;
                    border-top: 1px solid #e8e8e8;
                    margin: 25px 0 20px;
                }

                section{
                    padding: 20px;
                }
            </style>
        </head>
        <body>

            <div class='container'>
                <div class='header-image'>
                    <img src='imgs/FUNDO CAPA LINKEDIN.png' alt='Logo PitStop RH'>
                </div>

                <section>
                    <h2>Obrigado pelo contato!</h2>

                    <p>Olá <b>$nome_contato</b>,</p>
                    <p>
                        Sua solicitação foi <strong>recebida com sucesso</strong>! Já estamos
                        analisando os detalhes e um membro da nossa equipe especializada 
                        entrará em contato 
                        <span style='color: #D93025; font-weight: bold;'>o mais breve possível</span>.
                    </p>
                    <p>
                        Para garantir que tudo foi registrado corretamente, por favor, 
                        confira o resumo das informações que você nos enviou abaixo:
                    </p>

                    <div class='summary-box'>
                        <div class='item'><b>Empresa:</b> $nome_empresa</div>
                        <div class='item'><b>Telefone:</b> $telefone</div>
                        <div class='item'><b>Mensagem:</b> $mensagem</div>
                    </div>

                    <p>
                        Caso precise de uma resposta mais imediata, sinta-se à vontade para responder a este e-mail.
                    </p>

                    <hr class='separator'> <div class='footer'>
                        <p>Atenciosamente,<br>Equipe PitStop RH</p>
                        <p>&copy; 2025 PitStop RH. Todos os direitos reservados.</p>
                    </div>
                </section>
            </div>

        </body>
        </html>
        ";


    $mail2->send();

} catch (Exception $e) {
    echo "Erro ao enviar e-mail: {$mail->ErrorInfo}";
    exit;
}

// FECHAR CONEXÕES
$stmt->close();
$conn->close();

// REDIRECIONAR
header("Location: obrigado");
exit;

?>
